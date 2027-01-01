# Changelog

## 0.8.0 – 2027-01-01 (beta)

- Hints on a question, also in a quiz, for the question types of all 17 lab families. New are AISim, ArchLab, ControlLab, CyberLab, ElectroLab, GEAR, LogicLab, NetLab, PhysLab, PLCLab, ProjectLab, ShellLab, TestLab and WebLab, from their versions with the option "Lab Tutor hints". The teacher switches the option on for each question; it is off by default.
- For developers: a question type of a lab shows the tutor with one call, `\local_labtutor\local\question::mount()`, and needs no JavaScript of its own. The work of the student is read from the fields of the answer; the results of checks made in the browser are left out.
- Fixed: in ElectroLab and ControlLab exercises with a hidden fault the AI got the fault together with the work of the student, so a hint could give it away. The tutor no longer sends it.

## 0.7.0 – 2027-01-01 (beta)

- All 17 lab families of CodeLab Edu can use the tutor: the prompt knows what the student of each lab works on.
- Hints from rules in labs without a program (circuits, networks, experiments, diagrams and others) speak of the work and its result, not of a program.
- An open quiz in which all questions allow hints no longer pauses the AI on other pages, also when they are CodeLab or DBLab questions (before: only Algorithm questions).

## 0.6.1 – 2026-12-31 (beta)

- New setting "AI requests at the same time": above it a student gets a hint from rules at once instead of waiting for a busy
  AI. Measured with 30 students and a model that answers one request in 2 seconds: without a limit 16 of 30 waited 25 s
  in vain, and their abandoned requests still kept the model busy.
- Hints: when the lab reports an error, every level is about that error, and a question of the student ("Explain the error")
  is answered first. Before, a level 1 hint could ask what to test next although the program had an error.
- While the AI answers, other pages and requests of the student no longer wait: the session is released before the request.
- Pages with several exercises: the tutor follows the exercise that fills most of the window, also for tall exercises, and
  stays with the exercise the student works in.
- "New conversation" while a hint from rules is being prepared no longer puts the old hint in the new conversation.
- The event `hint_requested` can be restored with the logs of a course.
- Translations: the message about the open quiz is formal in Bosnian, Croatian, Czech, Slovak, Slovenian, Macedonian and
  Spanish, and the texts about slow AI use the same words as the other texts.

## 0.6.0 – 2026-12-31 (alpha)

- Visual & UX redesign: one-click left/right dock toggle (`localStorage`) so the tutor never covers the code pane,
  mobile bottom-sheet layout, header mode badge (`AI` / `Rules` / `Paused`), 3-step level progress indicator, New
  conversation button, styled Listen pill with speaker icon and reading speed toggle (`1x` / `1.15x` / `0.85x`), and
  expressive Tesla SVG states (spark and smile) with `.theme-dark` support.
- Inline code & Serbian Cyrillic accuracy: single-backtick code expressions are now allowed in the prompt, safely
  rendered as styled `<code>` elements (without `innerHTML`), preserved in Latin script on `sr_cr` sites, and stripped
  before speech synthesis. Expanded Serbian programming terminology (`TERMS`) and clearer level 3 guidance.
- Classroom resilience & speech: slow-AI fallback button ("Use rules instead" after 8 s) and automatic 25 s timeout
  to rule-based hints; speech synthesis error handler; spoken operators extended with `&&`, `||`, `++` and `--`.
- Multi-exercise & accessibility: `IntersectionObserver` follows the visible exercise on multi-lab pages, shared
  `fullscreenchange`/`voiceschanged` listeners with cleanup, focus management on panel open, and `aria-busy` while
  thinking.
- Administration, events & extensibility: live AI provider status panel in `settings.php`, `\local_labtutor\event\hint_requested`
  event (metadata only, never code or text), fast early exit in `open_quiz_name()`, Moodle 4.5+ hook
  `\local_labtutor\hook\question_hints_allowed` for quiz question opt-in, contextual `chips` / `runFirst` options in
  `mount()`, and lab kinds/keywords ready for DBLab, ElectroLab, LogicLab, ShellLab, NetLab, CyberLab and WebLab.
