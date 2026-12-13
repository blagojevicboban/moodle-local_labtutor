# Changelog

## 0.2.0 – 2026-12-13 (alpha)

- Opt-in quiz support: `tutor::available($context, $questionid)` and `tutor::allowed_in_quiz()` allow the tutor inside a
  quiz only on questions with `qtype_algorithm` AI hints enabled (used by `qtype_algorithm`). In all other quiz
  questions nothing is loaded or sent.
- Reopening the speech bubble without changing the work keeps the current hint level instead of sending a new request;
  empty work shows a localised message (`emptywork`) without calling the AI.
- Keyboard and mobile polish: `Escape` closes the panel and returns focus to the button, declining the AI policy modal
  resets state and closes the panel, and long words wrap safely on narrow screens.
- Prompt persona follows the configured `name` setting (Nikola Tesla for the default name, custom name otherwise).
- PHPUnit tests updated to `#[CoversClass]` (zero deprecation warnings on PHPUnit 11) and extended with `ask_test`
  (`aioff`, `emptywork`, `limitreached`) and quiz opt-in tests.

## 0.1.0 – 2026-12-13 (alpha)

- First version. The tutor character (Tesla, a drawing made for the plugin) as a button and a speech bubble that a lab
  mounts next to its exercise (AMD module local_labtutor/avatar).
- Three levels of help: a guiding question, the place or idea, what to change in words. Never the finished solution.
- Answers from the AI provider of the site (Moodle AI subsystem, action generate_text), after the user accepts the AI
  policy; without a provider, when it fails, or when it is switched off, the tutor gives hints from rules.
- Limit of requests per user per hour, capability local/labtutor:ask, off in quizzes, off by default.
- Used by filter_algorithm 2.22.0 (editable exercises). Strings in English, Serbian Latin and Cyrillic.
