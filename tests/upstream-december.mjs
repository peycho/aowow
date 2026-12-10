// Run the actual generated-JS helpers, including toolbar-driven text edits.
import {readFileSync} from 'node:fs';
import vm from 'node:vm';
import assert from 'node:assert/strict';
const source = readFileSync('setup/tools/filegen/templates/global.js/dom_manipulation.js', 'utf8');
let pending, cleared = 0, calls = 0;
const input = {value: 'text', selectionStart: 0, selectionEnd: 4, scrollLeft: 0, scrollTop: 0, focus() {}};
const context = {$WH: {ge: () => input}, setTimeout: fn => { pending = fn; return 1; }, clearTimeout: () => { cleared++; }};
vm.runInNewContext(source.slice(source.indexOf('function g_insertTag('), source.indexOf('function g_onClick(')), context);
context.g_onAfterTyping(input, () => { calls++; }, 50);
assert.equal(typeof input.oninput, 'function');
input.oninput(); // Native typing, paste and drop all produce input events.
input.oninput();
assert.equal(cleared, 1, 'repeated input debounces the pending preview');
pending();
assert.equal(calls, 1);
context.g_insertTag('comment', '[b]', '[/b]');
assert.equal(input.value, '[b]text[/b]');
pending();
assert.equal(calls, 2, 'toolbar edits refresh the preview');
let legacy = 0;
input.oninput = null;
input.onkeyup = () => { legacy++; };
context.g_insertTag('comment', '[i]', '[/i]');
assert.equal(legacy, 1, 'legacy keyup-only handlers remain supported');
console.log('PASS: 6 input debounce and comment toolbar checks');
