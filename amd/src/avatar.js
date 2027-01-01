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
import {hideFaults} from 'local_labtutor/questionwork';
import {inlineSegments, pickVoice, plainText, SAY_KEYS, speakable} from 'local_labtutor/speech';

const COMPONENT = 'local_labtutor';
const MAX_LEVEL = 3;
const MAX_HISTORY_TURNS = 4;
const SLOW_MS = 8000;
const TIMEOUT_MS = 25000;
const COMPACT_KEY = 'local_labtutor_compact';
const SIDE_KEY = 'local_labtutor_side';
const RATE_KEY = 'local_labtutor_rate';
const RATES = [1, 1.15, 0.85];
const SVG_NS = 'http://www.w3.org/2000/svg';
const KEYS = [
    'clear', 'compact', 'disclosure', 'disclosure_other', 'disclosure_rules', 'disclosure_rules_other', 'dockleft',
    'dockright', 'emptywork', 'expand', 'fallback1', 'fallback2', 'fallback3', 'labhint1', 'labhint2', 'labhint3',
    'listen', 'mode_ai', 'mode_paused', 'mode_rules', 'runfirst', 'stoplisten', 'timeout', 'typing', 'userules', ...SAY_KEYS,
];

/** Error codes after which the tutor answers from rules instead of the AI. */
const RULES_AFTER = ['aibusy', 'aioff', 'aifailed'];

/** Kinds of lab where the student runs the work: without the messages of a run the AI only guesses. */
const RUN_KINDS = ['codelab', 'dblab'];

/** Kinds of lab where the student writes a program; the others get hints from rules that do not speak of a program. */
const PROGRAM_KINDS = ['algorithm', 'codelab', 'dblab', 'plclab', 'shelllab', 'weblab'];

let strings = null;
let instanceCount = 0;
let fullscreenBound = false;
let voicesBound = false;
let observer = null;
const mounted = [];

/**
 * Remove entries whose lab host is no longer in the document.
 */
const pruneMounted = () => {
    for (let i = mounted.length - 1; i >= 0; i--) {
        if (!mounted[i].host.isConnected) {
            if (observer) {
                observer.unobserve(mounted[i].host);
            }
            mounted[i].wrapper.remove();
            mounted.splice(i, 1);
        }
    }
};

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
 * Bind a single shared fullscreenchange listener for all mounted tutor instances.
 */
const bindFullscreen = () => {
    if (fullscreenBound) {
        return;
    }
    fullscreenBound = true;
    document.addEventListener('fullscreenchange', () => {
        pruneMounted();
        const target = document.fullscreenElement || document.body;
        mounted.forEach((entry) => target.append(entry.wrapper));
    });
};

/**
 * Bind a single shared voiceschanged listener for all mounted tutor instances.
 */
const bindVoices = () => {
    if (voicesBound || !('speechSynthesis' in window)) {
        return;
    }
    voicesBound = true;
    window.speechSynthesis.addEventListener('voiceschanged', () => {
        pruneMounted();
        mounted.forEach((entry) => entry.refreshListen());
    });
};

/**
 * Bring forward the tutor of the exercise that fills most of the window. The exercise the student works in keeps its
 * tutor while it is visible.
 */
const activateVisible = () => {
    pruneMounted();
    if (mounted.length <= 1 || mounted.some((m) => m.isOpen())) {
        return;
    }
    const visible = mounted.filter((m) => m.visibleHeight > 0);
    if (!visible.length) {
        return;
    }
    activate(visible.find((m) => m.host.contains(document.activeElement))
        || visible.reduce((best, m) => (m.visibleHeight > best.visibleHeight ? m : best)));
};

/**
 * Observe lab hosts on multi-exercise pages so scrolling brings the visible exercise's tutor forward.
 *
 * @param {HTMLElement} host
 */
