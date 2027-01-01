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
 * Tests of the work the tutor gets from a question: node --test tests/questionwork.test.mjs
 *
 * @copyright  2027 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import {test} from 'node:test';

const source = readFileSync(new URL('../amd/src/questionwork.js', import.meta.url));
const {compact, describe, hideFaults, isAnswer} = await import(`data:text/javascript;base64,${source.toString('base64')}`);

test('only the fields of the answer are read', () => {
    assert.equal(isAnswer('answer'), true);
    for (const name of ['', ':flagged', ':sequencecheck', '-submit', '_seed', 'observations']) {
        assert.equal(isAnswer(name), false, name);
    }
    assert.equal(isAnswer('answer', ['answer']), false);
});

test('the layout and the results of the checks are left out', () => {
    const answer = {topology: {nodes: [{id: 'R1', x: 10, y: 20, ip: '10.0.0.1'}]}, grade: {results: ['secret']}};
    assert.equal(compact(JSON.stringify(answer)), '{"topology":{"nodes":[{"id":"R1","ip":"10.0.0.1"}]}}');
    // A coordinate that is a text is an answer, such as a file named x.
    assert.equal(compact('{"x":"let a;"}'), '{"x":"let a;"}');
});

test('the commands of a shell come first, because a long work is cut', () => {
    assert.equal(compact('{"files":{"a":1},"history":["ls"]}'), '{"history":["ls"],"files":{"a":1}}');
});

test('text that is not JSON stays as it is', () => {
    assert.equal(compact(' [not json '), '[not json');
    assert.equal(compact('{}'), '');
});

test('the tutor is not told the fault the student has to find', () => {
    const note = '\n(Something here is faulty on purpose. You are not told what.)';
    assert.equal(hideFaults('{"nodes":[{"id":"r1","fault":{"kind":"open"}},{"id":"r2"}]}'), `{"nodes":[{"id":"r1"},{"id":"r2"}]}${note}`);
    assert.equal(hideFaults('{"fault":"short","id":"r1"}'), `{"id":"r1"}${note}`);
    assert.equal(hideFaults('{"id":"r1","fault":{"ki'), `{"id":"r1"${note}`);
    assert.equal(hideFaults('{"fault":null}'), `{}${note}`);
    assert.equal(hideFaults('{"faultGuess":"offset"}'), '{"faultGuess":"offset"}');
    assert.equal(hideFaults(''), '');
});

test('the work names its fields and is empty while nothing is filled in', () => {
    assert.equal(describe([{name: 'answer', label: 'Answer', value: ''}], {shown: 'Convert 1010'}), '');
    assert.equal(describe([{name: 'a', label: 'Mode:', value: '755'}, {name: 'b', label: '', value: 'yes'}], {shown: 'Task'}),
        'The exercise as this student sees it: Task\nMode: 755\nb: yes');
    assert.equal(describe([], {about: '3D model: pump'}), '3D model: pump');
    assert.equal(describe([{name: 'a', label: '', value: 'x'.repeat(9000)}]).length, 8000);
});
