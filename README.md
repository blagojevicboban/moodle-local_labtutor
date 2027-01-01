# Lab tutor (local_labtutor)

**Website:** [Lab tutor on CodeLab Edu](https://codelabedu.com/plugins#labtutor) · [free question packs](https://codelabedu.com/packs)

A tutor character for the lab plugins of the CodeLab, Algorithm and other families. Next to an exercise the student sees
a button with the tutor (by default Tesla, a stylised drawing; the name is a setting) and gets a hint in a speech bubble.

![Lab tutor in an Algorithm exercise](docs/screenshots/labtutor-rules.png)

- **Three levels:** a guiding question, then the place or idea, then what to change in words. Never the finished solution.
- **AI or rules:** with an AI provider of the site (Site administration, General, AI) the hint comes from the AI, which
  sees the exercise, the student's work and the messages of the lab. Without one the tutor gives hints from rules. The
  character is always labelled as a tutor inspired by Nikola Tesla, not the real person, and the hint as AI or rules based.
- **Safe by default:** off until the administrator enables it, off in quizzes unless a teacher opts in per question
  (the option "Lab Tutor hints" of the question types of the labs), a limit of requests per hour, the AI policy of Moodle is
  accepted first. While a student has an open quiz attempt without AI hints in any course, AI answers are paused and the
  tutor explains why. Inside an allowed quiz question the server loads the exercise text directly from the question
  record (note: in a mixed quiz, the student's work text sent from the browser cannot be completely verified on the
  server). The plugin stores nothing itself.
- **Labs that use it:** `filter_algorithm` (editable exercises), `filter_codelab` (runnable code examples), and
  `qtype_algorithm` (opt-in quiz questions). Others follow.

## Requirements

Moodle 4.5 or newer. The AI answers need the AI subsystem with a provider that generates text (Moodle 4.5+).

## For lab developers

```js
import {mount} from 'local_labtutor/avatar';
await mount(hostElement, {contextid, kind: 'algorithm', name, ai, lang: () => '', getTask, getWork, getProblem});
```

In PHP, `\local_labtutor\local\tutor::config($context)` returns the settings for the browser, or null when the tutor is off
on the page. A new kind of lab is a line in `tutor::KINDS`.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.

## License

GNU GPL v3 or later. Author: Boban Blagojević.