- Translations: all 15 shipped languages now have complete 73/73 string parity (including speech, UI, status and event
  strings).

## 0.5.2 – 2026-12-31 (alpha)

- Serbian Cyrillic (`sr_cr`): the AI answers in the Latin script and the server converts the answer to Cyrillic. Before, a
  small model answered in the wrong script or mixed both in one word. Keywords and names from the program stay as they are.
- Serbian: the message about the open quiz addresses the student formally, like all other texts.

## 0.5.1 – 2026-12-30 (alpha)

- Quizzes: the message about the open quiz names the quiz. An attempt the student cannot return to (left the course, hidden
  quiz) and an attempt of a teacher no longer keep the AI off, and a site without an AI provider shows no message about paused AI.
- Removing Markdown from an answer no longer changes code: `a**2 + b**2` and `__init__` stay as they are.
- The labs pass `openquiz` from `tutor::config()` as text (empty when the AI is not paused).

## 0.5.0 – 2026-12-30 (alpha)

- Quizzes: an open quiz attempt without AI hints now pauses AI across all courses and shows a clear `openquiz` notice
  explaining why rule-based hints are shown. Random questions with `aihints = 1` are now recognised via the student's
  open attempt (`question_attempts`), and inside a quiz the server loads the exercise text directly from `{question}`.
- Lab outcome & stale output: `mount()` accepts an optional `getOutcome()` (`'ok'`, `'error'`, `''`) instead of a regex
  on the AI reply, driving the `celebrate` state and hiding the "Explain the error" chip when there is no error.
  `filter_codelab` tracks the last run code so edited code prompts `runfirst` again instead of sending stale console
  errors.
- Speech & Markdown: one `voiceschanged` listener per tutor instance, null-check on the selected voice, prompt rule
  forbidding Markdown, and client-side `plainText()` stripping residual Markdown before display and speech.
- Quota & service hardening: hourly user and course limits are reserved under a Moodle lock and rolled back if the
  course limit is hit or the AI provider fails/returns empty text; unknown `kind` is rejected; `lang` is sanitised to a
  single line (max 40 chars); raw provider errors are logged via `debugging()` instead of returned to the browser.
- Texts & docs: updated `enabled_desc` in `en`, `sr_lt`, `sr_cr`, added neutral `disclosure_other` /
  `disclosure_rules_other` and `openquiz` in all 15 languages, and updated `README.md`, `description.html` and `TODO.md`.

## 0.4.3 – 2026-12-30 (alpha)

- Privacy API: the plugin declares that the exercise and the work of the student go to the AI subsystem of Moodle
  (core_ai) when the AI answers. Before, it only said that it stores nothing.
- Quizzes: while a student has an open quiz attempt with a question that does not allow AI hints, the AI does not answer
  anywhere in that course; the tutor gives hints from rules. Before, a request with the context of the course went through.

## 0.4.2 – 2026-12-28 (alpha)

- Hints of the AI in Serbian use the words of the school books for the terms of programming (nadjačati, nasleđivanje,
  petlja, uslov ...): the prompt gives them in the script of the answer. Small models invented words before.

## 0.4.1 – 2026-12-28 (alpha)

- CodeLab examples with the AI: when the program was not run yet, the tutor first asks the student to run it, because
  without the compiler messages or the output the hint of the AI is a guess. It is said once for the same program, uses
  no request to the AI and no level of help; More help then gives the first hint even without a run. New string
  `runfirst` in all 15 languages.

## 0.4.0 – 2026-12-28 (alpha)

- Listen button: when the browser has no Serbian voice, a Croatian or Bosnian one reads the answer (Cyrillic text is
  given to it in the Latin script). Before, the button was hidden.
- Comparison operators in an answer (`<=`, `>=`, `==`, `!=`) are read in words, in the language of the site (new strings
  `say_*` in all 15 languages). The text on the screen does not change.

## 0.3.2 – 2026-12-14 (alpha)

- The Listen button is hidden when the browser has no voice for the language of the site (it would read with a foreign
  accent). It appears when the voices of the browser load late.