const observeHost = (host) => {
    if (!('IntersectionObserver' in window)) {
        return;
    }
    if (!observer) {
        observer = new window.IntersectionObserver((entries) => {
            // Only the hosts that crossed a threshold are reported, so the state of all of them is kept.
            entries.forEach((e) => {
                const match = mounted.find((m) => m.host === e.target);
                if (match) {
                    match.visibleHeight = e.isIntersecting ? e.intersectionRect.height : 0;
                }
            });
            activateVisible();
        }, {threshold: [0, 0.1, 0.2, 0.3, 0.4, 0.5, 0.6, 0.7, 0.8, 0.9, 1]});
    }
    observer.observe(host);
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
 * Read a saved preference from localStorage safely.
 *
 * @param {string} key
 * @param {string} expected
 * @returns {boolean}
 */
const readPref = (key, expected) => {
    try {
        return window.localStorage.getItem(key) === expected;
    } catch (e) {
        return false;
    }
};

/**
 * Read saved speech rate from localStorage safely.
 *
 * @returns {number}
 */
const readRate = () => {
    try {
        const parsed = parseFloat(window.localStorage.getItem(RATE_KEY));
        return RATES.includes(parsed) ? parsed : 1;
    } catch (e) {
        return 1;
    }
};

/**
 * Persist a preference in localStorage safely.
 *
 * @param {string} key
 * @param {string} value
 */
const savePref = (key, value) => {
    try {
        window.localStorage.setItem(key, value);
    } catch (e) {
        // Ignore storage errors in private mode.
    }
};

/**
 * Create a small inline SVG speaker icon for the Listen button.
 *
 * @returns {SVGElement}
 */
const createSpeakerIcon = () => {
    const svg = document.createElementNS(SVG_NS, 'svg');
    svg.setAttribute('viewBox', '0 0 16 16');
    svg.setAttribute('width', '12');
    svg.setAttribute('height', '12');
    svg.setAttribute('aria-hidden', 'true');
    svg.setAttribute('focusable', 'false');
    const path = document.createElementNS(SVG_NS, 'path');
    path.setAttribute('d', 'M2.5 6h2.7L8.5 3.3v9.4L5.2 10H2.5zM10.8 5.5a3.5 3.5 0 0 1 0 5M12.6 3.8a6 6 0 0 1 0 8.4');
    path.setAttribute('fill', 'none');
    path.setAttribute('stroke', 'currentColor');
    path.setAttribute('stroke-width', '1.4');
    path.setAttribute('stroke-linecap', 'round');
    path.setAttribute('stroke-linejoin', 'round');
    svg.append(path);
    return svg;
};

/**
 * Append a message bubble to the chat thread and scroll to the latest message.
 *
 * @param {HTMLElement} thread
 * @param {string} role 'tutor' or 'student'
 * @param {string} text
 * @param {?HTMLElement} [extra]
 * @param {boolean} [formatCode] render single-backtick segments as inline <code> elements
 * @returns {HTMLElement}
 */
const appendMessage = (thread, role, text, extra = null, formatCode = false) => {
    const msg = document.createElement('div');
    msg.className = `local_labtutor-msg local_labtutor-msg-${role}`;
    const p = document.createElement('p');
    p.className = 'mb-0';
    if (formatCode) {
        inlineSegments(text).forEach((seg) => {
            if (seg.code) {
                const code = document.createElement('code');
                code.className = 'local_labtutor-code';
                code.textContent = seg.text;
                p.append(code);
            } else {
                p.append(document.createTextNode(seg.text));
            }
        });
    } else {
        p.textContent = text;
    }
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
 * Append a 3-dot typing indicator to the chat thread, with a delayed button to switch to rule-based hints.
 *
 * @param {HTMLElement} thread
 * @param {string} label accessible label
 * @param {string} fallbackLabel text for the fallback button
 * @param {?function(): void} onFallback called when the student chooses rule-based hints
 * @returns {{el: HTMLElement, showFallback: function(): void}}
 */
const appendTyping = (thread, label, fallbackLabel = '', onFallback = null) => {
    const msg = document.createElement('div');
    msg.className = 'local_labtutor-msg local_labtutor-msg-tutor local_labtutor-typing-wrap';
    const dots = document.createElement('span');
    dots.className = 'local_labtutor-dots';
    dots.setAttribute('aria-label', label);
    for (let i = 0; i < 3; i++) {
        const dot = document.createElement('span');
        dot.className = 'local_labtutor-dot';
        dots.append(dot);
    }
    msg.append(dots);
    let fallbackBtn = null;
    if (fallbackLabel && onFallback) {
        fallbackBtn = document.createElement('button');
        fallbackBtn.type = 'button';
        fallbackBtn.className = 'btn btn-sm local_labtutor-userules';
        fallbackBtn.textContent = fallbackLabel;
        fallbackBtn.hidden = true;
        fallbackBtn.addEventListener('click', onFallback);
        msg.append(fallbackBtn);
    }
    thread.append(msg);
    thread.scrollTop = thread.scrollHeight;
    return {
        el: msg,
        showFallback: () => {
            if (fallbackBtn) {
                fallbackBtn.hidden = false;
                thread.scrollTop = thread.scrollHeight;
            }
        },
    };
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
 * @param {?Array<{id?: string, label: string, errorOnly?: boolean}>} [options.chips] custom quick-ask chips for the lab
 * @param {?boolean} [options.runFirst] override whether the tutor asks the student to run work before the first AI hint
 * @returns {Promise<HTMLElement>} the tutor's element
 */
export const mount = async(host, {
    contextid, kind, name, ai, lang, getTask, getWork: readWork, getProblem, explain = null, getOutcome = null,
    openquiz = '', questionid = 0, speech = false, speechlang = '', chips = null, runFirst = null,
}) => {
    const s = await loadStrings(name);
    const getWork = () => hideFaults(readWork());
    const wrapper = document.createElement('div');
    wrapper.className = 'local_labtutor-host';
    instanceCount += 1;
    const inputid = `local_labtutor_q_${instanceCount}`;
    const {html, js} = await Templates.renderForPromise('local_labtutor/avatar', {name, inputid});
    Templates.replaceNodeContents(wrapper, html, js);
    // The pill is position: fixed, but a lab host can be a sticky or transformed box that traps it in its own stacking
    // context, under neighbouring panes. So it lives in the body (or in the fullscreen element while a lab is full screen).
    (document.fullscreenElement || document.body).append(wrapper);
    bindFullscreen();

    const root = wrapper.querySelector('[data-region="labtutor"]');
    const openButton = wrapper.querySelector('[data-action="open"]');
    const compactButton = wrapper.querySelector('[data-action="compact"]');
    const rateButton = wrapper.querySelector('[data-action="rate"]');
    const dockButton = wrapper.querySelector('[data-action="dock"]');
    const clearButton = wrapper.querySelector('[data-action="clear"]');
    const panel = wrapper.querySelector('[data-region="panel"]');
    const bubble = wrapper.querySelector('[data-region="bubble"]');
    const modeBadge = wrapper.querySelector('[data-region="mode"]');
    const progressBox = wrapper.querySelector('[data-region="progress"]');
    const stepEls = Array.from(wrapper.querySelectorAll('.local_labtutor-step'));
    const levelBadge = wrapper.querySelector('[data-region="level"]');
    const moreButton = wrapper.querySelector('[data-action="more"]');
    const disclosure = wrapper.querySelector('[data-region="disclosure"]');
    const chipsBar = wrapper.querySelector('[data-region="chips"]');
    if (Array.isArray(chips) && chips.length) {
        chipsBar.replaceChildren();
        chips.forEach((chip) => {
            if (!chip || !chip.label) {
                return;
            }
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'local_labtutor-chip';
            btn.dataset.chip = chip.id || 'custom';
            if (chip.errorOnly) {
                btn.dataset.errorOnly = '1';
            }
            btn.textContent = chip.label;
            chipsBar.append(btn);
        });
    }
    const errorChips = Array.from(chipsBar.querySelectorAll('[data-chip="error"], [data-error-only="1"]'));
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
    let compact = readPref(COMPACT_KEY, '1');
    let dockedLeft = readPref(SIDE_KEY, 'left');
    let speechRate = readRate();
    let requestToken = 0;
    let slowTimer = null;
    let timeoutTimer = null;

    const clearTimers = () => {
        if (slowTimer) {
            window.clearTimeout(slowTimer);
            slowTimer = null;
        }
        if (timeoutTimer) {
            window.clearTimeout(timeoutTimer);
            timeoutTimer = null;
        }
    };

    const applyCompact = (value) => {
        compact = value;
        root.classList.toggle('is-compact', compact);
        const label = compact ? s.expand : s.compact;
        compactButton.title = label;
        compactButton.setAttribute('aria-label', label);
        compactButton.firstElementChild.textContent = compact ? '+' : '\u2212';
    };
    applyCompact(compact);

    const applySide = (left) => {
        dockedLeft = left;
        wrapper.classList.toggle('is-left', left);
        const label = left ? s.dockright : s.dockleft;
        dockButton.title = label;
        dockButton.setAttribute('aria-label', label);
    };
    applySide(dockedLeft);

    const setMode = (mode) => {
        if (!mode) {
            modeBadge.hidden = true;
            return;
        }
        modeBadge.dataset.mode = mode;
        modeBadge.textContent = s[`mode_${mode}`];
        modeBadge.hidden = false;
    };

    const syncClearButton = () => {
        clearButton.hidden = bubble.children.length === 0;
    };

    const canSpeak = speech && 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window;
    const textlang = speechlang || document.documentElement.lang || 'en';
    const currentVoice = () => pickVoice(window.speechSynthesis.getVoices(), textlang);
    let speakingButton = null;

    const stopSpeaking = () => {
        if (canSpeak) {
            window.speechSynthesis.cancel();
        }
        if (speakingButton) {
            speakingButton.querySelector('.local_labtutor-listen-label').textContent = s.listen;
            speakingButton.classList.remove('is-speaking');
            speakingButton.setAttribute('aria-pressed', 'false');
            speakingButton = null;
        }
    };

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
        stepEls.forEach((step) => step.classList.toggle('is-active', Number(step.dataset.step) <= level));
        if (level <= 0) {
            progressBox.hidden = true;
            levelBadge.hidden = true;
            return;
        }
        levelBadge.textContent = await getString('levelbadge', COMPONENT, {level, max: MAX_LEVEL});
        progressBox.hidden = false;
        levelBadge.hidden = false;
    };

    const applyRate = async(rate) => {
        speechRate = rate;
        rateButton.textContent = `${rate}\u00d7`;
        const label = await getString('speechrate', COMPONENT, String(rate));
        rateButton.title = label;
        rateButton.setAttribute('aria-label', label);
    };
    applyRate(speechRate);

    const refreshListenButtons = () => {
        if (!canSpeak) {
            rateButton.hidden = true;
            return;
        }
        const hidden = currentVoice() === null;
        rateButton.hidden = hidden;
        bubble.querySelectorAll('.local_labtutor-listen').forEach((btn) => {
            btn.hidden = hidden;
        });
    };
    refreshListenButtons();
    if (canSpeak) {
        bindVoices();
    }

    const entry = {
        host,
        wrapper,
        visibleHeight: 0,
        setOpen,
        isOpen: () => !panel.hidden,
        applySide,
        applyRate,
        refreshListen: refreshListenButtons,
    };
    mounted.push(entry);
    if (mounted.length > 1) {
        wrapper.hidden = true;
    }
    host.addEventListener('pointerdown', () => activate(entry));
    host.addEventListener('focusin', () => activate(entry));
    observeHost(host);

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
        button.className = 'btn btn-sm local_labtutor-listen';
        button.append(createSpeakerIcon());
        const labelSpan = document.createElement('span');
        labelSpan.className = 'local_labtutor-listen-label';
        labelSpan.textContent = s.listen;
        button.append(labelSpan);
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
            utterance.rate = speechRate;
            const resetButton = () => {
                if (speakingButton === button) {
                    stopSpeaking();
                }
            };
            utterance.addEventListener('end', resetButton);
            utterance.addEventListener('error', resetButton);
            speakingButton = button;
            labelSpan.textContent = s.stoplisten;
            button.classList.add('is-speaking');
            button.setAttribute('aria-pressed', 'true');
            window.speechSynthesis.speak(utterance);
        });
        msg.append(button);
        bubble.scrollTop = bubble.scrollHeight;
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
        if (visible && errorChips.length) {
            const outcome = outcomeOf();
            const hideError = outcome !== null && outcome !== 'error';
            errorChips.forEach((chip) => {
                chip.hidden = hideError;
            });
        }
    };

    const finishBusy = () => {
        clearTimers();
        busy = false;
        bubble.removeAttribute('aria-busy');
        moreButton.disabled = false;
        sendButton.disabled = false;
        syncClearButton();
    };

    /**
     * The hint from rules: a generic one for the level, and what the lab can explain about its messages.
     *
     * @param {HTMLElement} typingEl
     * @param {string} [notice] optional notice shown before the rule-based hint
     * @returns {Promise<boolean>} false when the student started a new conversation meanwhile
     */
    const fromRules = async(typingEl, notice = '') => {
        const token = requestToken;
        let extra = null;
        try {
            extra = explain ? await explain() : null;
        } catch (e) {
            extra = null;
        }
        typingEl.remove();
        if (token !== requestToken) {
            return false;
        }
        if (notice) {
            appendMessage(bubble, 'tutor', notice);
        } else if (openquizText && !openquizShown) {
            appendMessage(bubble, 'tutor', openquizText);
            openquizShown = true;
        }
        const hintLevel = Math.max(1, Math.min(level, MAX_LEVEL));
        const hint = s[(PROGRAM_KINDS.includes(kind) ? 'fallback' : 'labhint') + hintLevel];
        const msg = appendMessage(bubble, 'tutor', hint, extra);
        addListen(msg, hint);
        disclosure.textContent = rulesDisclosure;
        setMode(openquizText ? 'paused' : 'rules');
        showInteractiveAi(false);
        setState(openquizText || notice ? 'warn' : 'hint');
        return true;
    };

    const fromAi = async(work, question, typingEl, token) => {
        const problem = getProblem();
        const args = {
            contextid, kind, level, lang: lang(), task: getTask(), work, problem, questionid,
            question, history: formatHistory(),
        };
        const result = await Ajax.call([{methodname: 'local_labtutor_ask', args}])[0];
        if (token !== requestToken) {
            return false;
        }
        typingEl.remove();
        openquizText = '';
        const clean = plainText(result.text);
        addListen(appendMessage(bubble, 'tutor', result.text, null, true), clean);
        disclosure.textContent = aiDisclosure;
        setMode('ai');
        showInteractiveAi(true);
        setState(outcomeOf() === 'ok' ? 'celebrate' : 'hint');
        recordTurn(question || `Level ${level} hint`, clean);
        return true;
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
        await fromRules(typingEl, e.errorcode === 'aibusy' ? e.message : '');
        return false;
    };

    /**
     * Can the AI answer, but the lab has no message of a run yet?
     *
     * @returns {boolean}
     */
    const needsRun = runFirst === null ? RUN_KINDS.includes(kind) : Boolean(runFirst);
    const notRunYet = () => ai && needsRun && !(getProblem() || '').trim();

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
        setMode('ai');
        progressBox.hidden = true;
        levelBadge.hidden = true;
        moreButton.hidden = false;
        showInteractiveAi(false);
        setState('hint');
        syncClearButton();
    };

    const clearChat = () => {
        requestToken += 1;
        stopSpeaking();
        clearTimers();
        busy = false;
        level = 0;
        history = [];
        lastWork = null;
        runFirstWork = null;
        openquizShown = false;
        bubble.replaceChildren();
        bubble.removeAttribute('aria-busy');
        disclosure.textContent = '';
        setMode('');
        progressBox.hidden = true;
        levelBadge.hidden = true;
        moreButton.hidden = true;
        moreButton.disabled = false;
        sendButton.disabled = false;
        showInteractiveAi(false);
        setState('idle');
        syncClearButton();
    };

    const switchToRules = async(typingEl, notice = '') => {
        requestToken += 1;
        clearTimers();
        if (!await fromRules(typingEl, notice)) {
            return;
        }
        await updateLevelBadge();
        moreButton.hidden = level >= MAX_LEVEL;
        finishBusy();
    };

    const showEmptyWork = () => {
        bubble.replaceChildren();
        appendMessage(bubble, 'tutor', s.emptywork);
        disclosure.textContent = '';
        setMode('');
        moreButton.hidden = true;
        showInteractiveAi(false);
        progressBox.hidden = true;
        levelBadge.hidden = true;
        setState('warn');
        syncClearButton();
    };

    const startAiTimers = (token, typing) => {
        slowTimer = window.setTimeout(() => {
            if (token === requestToken) {
                typing.showFallback();
            }
        }, SLOW_MS);
        timeoutTimer = window.setTimeout(() => {
            if (token === requestToken) {
                switchToRules(typing.el, s.timeout);
            }
        }, TIMEOUT_MS);
    };

    const fetchHint = async(work, question, typingEl, token) => {
        if (!ai) {
            await fromRules(typingEl);
            return true;
        }
        try {
            return await fromAi(work, question, typingEl, token);
        } catch (e) {
            if (token !== requestToken) {
                return false;
            }
            return !(await handleAiError(e, question, typingEl));
        }
    };

    const ask = async(question = '') => {
        if (busy) {
            return;
        }
        const work = (getWork() || '').trim();
        if (!work) {
            showEmptyWork();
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
            level = Math.max(1, level);
        } else {
            level = Math.min(level + 1, MAX_LEVEL);
        }
        const token = ++requestToken;
        setState('thinking');
        bubble.setAttribute('aria-busy', 'true');
        const typing = appendTyping(bubble, s.typing, ai ? s.userules : '', () => {
            if (token === requestToken) {
                switchToRules(typing.el);
            }
        });
        syncClearButton();
        if (ai) {
            startAiTimers(token, typing);
        }
        try {
            const done = await fetchHint(work, question, typing.el, token);
            if (!done || token !== requestToken) {
                return;
            }
            await updateLevelBadge();
            moreButton.hidden = level >= MAX_LEVEL;
        } finally {
            if (token === requestToken) {
                finishBusy();
            }
        }
    };

    openButton.addEventListener('click', () => {
        if (panel.hidden) {
            setOpen(true);
            panel.focus({preventScroll: true});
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
        savePref(COMPACT_KEY, compact ? '1' : '0');
    });
    dockButton.addEventListener('click', () => {
        const nextLeft = !dockedLeft;
        savePref(SIDE_KEY, nextLeft ? 'left' : 'right');
        mounted.forEach((m) => m.applySide(nextLeft));
    });
    rateButton.addEventListener('click', () => {
        const nextRate = RATES[(RATES.indexOf(speechRate) + 1) % RATES.length];
        savePref(RATE_KEY, String(nextRate));
        mounted.forEach((m) => m.applyRate(nextRate));
    });
    clearButton.addEventListener('click', () => {
        clearChat();
        ask();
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
