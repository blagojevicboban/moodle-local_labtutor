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
 * The tutor beside a question of a quiz, for the question types of the labs. The labs keep the answer in the fields of
 * the question while the student works, so the tutor reads it there. See local_labtutor\local\question.
 *
 * @module     local_labtutor/question
 * @copyright  2027 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {mount} from 'local_labtutor/avatar';
import {describe, isAnswer} from 'local_labtutor/questionwork';

const MAX_PROBLEM = 1000;
const ERRORS = '.validationerror, .alert-danger, [role="alert"]';

/** Where a lab writes what happened; the last lines are the newest. */
const OUTPUT = {
    netlab: '.netlab-cli-output, .netlab-events',
    shelllab: '.shelllab-term, .shelllab-output, [data-region="terminal"]',
    weblab: '[data-region="console-lines"]',
};

const textOf = (element) => (element ? element.textContent.replace(/\s+/g, ' ').trim() : '');

const isVisible = (element) => !element.closest('[hidden]') && element.getClientRects().length > 0;

/**
 * The value of a field as the student sees it.
 *
 * @param {HTMLElement} field
 * @returns {string}
 */
const valueOf = (field) => {
    if (field.type === 'radio' || field.type === 'checkbox') {
        return field.checked ? textOf(field.labels?.[0]) || field.value : '';
    }
    if (field.tagName === 'SELECT') {
        return field.value === '' ? '' : Array.from(field.selectedOptions).map(textOf).join(', ');
    }
    return field.value;
};

/**
 * The label of a field. Of a choice the label is the value, so there the legend of the group is used.
 *
 * @param {HTMLElement} field
 * @returns {string}
 */
const labelOf = (field) => {
    if (field.type === 'radio' || field.type === 'checkbox') {
        return textOf(field.closest('fieldset')?.querySelector('legend'));
    }
    return textOf(field.labels?.[0]) || field.getAttribute('aria-label') || '';
};

/**
 * Show the tutor beside a question.
 *
 * @param {Object} config
 * @param {number} config.questionid
 * @param {string} config.divid id of the element of the question
 * @param {string} config.prefix start of the names of its fields
 * @param {string} config.kind kind of lab
 * @param {Object} config.tutor settings of the tutor for this page
 * @param {string} config.lang
 * @param {string} config.about a line about the exercise
 * @param {string[]} config.exclude names of fields the tutor must not see
 * @param {boolean} config.shown does the question text have values of this student
 * @returns {Promise<?HTMLElement>}
 */
export const init = async({questionid, divid, prefix, kind, tutor, lang, about, exclude, shown}) => {
    const question = document.getElementById(divid);
    if (!question || question.dataset.labtutorMounted) {
        return null;
    }
    question.dataset.labtutorMounted = '1';
    const getTask = () => textOf(question.querySelector('.qtext'));
    const fields = () => Array.from(question.querySelectorAll('input, select, textarea'))
        .filter((field) => field.name.startsWith(prefix) && isAnswer(field.name.slice(prefix.length), exclude))
        .map((field) => ({name: field.name.slice(prefix.length), label: labelOf(field), value: valueOf(field)}));
    const errors = () => Array.from(question.querySelectorAll(ERRORS)).filter(isVisible).map(textOf).filter(Boolean);
    return mount(question.querySelector('.formulation') || question, {
        contextid: tutor.contextid,
        kind,
        name: tutor.name,
        ai: tutor.ai,
        openquiz: tutor.openquiz || '',
        speech: Boolean(tutor.speech),
        speechlang: tutor.speechlang || '',
        questionid,
        lang: () => lang,
        getTask,
        getWork: () => describe(fields(), {about, shown: shown ? getTask() : ''}),
        getProblem: () => {
            const output = OUTPUT[kind] ? Array.from(question.querySelectorAll(OUTPUT[kind])).map(textOf).join('\n') : '';
            return [...errors(), output.slice(-MAX_PROBLEM)].filter(Boolean).join('\n').slice(0, 2 * MAX_PROBLEM);
        },
        getOutcome: () => (errors().length ? 'error' : ''),
        runFirst: false,
    });
};
