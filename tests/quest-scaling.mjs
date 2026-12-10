import { readFileSync } from 'node:fs';
import { runInNewContext } from 'node:vm';
import assert from 'node:assert/strict';

const fixtures = JSON.parse(readFileSync(0, 'utf8'));
let move, options, current;
const elements = Object.fromEntries(['quest-reward-coin', 'quest-reward-xp', 'quest-reward-slider'].map(id => [id, { innerHTML: '' }]));
const wh = {
    Wow: { getMaxPlayerLevel: () => 80, Quest: { roundQuestXp: xp => Math.round(xp / (xp < 1000 ? 10 : 50)) * (xp < 1000 ? 10 : 50) } },
    ge: id => elements[id], ee: el => { el.innerHTML = ''; },
    ae: (el, node) => { el.innerHTML += node.text ?? ''; }, ce: (tag, attrs, node) => ({ innerHTML: '', text: node?.text ?? '' }),
    ct: text => ({ text }), st: (el, text) => { el.innerHTML = text; }, sprintf: (s, ...args) => s.replace(/%s/g, () => args.shift()),
    Tooltip: { simple() {} }
};
const context = { $WH: wh, LANG: { level: 'Level', experience_format: '%s experience', atlevel_format: '%s at level %s' },
    $: el => ({ outerWidth: () => 300, html: value => { el.innerHTML = value; } }), g_getMoneyHtml: value => String(value),
    Slider: { init: (container, opts) => { options = opts; move = opts.onMove; return {}; }, setValue: (_, value) => { current = value; }, getInput: () => ({}) } };
runInNewContext(readFileSync('static/js/quest.js', 'utf8'), context);
let checks = 0;
function check(value, expected, message) { assert.equal(value, expected, message); checks++; }
function start(name) { options = move = undefined; wh.Wow.Quest.setupScalingRewards(fixtures[name]); }
function select(level, xp, coin) { move(null, null, [null, level]); check(elements['quest-reward-xp'].innerHTML, `${xp} experience`, `XP at player level ${level}`); check(elements['quest-reward-coin'].innerHTML, String(coin), `money at player level ${level}`); }
start('quest8');
check(current, 5, 'fixed quest starts at quest level');
check(options.minValue, 1, 'minimum player level');
check(options.maxValue, 15, 'fixed slider reaches ten levels above quest level');
for (const [level, xp] of [[1,110],[5,110],[7,110],[10,110],[11,90],[12,70],[13,40],[14,20],[15,10]]) select(level,xp,level === 15 ? '0 &nbsp;60 at level 80' : 0);
start('money'); select(1,110,25); select(11,90,25);
start('dynamic'); check(options.maxValue,80,'dynamic slider reaches player cap'); select(5,100,25); select(80,'1,600',60);
start('cap'); check(options.maxValue,80,'fixed cap quest slider is capped'); select(70,'1,000',25); select(80,'1,000',60);
start('aboveCap'); check(current,80,'above-cap quest starts at player cap'); select(70,'1,000',25);
console.log(`PASS: ${checks} quest reward scaling checks`);
