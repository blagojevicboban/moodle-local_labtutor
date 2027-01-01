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
 * The answer of a student as text for the tutor, from the fields of a question. No DOM here, so that it runs in Node.
 *
 * @module     local_labtutor/questionwork
 * @copyright  2027 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** The server cuts the work at the same length. */
const MAX_WORK = 8000;
const MAX_SHOWN = 1500;

/** Keys that only say where a thing is drawn. They are left out when the value is a number. */
const LAYOUT_KEYS = ['x', 'y', 'rot', 'rotation', 'zoom', 'panX', 'panY'];

/** Measurements of the browser for the grading, not the work of the student. */
const MEASURED = ['observations'];

/**
 * Is a field a part of the answer? Moodle names its own fields with : or - after the prefix, and _ is for hidden state.
 *
 * @param {string} name name of the field without the prefix of the question
 * @param {string[]} exclude names the question type keeps from the tutor
 * @returns {boolean}
 */
export const isAnswer = (name, exclude = []) =>
    name !== '' && !/^[:_-]/.test(name) && !MEASURED.includes(name) && !exclude.includes(name);

/**
 * Leave out what only makes the JSON longer, and the results of the checks: they hold what the teacher expects.
 *
 * @param {*} value
 * @param {boolean} [top] the outermost object
 * @returns {*}
 */
const strip = (value, top = true) => {
    if (Array.isArray(value)) {
        return value.map((item) => strip(item, false));
    }
    if (value === null || typeof value !== 'object') {
        return value;
    }
    const out = {};
    // What the student did comes first, because a long work is cut at the end.
    const keys = Object.keys(value);
    const ordered = top && keys.includes('history') ? ['history', ...keys.filter((key) => key !== 'history')] : keys;
    ordered.forEach((key) => {
        if ((top && key === 'grade') || (LAYOUT_KEYS.includes(key) && typeof value[key] === 'number')) {
            return;
        }
        out[key] = strip(value[key], false);
    });
    return out;
};

/**
 * The value of a field: JSON without the layout, other text as it is.
 *
 * @param {string} text
 * @returns {string}
 */
export const compact = (text) => {
    const value = String(text || '').trim();
    if (!/^[[{]/.test(value)) {
        return value;
    }
    try {
        const json = JSON.stringify(strip(JSON.parse(value)));
        return json === '{}' || json === '[]' ? '' : json;
    } catch (e) {
        return value;
    }
};

/**
 * Take out the fault that an exercise has on purpose (circuits and control systems keep it in their model). The student
 * has to find it, and a hint would give it away. The text can be cut in the middle, so it is not parsed.
 *
 * @param {string} work
 * @returns {string}
 */
export const hideFaults = (work) => {
    const text = String(work || '');
    const value = '(?:\\{[^{}]*(?:\\}|$)|"(?:[^"\\\\]|\\\\.)*(?:"|$)|[^,{}"]*)';
    const clean = text.replace(new RegExp(`,\\s*"fault"\\s*:\\s*${value}`, 'g'), '')
        .replace(new RegExp(`"fault"\\s*:\\s*${value},?`, 'g'), '');
    return clean === text ? text : `${clean}\n(Something here is faulty on purpose. You are not told what.)`;
};

/**
 * The work of the student.
 *
 * @param {Array<{name: string, label: string, value: string}>} fields the filled in fields of the answer
 * @param {{about?: string, shown?: string}} [extra] a line about the exercise, and the exercise as this student sees it
 * @returns {string} empty when the student has nothing yet
 */
export const describe = (fields, {about = '', shown = ''} = {}) => {
    const lines = fields.map(({name, label, value}) => ({title: label || name, text: compact(value)}))
        .filter(({text}) => text !== '')
        .map(({title, text}) => `${title.replace(/:+$/, '')}: ${text}`);
    if (!lines.length && !about) {
        return '';
    }
    const head = [];
    if (shown) {
        head.push(`The exercise as this student sees it: ${shown.slice(0, MAX_SHOWN)}`);
    }
    if (about) {
        head.push(about);
    }
    return [...head, ...lines].join('\n').slice(0, MAX_WORK);
};
