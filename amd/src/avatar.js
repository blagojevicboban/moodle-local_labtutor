// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * The tutor of a lab: a floating translucent chatbot pill and popover card that gives progressive hints. A lab mounts
 * it next to its work area and tells it how to read the exercise, the student's work and the messages of the lab. Help
 * comes in three levels (a question, the place, what to change) and never as a finished solution. With an AI provider
 * of the site the hint comes from the AI; without one, or when it fails, from rules (a generic hint and what the lab
 * itself can explain).
 *
 * @module     local_labtutor/avatar
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Ajax from 'core/ajax';
import CustomEvents from 'core/custom_interaction_events';
import ModalEvents from 'core/modal_events';
import PolicyModal from 'core_ai/policymodal';
import Templates from 'core/templates';
import {getString, getStrings} from 'core/str';
import {pickVoice, plainText, SAY_KEYS, speakable} from 'local_labtutor/speech';

const COMPONENT = 'local_labtutor';
const MAX_LEVEL = 3;
const MAX_HISTORY_TURNS = 4;
const COMPACT_KEY = 'local_labtutor_compact';
const KEYS = [
    'asking', 'compact', 'disclosure', 'disclosure_other', 'disclosure_rules', 'disclosure_rules_other', 'emptywork',
    'expand', 'fallback1', 'fallback2', 'fallback3', 'runfirst', 'typing', 'listen', 'stoplisten', ...SAY_KEYS,
];

/** Error codes after which the tutor answers from rules instead of the AI. */
const RULES_AFTER = ['aioff', 'aifailed'];

/** Kinds of lab where the student runs the work: without the messages of a run the AI only guesses. */
const RUN_KINDS = ['codelab'];

let strings = null;
let instanceCount = 0;
const mounted = [];

/**
 * Show only the active exercise's floating tutor pill when a page has more than one exercise.
 *
 * @param {Object} active entry from mounted
 */
const activate = (active) => {
    mounted.forEach((entry) => {
        const isCurrent = entry === active;
        entry.wrapper.hidden = !isCurrent;
        if (!isCurrent) {
            entry.setOpen(false);
        }
    });
};

/**
 * Strings of the tutor, loaded once.
 *
 * @param {string} name the name of the tutor
 * @returns {Promise<Object<string, string>>}
 */
const loadStrings = async(name) => {
    if (!strings) {
        const values = await getStrings(KEYS.map((key) => ({key, component: COMPONENT, param: name})));
        strings = Object.fromEntries(KEYS.map((key, i) => [key, values[i]]));
    }
    return strings;
};

/**
 * Read saved compact mode preference from localStorage safely.
 *
 * @returns {boolean}
 */
const readCompact = () => {
    try {
        return window.localStorage.getItem(COMPACT_KEY) === '1';
    } catch (e) {
        return false;
    }
};

/**
 * Persist compact mode preference in localStorage safely.
 *
 * @param {boolean} compact
 */
const saveCompact = (compact) => {
    try {
        window.localStorage.setItem(COMPACT_KEY, compact ? '1' : '0');
    } catch (e) {
        // Ignore storage errors in private mode.
    }
};

/**
 * Append a message bubble to the chat thread and scroll to the latest message.
 *
 * @param {HTMLElement} thread
 * @param {string} role 'tutor' or 'student'
 * @param {string} text
 * @param {?HTMLElement} [extra]
 * @returns {HTMLElement}
 */
const appendMessage = (thread, role, text, extra = null) => {
    const msg = document.createElement('div');
    msg.className = `local_labtutor-msg local_labtutor-msg-${role}`;
    const p = document.createElement('p');
    p.className = 'mb-0';
    p.textContent = text;
    msg.append(p);
    if (extra) {
        extra.classList.add('local_labtutor-extra');
        msg.append(extra);
    }
    thread.append(msg);
    thread.scrollTop = thread.scrollHeight;
    return msg;
};

/**
 * Append a 3-dot typing indicator to the chat thread while waiting for an answer.
 *
 * @param {HTMLElement} thread
 * @param {string} label accessible label
 * @returns {HTMLElement}
 */
const appendTyping = (thread, label) => {
    const msg = document.createElement('div');
    msg.className = 'local_labtutor-msg local_labtutor-msg-tutor';
    const dots = document.createElement('span');
    dots.className = 'local_labtutor-dots';
    dots.setAttribute('aria-label', label);
    for (let i = 0; i < 3; i++) {
        const dot = document.createElement('span');
        dot.className = 'local_labtutor-dot';
        dots.append(dot);
    }
    msg.append(dots);
    thread.append(msg);
    thread.scrollTop = thread.scrollHeight;
    return msg;
};