## 0.3.1 – 2026-12-14 (alpha)

- Fix: the tutor panel could be covered by a neighbouring pane (for example the code pane of a CodeLab page), because a
  sticky lab box trapped the fixed pill in its own stacking context. The tutor now lives in the body (in the fullscreen
  element while a lab is full screen).

## 0.3.0 – 2026-12-14 (alpha)

- Listen button under every answer of the tutor: reads it aloud with the voice of the browser (Web Speech API, the voice
  is picked by the language of the site; Serbian Latin and Cyrillic both use a Serbian voice). New setting `speech`
  (off / voice of the browser, on by default). Only the tutor's answer is read, never the student's work. The labs pass
  `speech` and `speechlang` from `tutor::config()` to `mount()`.

## 0.2.1 – 2026-12-13 (alpha)

- Floating translucent glassmorphism chatbot pill in the bottom-right corner with compact mode (`localStorage`),
  scrollable chat thread with typing dots, progressive hint level badge (`1/3`..`3/3`), and one-click quick-ask chips.
- Translations added for 12 more languages (15 total): German, French, Spanish, Italian, Portuguese, Polish, Croatian,
  Bosnian, Slovenian, Macedonian, Slovak and Czech.
- Moodle 4.5 CI compatibility fixes in PHPUnit tests.

## 0.2.0 – 2026-12-13 (alpha)

- Opt-in quiz support: `tutor::available($context, $questionid)` and `tutor::allowed_in_quiz()` allow the tutor inside a
  quiz only on questions with `qtype_algorithm` AI hints enabled (used by `qtype_algorithm`). In all other quiz
  questions nothing is loaded or sent.
- Reopening the speech bubble without changing the work keeps the current hint level instead of sending a new request;
  empty work shows a localised message (`emptywork`) without calling the AI.
- Keyboard and mobile polish: `Escape` closes the panel and returns focus to the button, declining the AI policy modal
  resets state and closes the panel, and long words wrap safely on narrow screens.
- Prompt persona follows the configured `name` setting (Nikola Tesla for the default name, custom name otherwise).
- Security and cost control: untrusted prompt inputs are fenced in `<exercise>`, `<student_work>`, `<lab_messages>`,
  `<conversation_history>` and `<student_question>` tags with closing-tag neutralisation; added per-course hourly limit
  (`local_labtutor/courselimit`, default 200) and admin cost warning.
- Tutor design and conversation: floating translucent glassmorphism chatbot pill with compact mode (`localStorage`),
  scrollable chat thread with typing dots, level badge (`1/3`..`3/3`), character states (`thinking`, `hint`, `celebrate`,
  `warn`) with `prefers-reduced-motion`, dark theme and high-contrast CSS variables, one-click quick-ask chips, and an
  optional short follow-up question input with in-session history (up to 4 turns, under the same hourly limits).
- Translations added for 12 more languages (15 total): German, French, Spanish, Italian, Portuguese, Polish, Croatian,
  Bosnian, Slovenian, Macedonian, Slovak and Czech.
- PHPUnit tests updated to `#[CoversClass]` (zero deprecation warnings on PHPUnit 11) and extended with `ask_test`
  (`aioff`, `emptywork`, `limitreached`, `courselimitreached`), quiz opt-in, prompt injection fencing and follow-up tests.

## 0.1.0 – 2026-12-13 (alpha)

- First version. The tutor character (Tesla, a drawing made for the plugin) as a button and a speech bubble that a lab
  mounts next to its exercise (AMD module local_labtutor/avatar).
- Three levels of help: a guiding question, the place or idea, what to change in words. Never the finished solution.
- Answers from the AI provider of the site (Moodle AI subsystem, action generate_text), after the user accepts the AI
  policy; without a provider, when it fails, or when it is switched off, the tutor gives hints from rules.
- Limit of requests per user per hour, capability local/labtutor:ask, off in quizzes, off by default.
- Used by filter_algorithm 2.22.0 (editable exercises). Strings in English, Serbian Latin and Cyrillic.
