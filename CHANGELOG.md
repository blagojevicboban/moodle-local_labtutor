# Changelog

## 0.1.0 – 2026-12-13 (alpha)

- First version. The tutor character (Tesla, a drawing made for the plugin) as a button and a speech bubble that a lab
  mounts next to its exercise (AMD module local_labtutor/avatar).
- Three levels of help: a guiding question, the place or idea, what to change in words. Never the finished solution.
- Answers from the AI provider of the site (Moodle AI subsystem, action generate_text), after the user accepts the AI
  policy; without a provider, when it fails, or when it is switched off, the tutor gives hints from rules.
- Limit of requests per user per hour, capability local/labtutor:ask, off in quizzes, off by default.
- Used by filter_algorithm 2.22.0 (editable exercises). Strings in English, Serbian Latin and Cyrillic.