/**
 * Mount the tutor in a lab.
 *
 * @param {HTMLElement} host the element the tutor is appended to
 * @param {Object} options
 * @param {number} options.contextid the page
 * @param {string} options.kind kind of lab (codelab)
 * @param {string} options.name name of the tutor
 * @param {boolean} options.ai whether the AI of the site can answer
 * @param {function(): string} options.lang language of the work (python, c ...)
 * @param {function(): string} options.getTask the exercise as the teacher wrote it
 * @param {function(): string} options.getWork what the student has now
 * @param {function(): string} options.getProblem what the lab said last (compiler messages, results of checks)
 * @param {?function(): Promise<?HTMLElement>} [options.explain] an explanation the lab can give without AI, or null
 * @param {?function(): string} [options.getOutcome] last run outcome from the lab ('ok', 'error', ''), or null
 * @param {string} [options.openquiz] why the AI is paused (an open quiz without AI hints), empty when it is not
 * @param {number} [options.questionid] question id inside a quiz (0 outside a quiz)
 * @param {boolean} [options.speech] show the Listen button (the voice of the browser)
 * @param {string} [options.speechlang] Moodle language code of the answers
 * @returns {Promise<HTMLElement>} the tutor's element
 */
export const mount = async(host, {
    contextid, kind, name, ai, lang, getTask, getWork, getProblem, explain = null, getOutcome = null,
    openquiz = '', questionid = 0, speech = false, speechlang = '',
}) => {
    const s = await loadStrings(name);
    const wrapper = document.createElement('div');
    wrapper.className = 'local_labtutor-host';
    instanceCount += 1;
    const inputid = `local_labtutor_q_${instanceCount}`;
    const {html, js} = await Templates.renderForPromise('local_labtutor/avatar', {name, inputid});
    Templates.replaceNodeContents(wrapper, html, js);
    // The pill is position: fixed, but a lab host can be a sticky or transformed box that traps it in its own stacking
    // context, under neighbouring panes. So it lives in the body (or in the fullscreen element while a lab is full screen).
    const home = () => document.fullscreenElement || document.body;
    home().append(wrapper);
    document.addEventListener('fullscreenchange', () => home().append(wrapper));

    const root = wrapper.querySelector('[data-region="labtutor"]');
    const openButton = wrapper.querySelector('[data-action="open"]');
    const compactButton = wrapper.querySelector('[data-action="compact"]');
    const panel = wrapper.querySelector('[data-region="panel"]');
    const bubble = wrapper.querySelector('[data-region="bubble"]');
    const levelBadge = wrapper.querySelector('[data-region="level"]');
    const moreButton = wrapper.querySelector('[data-action="more"]');
    const disclosure = wrapper.querySelector('[data-region="disclosure"]');
    const chipsBar = wrapper.querySelector('[data-region="chips"]');
    const errorChip = chipsBar.querySelector('[data-chip="error"]');
    const followupForm = wrapper.querySelector('[data-region="followup"]');
    const questionInput = wrapper.querySelector('[data-region="question"]');
    const sendButton = wrapper.querySelector('[data-action="send"]');
    const isTesla = name.trim().toLowerCase() === 'tesla';
    const aiDisclosure = isTesla ? s.disclosure : s.disclosure_other;
    const rulesDisclosure = isTesla ? s.disclosure_rules : s.disclosure_rules_other;
    let level = 0;
    let lastWork = null;
    // The work for which the tutor already asked the student to run it first.
    let runFirstWork = null;
    let busy = false;
    let history = [];
    let openquizText = openquiz;
    let openquizShown = false;
    let compact = readCompact();

    const applyCompact = (value) => {
        compact = value;
        root.classList.toggle('is-compact', compact);
        const label = compact ? s.expand : s.compact;
        compactButton.title = label;
        compactButton.setAttribute('aria-label', label);
        compactButton.firstElementChild.textContent = compact ? '+' : '\u2212';
    };
    applyCompact(compact);

    const setOpen = (open) => {
        if (!open) {
            stopSpeaking();
        }
        panel.hidden = !open;
        openButton.setAttribute('aria-expanded', String(open));
    };

    const setState = (state) => {
        panel.dataset.state = state;
    };

    const updateLevelBadge = async() => {
        if (level <= 0) {
            levelBadge.hidden = true;
            return;
        }
        levelBadge.textContent = await getString('levelbadge', COMPONENT, {level, max: MAX_LEVEL});
        levelBadge.hidden = false;
    };

    const entry = {host, wrapper, setOpen};
    mounted.push(entry);
    if (mounted.length > 1) {
        wrapper.hidden = true;
    }
    host.addEventListener('pointerdown', () => activate(entry));
    host.addEventListener('focusin', () => activate(entry));

    const canSpeak = speech && 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window;
    const textlang = speechlang || document.documentElement.lang || 'en';
    const currentVoice = () => pickVoice(window.speechSynthesis.getVoices(), textlang);
    let speakingButton = null;

    const refreshListenButtons = () => {
        const hidden = currentVoice() === null;
        bubble.querySelectorAll('.local_labtutor-listen').forEach((btn) => {
            btn.hidden = hidden;
        });
    };
    if (canSpeak) {
        window.speechSynthesis.addEventListener('voiceschanged', refreshListenButtons);
    }

    const stopSpeaking = () => {
        if (canSpeak) {
            window.speechSynthesis.cancel();
        }
        if (speakingButton) {
            speakingButton.textContent = s.listen;
            speakingButton.setAttribute('aria-pressed', 'false');
            speakingButton = null;
        }
    };

    /**
     * Add a Listen button under a tutor message; it reads the message aloud with the voice of the browser.
     *
     * @param {HTMLElement} msg the message
     * @param {string} text what to read
     */
    const addListen = (msg, text) => {
        if (!canSpeak) {
            return;
        }
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-link btn-sm local_labtutor-listen';
        button.textContent = s.listen;
        button.setAttribute('aria-pressed', 'false');
        // Without a voice that can read the language of the site the button would only mangle it: hide it.
        button.hidden = currentVoice() === null;
        button.addEventListener('click', () => {
            const wasMine = speakingButton === button;
            stopSpeaking();
            if (wasMine) {
                return;
            }
            const voice = currentVoice();
            if (!voice) {
                button.hidden = true;
                return;
            }
            const utterance = new window.SpeechSynthesisUtterance(speakable(text, s, textlang, voice.lang));
            utterance.voice = voice;
            utterance.lang = voice.lang;
            utterance.addEventListener('end', () => {
                if (speakingButton === button) {
                    stopSpeaking();
                }
            });
            speakingButton = button;
            button.textContent = s.stoplisten;
            button.setAttribute('aria-pressed', 'true');
            window.speechSynthesis.speak(utterance);
        });
        msg.append(button);
    };

    const formatHistory = () => history.map((t) => `Student: ${t.q}\nTutor: ${t.a}`).join('\n');

    const recordTurn = (q, a) => {
        history.push({q, a});
        if (history.length > MAX_HISTORY_TURNS) {
            history = history.slice(-MAX_HISTORY_TURNS);
        }
    };

    const outcomeOf = () => (getOutcome ? (getOutcome() || '').trim() : null);

    const showInteractiveAi = (visible) => {
        followupForm.hidden = !visible;
        chipsBar.hidden = !visible;
        if (visible && errorChip) {
            const outcome = outcomeOf();
            errorChip.hidden = outcome !== null && outcome !== 'error';
        }
    };

    /**
     * The hint from rules: a generic one for the level, and what the lab can explain about its messages.
     *
     * @param {HTMLElement} typingEl
     */
    const fromRules = async(typingEl) => {
        let extra = null;
        try {
            extra = explain ? await explain() : null;
        } catch (e) {
            extra = null;
        }
        typingEl.remove();
        if (openquizText && !openquizShown) {
            appendMessage(bubble, 'tutor', openquizText);
            openquizShown = true;
        }
        const msg = appendMessage(bubble, 'tutor', s[`fallback${level}`], extra);
        addListen(msg, s[`fallback${level}`]);
        disclosure.textContent = rulesDisclosure;
        showInteractiveAi(false);
        setState(openquizText ? 'warn' : 'hint');
    };

    const fromAi = async(work, question, typingEl) => {
        const problem = getProblem();
        const args = {
            contextid, kind, level, lang: lang(), task: getTask(), work, problem, questionid,
            question, history: formatHistory(),
        };
        const result = await Ajax.call([{methodname: 'local_labtutor_ask', args}])[0];
        typingEl.remove();
        openquizText = '';
        const clean = plainText(result.text);
        addListen(appendMessage(bubble, 'tutor', clean), clean);
        disclosure.textContent = aiDisclosure;
        showInteractiveAi(true);
        setState(outcomeOf() === 'ok' ? 'celebrate' : 'hint');
        recordTurn(question || `Level ${level} hint`, clean);
    };

    const handlePolicy = async(retry) => {
        let accepted = false;
        const modal = await PolicyModal.create();
        modal.getModal().on(CustomEvents.events.activate, modal.getActionSelector('save'), () => {
            accepted = true;
            retry();
        });
        modal.getRoot().on(ModalEvents.hidden, () => {
            if (!accepted) {
                setOpen(false);
                openButton.focus();
            }
        });
    };

    const rollbackLevel = (question) => {
        if (!question) {
            level = Math.max(0, level - 1);
        }
    };

    const handleAiError = async(e, question, typingEl) => {
        if (e && e.errorcode === 'aipolicy') {
            typingEl.remove();
            rollbackLevel(question);
            await handlePolicy(() => ask(question));
            return true;
        }
        if (e && e.errorcode === 'openquiz') {
            openquizText = e.message;
            await fromRules(typingEl);
            return false;
        }
        if (!e || !RULES_AFTER.includes(e.errorcode)) {
            typingEl.remove();
            appendMessage(bubble, 'tutor', (e && e.message) || String(e));
            setState('warn');
            rollbackLevel(question);
            return true;
        }
        await fromRules(typingEl);
        return false;
    };

    /**
     * Can the AI answer, but the lab has no message of a run yet?
     *
     * @returns {boolean}
     */
    const notRunYet = () => ai && RUN_KINDS.includes(kind) && !(getProblem() || '').trim();

    /**
     * Ask the student to run the program first. It is said once for the same work and is no level of help: asking again
     * gives the first hint, so a student who cannot run the program is not stuck.
     *
     * @param {string} work
     */
    const askToRun = (work) => {
        runFirstWork = work;
        lastWork = work;
        level = 0;
        history = [];
        bubble.replaceChildren();
        addListen(appendMessage(bubble, 'tutor', s.runfirst), s.runfirst);
        disclosure.textContent = '';
        levelBadge.hidden = true;
        moreButton.hidden = false;
        showInteractiveAi(false);
        setState('hint');
    };

    const ask = async(question = '') => {
        if (busy) {
            return;
        }
        const work = (getWork() || '').trim();
        if (!work) {
            bubble.replaceChildren();
            appendMessage(bubble, 'tutor', s.emptywork);
            disclosure.textContent = '';
            moreButton.hidden = true;
            showInteractiveAi(false);
            levelBadge.hidden = true;
            setState('warn');
            return;
        }
        stopSpeaking();
        if (!question && (level === 0 || work !== lastWork) && work !== runFirstWork && notRunYet()) {
            askToRun(work);
            return;
        }
        busy = true;
        moreButton.disabled = true;
        sendButton.disabled = true;
        if (work !== lastWork) {
            level = 0;
            history = [];
            lastWork = work;
            openquizShown = false;
            bubble.replaceChildren();
        }
        if (question) {
            appendMessage(bubble, 'student', question);
            if (level === 0) {
                level = 1;
            }
        } else {
            level = Math.min(level + 1, MAX_LEVEL);
        }
        setState('thinking');
        const typingEl = appendTyping(bubble, s.typing);
        try {
            if (ai) {
                try {
                    await fromAi(work, question, typingEl);
                } catch (e) {
                    if (await handleAiError(e, question, typingEl)) {
                        return;
                    }
                }
            } else {
                await fromRules(typingEl);
            }
            await updateLevelBadge();
            moreButton.hidden = level >= MAX_LEVEL;
        } finally {
            busy = false;
            moreButton.disabled = false;
            sendButton.disabled = false;
        }
    };

    openButton.addEventListener('click', () => {
        if (panel.hidden) {
            setOpen(true);
            const work = (getWork() || '').trim();
            // The request to run the program first stays until the student runs it, changes it or asks for more help.
            const waiting = level === 0 && work !== '' && work === runFirstWork && notRunYet();
            if (!waiting && (level === 0 || work !== lastWork)) {
                ask();
            }
        } else {
            setOpen(false);
        }
    });
    compactButton.addEventListener('click', () => {
        applyCompact(!compact);
        saveCompact(compact);
    });
    wrapper.querySelector('[data-action="close"]').addEventListener('click', () => {
        setOpen(false);
        openButton.focus();
    });
    panel.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            setOpen(false);
            openButton.focus();
        }
    });
    moreButton.addEventListener('click', () => ask());
    chipsBar.addEventListener('click', (e) => {
        const chip = e.target.closest('[data-chip]');
        if (!chip || busy) {
            return;
        }
        ask(chip.textContent.trim());
    });
    followupForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const q = questionInput.value.trim();
        if (!q || busy) {
            return;
        }
        questionInput.value = '';
        ask(q);
    });
    return wrapper;
};
