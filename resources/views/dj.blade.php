<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHP DJ — Laravel Live Japan Tribute</title>
<style>
:root {
    --laravel-red: #ff2d20;
    --laravel-red-dim: #b81f16;
    --bg: #0b0b10;
    --panel: #14141c;
    --panel-2: #1b1b26;
    --line: #2a2a38;
    --text: #ececf1;
    --muted: #8b8b9e;
    --accent-a: #ff2d20;
    --accent-b: #38bdf8;
    --gold: #fbbf24;
}
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    background:
        radial-gradient(1200px 500px at 50% -10%, rgba(255,45,32,.12), transparent 60%),
        radial-gradient(900px 400px at 85% 110%, rgba(56,189,248,.08), transparent 60%),
        var(--bg);
    color: var(--text);
    font-family: "Hiragino Kaku Gothic ProN", "Noto Sans JP", system-ui, -apple-system, sans-serif;
    min-height: 100vh;
    padding: 24px 16px 48px;
}
.wrap { max-width: 1240px; margin: 0 auto; }

/* ---------- header ---------- */
header { text-align: center; margin-bottom: 28px; }
.logo {
    font-size: 44px;
    font-weight: 900;
    letter-spacing: .04em;
    line-height: 1.1;
}
.logo .php { color: var(--laravel-red); }
.logo .dj {
    background: linear-gradient(120deg, #fff, #ffb3ad);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.tagline { color: var(--muted); margin-top: 8px; font-size: 14px; }
.tagline b { color: var(--text); font-weight: 600; }
.badges { margin-top: 12px; display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; }
.badge {
    font-size: 11px;
    padding: 4px 12px;
    border-radius: 999px;
    border: 1px solid var(--line);
    background: var(--panel);
    color: var(--muted);
}
.badge.red { border-color: rgba(255,45,32,.5); color: #ffb3ad; }

/* ---------- start overlay ---------- */
#startOverlay {
    position: fixed; inset: 0; z-index: 50;
    background: rgba(6,6,10,.88);
    backdrop-filter: blur(6px);
    display: flex; align-items: center; justify-content: center;
}
#startOverlay .card {
    text-align: center; padding: 40px 48px;
    border: 1px solid var(--line); border-radius: 20px;
    background: var(--panel);
    max-width: 520px;
}
#startOverlay h2 { font-size: 22px; margin-bottom: 10px; }
#startOverlay p { color: var(--muted); font-size: 13px; line-height: 1.8; margin-bottom: 22px; }
#startBtn {
    font-size: 18px; font-weight: 800; letter-spacing: .06em;
    padding: 14px 44px; border-radius: 999px; border: none; cursor: pointer;
    color: #fff;
    background: linear-gradient(120deg, var(--laravel-red), #ff6a4d);
    box-shadow: 0 8px 30px rgba(255,45,32,.35);
    transition: transform .15s ease;
}
#startBtn:hover { transform: scale(1.05); }
#loadState { margin-top: 14px; font-size: 12px; color: var(--muted); min-height: 1em; }

/* ---------- layout ---------- */
.console { display: grid; grid-template-columns: 1fr 180px 1fr; gap: 16px; align-items: stretch; }
@media (max-width: 1000px) {
    .console { grid-template-columns: 1fr; }
    .mixer { order: 3; }
}

/* ---------- deck ---------- */
.deck {
    background: var(--panel);
    border: 1px solid var(--line);
    border-radius: 18px;
    padding: 18px;
    display: flex; flex-direction: column; gap: 14px;
}
.deck[data-deck="a"] { border-top: 3px solid var(--accent-a); }
.deck[data-deck="b"] { border-top: 3px solid var(--accent-b); }
.deck-head { display: flex; align-items: center; gap: 14px; }
.vinyl {
    width: 74px; height: 74px; border-radius: 50%; flex: none;
    background:
        radial-gradient(circle at 50% 50%, #333 0 12%, transparent 12.5%),
        repeating-radial-gradient(circle at 50% 50%, #16161e 0 3px, #1f1f2a 3px 4px);
    border: 2px solid #2c2c3a;
    position: relative;
}
.vinyl::after {
    content: ""; position: absolute; inset: 40%; border-radius: 50%;
}
.deck[data-deck="a"] .vinyl::after { background: var(--accent-a); }
.deck[data-deck="b"] .vinyl::after { background: var(--accent-b); }
.vinyl.spin { animation: spin 1.8s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

.deck-title { flex: 1; }
.deck-title h2 { font-size: 18px; letter-spacing: .05em; }
.deck-title .sub { color: var(--muted); font-size: 11px; margin-top: 2px; }
.playBtn {
    width: 58px; height: 58px; border-radius: 50%;
    border: 2px solid var(--line); cursor: pointer;
    background: var(--panel-2); color: var(--text);
    font-size: 20px;
    transition: all .15s ease;
}
.deck[data-deck="a"] .playBtn.on { background: var(--accent-a); border-color: var(--accent-a); box-shadow: 0 0 24px rgba(255,45,32,.5); }
.deck[data-deck="b"] .playBtn.on { background: var(--accent-b); border-color: var(--accent-b); box-shadow: 0 0 24px rgba(56,189,248,.5); color:#06222e; }

.deck-controls { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }
.ctrl { background: var(--panel-2); border: 1px solid var(--line); border-radius: 12px; padding: 10px 12px; }
.ctrl label { display: block; font-size: 10px; color: var(--muted); letter-spacing: .1em; margin-bottom: 6px; text-transform: uppercase; }
.ctrl output { float: right; font-size: 10px; color: var(--text); }
.ctrl input[type=range] { width: 100%; accent-color: var(--laravel-red); }
.deck[data-deck="b"] .ctrl input[type=range] { accent-color: var(--accent-b); }
.ctrl select {
    width: 100%; background: #101018; color: var(--text);
    border: 1px solid var(--line); border-radius: 8px; padding: 6px; font-size: 12px;
}

/* ---------- sequencer ---------- */
.seq { display: flex; flex-direction: column; gap: 5px; }
.row { display: grid; grid-template-columns: 64px repeat(16, 1fr); gap: 3px; align-items: center; }
.row .name { font-size: 10px; color: var(--muted); letter-spacing: .06em; text-transform: uppercase; text-align: right; padding-right: 8px; }
.cell {
    aspect-ratio: 1 / 1.15;
    border-radius: 5px;
    background: #10101a;
    border: 1px solid #23232f;
    cursor: pointer;
    position: relative;
    font-size: 8px;
    color: transparent;
    display: flex; align-items: center; justify-content: center;
    user-select: none;
    transition: background .08s ease;
}
.cell:nth-child(4n+2) { border-left-color: #3a3a4c; }
.cell.on { color: rgba(255,255,255,.9); font-weight: 700; }
.deck[data-deck="a"] .cell.on { background: var(--laravel-red); border-color: #ff6a4d; box-shadow: 0 0 8px rgba(255,45,32,.45); }
.deck[data-deck="b"] .cell.on { background: var(--accent-b); border-color: #7dd8ff; box-shadow: 0 0 8px rgba(56,189,248,.45); color:#06222e; }
.cell.playhead { outline: 2px solid var(--gold); outline-offset: -1px; }

/* ---------- mixer ---------- */
.mixer {
    background: var(--panel);
    border: 1px solid var(--line);
    border-top: 3px solid var(--gold);
    border-radius: 18px;
    padding: 18px 14px;
    display: flex; flex-direction: column; align-items: center; gap: 18px;
}
.mixer h3 { font-size: 12px; letter-spacing: .2em; color: var(--muted); text-transform: uppercase; }
.xfade-wrap { width: 100%; text-align: center; }
.xfade-labels { display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; margin-bottom: 6px; }
.xfade-labels .a { color: var(--accent-a); }
.xfade-labels .b { color: var(--accent-b); }
#xfader { width: 100%; accent-color: var(--gold); }
.master { width: 100%; }
.master label { font-size: 10px; color: var(--muted); letter-spacing: .1em; text-transform: uppercase; display:block; margin-bottom: 6px; }
.master input { width: 100%; accent-color: var(--gold); }
.meter {
    width: 100%; height: 90px; border-radius: 10px;
    background: #0e0e16; border: 1px solid var(--line);
    display: flex; align-items: flex-end; gap: 3px; padding: 5px;
}
.meter i {
    flex: 1; display: block; border-radius: 2px;
    background: linear-gradient(to top, var(--laravel-red), var(--gold));
    height: 4%;
    transition: height .06s linear;
}
#syncBtn {
    width: 100%;
    padding: 10px; border-radius: 10px; cursor: pointer;
    font-weight: 800; letter-spacing: .1em; font-size: 12px;
    border: 1px solid var(--gold); color: var(--gold); background: transparent;
    transition: all .15s ease;
}
#syncBtn:hover { background: rgba(251,191,36,.12); }

/* ---------- footer ---------- */
footer { margin-top: 34px; text-align: center; color: var(--muted); font-size: 12px; line-height: 2; }
footer .quote { font-size: 15px; color: var(--text); font-style: italic; }
footer .quote b { color: var(--laravel-red); font-style: normal; }
footer a { color: #ffb3ad; text-decoration: none; }
kbd {
    background: var(--panel-2); border: 1px solid var(--line);
    border-radius: 4px; padding: 1px 6px; font-size: 11px;
}
</style>
</head>
<body>

<div id="startOverlay">
    <div class="card">
        <h2>🎧 PHP DJ へようこそ</h2>
        <p>
            すべてのサウンドは <b style="color:var(--laravel-red)">PHP がサーバーサイドで波形から合成</b>しています。<br>
            Laravel Live Japan 2026 のトーク「Making Music with PHP」へのトリビュートです。<br>
            ボタンを押すと PHP が生成した WAV サンプルを読み込みます。
        </p>
        <button id="startBtn">START DJ SET</button>
        <div id="loadState"></div>
    </div>
</div>

<div class="wrap">
    <header>
        <div class="logo"><span class="php">PHP</span> <span class="dj">DJ</span></div>
        <div class="tagline">
            A tribute to <b>Laravel Live Japan 2026</b> — Tachikawa Stage Garden, Tokyo ·
            全サウンド PHP 製・サーバーサイド波形合成
        </div>
        <div class="badges">
            <span class="badge red">♪ Making Music with PHP</span>
            <span class="badge">2026.05.26–27 立川ステージガーデン</span>
            <span class="badge">550+ Artisans / 40+ Countries</span>
            <span class="badge">Laravel {{ app()->version() }} / PHP {{ PHP_VERSION }}</span>
        </div>
    </header>

    <div class="console">
        <!-- DECK A -->
        <section class="deck" data-deck="a">
            <div class="deck-head">
                <div class="vinyl" id="vinyl-a"></div>
                <div class="deck-title">
                    <h2>DECK A</h2>
                    <div class="sub">Tachikawa Side</div>
                </div>
                <button class="playBtn" id="play-a">▶</button>
            </div>
            <div class="deck-controls">
                <div class="ctrl">
                    <label>BPM <output id="bpm-a-out">124</output></label>
                    <input type="range" id="bpm-a" min="70" max="180" value="124">
                </div>
                <div class="ctrl">
                    <label>Filter <output id="filter-a-out">OPEN</output></label>
                    <input type="range" id="filter-a" min="200" max="18000" value="18000">
                </div>
                <div class="ctrl">
                    <label>Pattern</label>
                    <select id="preset-a"></select>
                </div>
            </div>
            <div class="seq" id="seq-a"></div>
        </section>

        <!-- MIXER -->
        <section class="mixer">
            <h3>Mixer</h3>
            <div class="meter" id="meter">
                <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
            </div>
            <div class="xfade-wrap">
                <div class="xfade-labels"><span class="a">A</span><span class="b">B</span></div>
                <input type="range" id="xfader" min="0" max="100" value="50">
            </div>
            <div class="master">
                <label>Master Volume</label>
                <input type="range" id="masterVol" min="0" max="100" value="85">
            </div>
            <button id="syncBtn">SYNC BPM A→B</button>
        </section>

        <!-- DECK B -->
        <section class="deck" data-deck="b">
            <div class="deck-head">
                <div class="vinyl" id="vinyl-b"></div>
                <div class="deck-title">
                    <h2>DECK B</h2>
                    <div class="sub">Tokyo Side</div>
                </div>
                <button class="playBtn" id="play-b">▶</button>
            </div>
            <div class="deck-controls">
                <div class="ctrl">
                    <label>BPM <output id="bpm-b-out">128</output></label>
                    <input type="range" id="bpm-b" min="70" max="180" value="128">
                </div>
                <div class="ctrl">
                    <label>Filter <output id="filter-b-out">OPEN</output></label>
                    <input type="range" id="filter-b" min="200" max="18000" value="18000">
                </div>
                <div class="ctrl">
                    <label>Pattern</label>
                    <select id="preset-b"></select>
                </div>
            </div>
            <div class="seq" id="seq-b"></div>
        </section>
    </div>

    <footer>
        <div class="quote">“<b>Build weird stuff.</b>” — Marcel Pociot, <i>Making Music with PHP</i>, Laravel Live Japan 2026</div>
        <div>
            グリッドをクリックしてビートを打ち込み、BASS / STAB の行はクリックでノートが切り替わります。<br>
            クロスフェーダーで DECK A / B をミックス。<kbd>Space</kbd> で両デッキ同時スタート/ストップ。<br>
            Sound engine: <a href="/api/samples" target="_blank">PHP-synthesized WAV samples</a> (app/Audio/Synth.php)
        </div>
    </footer>
</div>

<script>
"use strict";

/* ================= sample & pattern definitions ================= */

// track id -> which PHP sample it triggers. bass/stab rows cycle notes.
const TRACKS = [
    { id: "kick",  label: "Kick",   type: "hit",  sample: "kick" },
    { id: "snare", label: "Snare",  type: "hit",  sample: "snare" },
    { id: "hihat", label: "HiHat",  type: "hit",  sample: "hihat" },
    { id: "open",  label: "OpenHat",type: "hit",  sample: "openhat" },
    { id: "clap",  label: "Clap",   type: "hit",  sample: "clap" },
    { id: "bass",  label: "Bass",   type: "note", notes: ["bass-c", "bass-eb", "bass-f", "bass-g"],
      short: { "bass-c": "C", "bass-eb": "E♭", "bass-f": "F", "bass-g": "G" } },
    { id: "stab",  label: "Stab",   type: "note", notes: ["stab-c", "stab-f", "stab-g", "stab-bb"],
      short: { "stab-c": "Cm", "stab-f": "Fm", "stab-g": "Gm", "stab-bb": "B♭" } },
];
const STEPS = 16;
const ALL_SAMPLES = ["kick","snare","hihat","openhat","clap",
    "bass-c","bass-eb","bass-f","bass-g","stab-c","stab-f","stab-g","stab-bb","ride","tom"];

// helper: build a pattern object. hits are 0/1 arrays, notes are sample-name-or-null arrays.
function P(rows) {
    const p = {};
    for (const t of TRACKS) {
        p[t.id] = rows[t.id] ?? Array(STEPS).fill(t.type === "hit" ? 0 : null);
    }
    return p;
}
const _ = null;

const PRESETS = {
    "tachikawa-house": { name: "Tachikawa House (124)", bpm: 124, pattern: P({
        kick:  [1,0,0,0, 1,0,0,0, 1,0,0,0, 1,0,0,0],
        hihat: [0,0,1,0, 0,0,1,0, 0,0,1,0, 0,0,1,0],
        open:  [0,0,0,0, 0,0,0,0, 0,0,0,0, 0,0,1,0],
        clap:  [0,0,0,0, 1,0,0,0, 0,0,0,0, 1,0,0,0],
        bass:  ["bass-c",_,_,"bass-c", _,_,"bass-eb",_, "bass-c",_,_,"bass-c", _,_,"bass-g",_],
        stab:  [_,_,_,_, _,_,"stab-c",_, _,_,_,_, _,_,"stab-f",_],
    })},
    "tokyo-techno": { name: "Tokyo Techno (132)", bpm: 132, pattern: P({
        kick:  [1,0,0,0, 1,0,0,0, 1,0,0,0, 1,0,0,1],
        snare: [0,0,0,0, 0,0,0,0, 0,0,0,0, 0,0,1,0],
        hihat: [1,1,0,1, 1,1,0,1, 1,1,0,1, 1,1,0,1],
        open:  [0,0,1,0, 0,0,1,0, 0,0,1,0, 0,0,1,0],
        bass:  ["bass-c","bass-c",_,_, "bass-c",_,_,"bass-c", _,"bass-c",_,_, "bass-eb",_,_,_],
        stab:  [_,_,_,_, _,_,_,_, "stab-c",_,_,_, _,_,_,_],
    })},
    "shibuya-breaks": { name: "Shibuya Breaks (138)", bpm: 138, pattern: P({
        kick:  [1,0,0,0, 0,0,1,0, 0,0,1,0, 0,0,0,0],
        snare: [0,0,0,0, 1,0,0,0, 0,0,0,0, 1,0,0,1],
        hihat: [1,0,1,0, 0,1,1,0, 1,0,1,1, 0,1,0,1],
        clap:  [0,0,0,0, 0,0,0,0, 0,0,0,1, 0,0,0,0],
        bass:  ["bass-g",_,_,_, _,_,"bass-f",_, _,"bass-g",_,_, "bass-eb",_,_,_],
        stab:  [_,_,"stab-g",_, _,_,_,_, _,_,"stab-bb",_, _,_,_,_],
    })},
    "showa-park-ambient": { name: "Showa Park Chill (98)", bpm: 98, pattern: P({
        kick:  [1,0,0,0, 0,0,0,0, 1,0,0,0, 0,0,0,0],
        hihat: [0,0,1,0, 0,0,1,0, 0,0,1,0, 0,0,1,0],
        snare: [0,0,0,0, 1,0,0,0, 0,0,0,0, 1,0,0,0],
        bass:  ["bass-f",_,_,_, _,_,_,_, "bass-c",_,_,_, _,_,_,_],
        stab:  [_,_,_,_, "stab-f",_,_,_, _,_,_,_, "stab-c",_,_,_],
    })},
    "empty": { name: "Empty (自由に打ち込み)", bpm: 120, pattern: P({}) },
};

/* ================= audio engine ================= */

let ctx = null;
const buffers = {};       // sample name -> AudioBuffer
const decks = {};         // "a"/"b" -> deck state
let masterGain, analyser;

async function initAudio() {
    ctx = new (window.AudioContext || window.webkitAudioContext)();
    masterGain = ctx.createGain();
    analyser = ctx.createAnalyser();
    analyser.fftSize = 64;
    masterGain.connect(analyser);
    analyser.connect(ctx.destination);
    masterGain.gain.value = 0.85;

    const state = document.getElementById("loadState");
    let done = 0;
    await Promise.all(ALL_SAMPLES.map(async name => {
        const res = await fetch(`/api/sample/${name}`);
        if (!res.ok) throw new Error(`sample ${name}: HTTP ${res.status}`);
        const arr = await res.arrayBuffer();
        buffers[name] = await ctx.decodeAudioData(arr);
        state.textContent = `PHP がサンプルを合成中… ${++done}/${ALL_SAMPLES.length}`;
    }));
}

function makeDeck(key) {
    const gain = ctx.createGain();
    const filter = ctx.createBiquadFilter();
    filter.type = "lowpass";
    filter.frequency.value = 18000;
    gain.connect(filter);
    filter.connect(masterGain);

    return {
        key, gain, filter,
        playing: false,
        bpm: key === "a" ? 124 : 128,
        step: 0,
        nextTime: 0,
        pattern: JSON.parse(JSON.stringify(
            PRESETS[key === "a" ? "tachikawa-house" : "tokyo-techno"].pattern)),
        cells: {},   // trackId -> [cell elements]
    };
}

function trigger(deck, sample, time) {
    const buf = buffers[sample];
    if (!buf) return;
    const src = ctx.createBufferSource();
    src.buffer = buf;
    src.connect(deck.gain);
    src.start(time);
}

// lookahead scheduler (shared timer, per-deck clocks)
const LOOKAHEAD = 0.12;
function schedule() {
    for (const deck of Object.values(decks)) {
        if (!deck.playing) continue;
        while (deck.nextTime < ctx.currentTime + LOOKAHEAD) {
            const stepDur = 60 / deck.bpm / 4; // 16th notes
            const s = deck.step;
            for (const t of TRACKS) {
                const v = deck.pattern[t.id][s];
                if (t.type === "hit" && v) trigger(deck, t.sample, deck.nextTime);
                if (t.type === "note" && v) trigger(deck, v, deck.nextTime);
            }
            const at = deck.nextTime;
            const stepNow = s;
            setTimeout(() => paintPlayhead(deck, stepNow),
                Math.max(0, (at - ctx.currentTime) * 1000));
            deck.step = (s + 1) % STEPS;
            deck.nextTime += stepDur;
        }
    }
}
setInterval(schedule, 40);

function paintPlayhead(deck, step) {
    if (!deck.playing) return;
    for (const t of TRACKS) {
        deck.cells[t.id].forEach((c, i) => c.classList.toggle("playhead", i === step));
    }
}
function clearPlayhead(deck) {
    for (const t of TRACKS) deck.cells[t.id].forEach(c => c.classList.remove("playhead"));
}

/* ================= crossfader / master ================= */

function applyXfade() {
    const x = document.getElementById("xfader").value / 100;
    // equal-power crossfade
    decks.a.gain.gain.value = Math.cos(x * Math.PI / 2);
    decks.b.gain.gain.value = Math.cos((1 - x) * Math.PI / 2);
}

/* ================= UI construction ================= */

function buildSequencer(deck) {
    const root = document.getElementById(`seq-${deck.key}`);
    root.innerHTML = "";
    for (const t of TRACKS) {
        const row = document.createElement("div");
        row.className = "row";
        const name = document.createElement("span");
        name.className = "name";
        name.textContent = t.label;
        row.appendChild(name);
        deck.cells[t.id] = [];
        for (let i = 0; i < STEPS; i++) {
            const cell = document.createElement("div");
            cell.className = "cell";
            cell.addEventListener("click", () => {
                if (t.type === "hit") {
                    deck.pattern[t.id][i] = deck.pattern[t.id][i] ? 0 : 1;
                } else {
                    // cycle: null -> note1 -> note2 ... -> null
                    const cur = deck.pattern[t.id][i];
                    const idx = cur === null ? -1 : t.notes.indexOf(cur);
                    deck.pattern[t.id][i] = idx + 1 >= t.notes.length ? null : t.notes[idx + 1];
                    if (deck.pattern[t.id][i] && ctx) trigger(deck, deck.pattern[t.id][i], ctx.currentTime);
                }
                paintCell(deck, t, i);
            });
            row.appendChild(cell);
            deck.cells[t.id].push(cell);
        }
        root.appendChild(row);
    }
    paintAll(deck);
}

function paintCell(deck, t, i) {
    const cell = deck.cells[t.id][i];
    const v = deck.pattern[t.id][i];
    cell.classList.toggle("on", !!v);
    cell.textContent = t.type === "note" && v ? t.short[v] : "";
}
function paintAll(deck) {
    for (const t of TRACKS) for (let i = 0; i < STEPS; i++) paintCell(deck, t, i);
}

function setupDeckUI(key) {
    const deck = decks[key];
    buildSequencer(deck);

    // preset select
    const sel = document.getElementById(`preset-${key}`);
    for (const [id, p] of Object.entries(PRESETS)) {
        const o = document.createElement("option");
        o.value = id; o.textContent = p.name;
        sel.appendChild(o);
    }
    sel.value = key === "a" ? "tachikawa-house" : "tokyo-techno";
    sel.addEventListener("change", () => {
        const p = PRESETS[sel.value];
        deck.pattern = JSON.parse(JSON.stringify(p.pattern));
        deck.bpm = p.bpm;
        const bpmEl = document.getElementById(`bpm-${key}`);
        bpmEl.value = p.bpm;
        document.getElementById(`bpm-${key}-out`).value = p.bpm;
        paintAll(deck);
    });

    // bpm
    const bpmEl = document.getElementById(`bpm-${key}`);
    bpmEl.addEventListener("input", () => {
        deck.bpm = +bpmEl.value;
        document.getElementById(`bpm-${key}-out`).value = bpmEl.value;
    });

    // filter
    const fEl = document.getElementById(`filter-${key}`);
    fEl.addEventListener("input", () => {
        deck.filter.frequency.value = +fEl.value;
        document.getElementById(`filter-${key}-out`).value =
            +fEl.value >= 17800 ? "OPEN" : `${(fEl.value/1000).toFixed(1)}k`;
    });

    // play
    document.getElementById(`play-${key}`).addEventListener("click", () => togglePlay(key));
}

function togglePlay(key) {
    const deck = decks[key];
    deck.playing = !deck.playing;
    if (deck.playing) {
        deck.step = 0;
        deck.nextTime = ctx.currentTime + 0.06;
    } else {
        clearPlayhead(deck);
    }
    document.getElementById(`play-${key}`).classList.toggle("on", deck.playing);
    document.getElementById(`play-${key}`).textContent = deck.playing ? "■" : "▶";
    document.getElementById(`vinyl-${key}`).classList.toggle("spin", deck.playing);
}

/* ================= meter ================= */

function drawMeter() {
    requestAnimationFrame(drawMeter);
    if (!analyser) return;
    const data = new Uint8Array(analyser.frequencyBinCount);
    analyser.getByteFrequencyData(data);
    const bars = document.querySelectorAll("#meter i");
    const chunk = Math.floor(data.length / bars.length);
    bars.forEach((bar, i) => {
        let sum = 0;
        for (let j = 0; j < chunk; j++) sum += data[i * chunk + j];
        bar.style.height = `${Math.max(4, (sum / chunk / 255) * 100)}%`;
    });
}

/* ================= boot ================= */

document.getElementById("startBtn").addEventListener("click", async () => {
    const btn = document.getElementById("startBtn");
    btn.disabled = true;
    try {
        await initAudio();
        decks.a = makeDeck("a");
        decks.b = makeDeck("b");
        setupDeckUI("a");
        setupDeckUI("b");
        applyXfade();
        document.getElementById("xfader").addEventListener("input", applyXfade);
        document.getElementById("masterVol").addEventListener("input", e => {
            masterGain.gain.value = e.target.value / 100;
        });
        document.getElementById("syncBtn").addEventListener("click", () => {
            decks.b.bpm = decks.a.bpm;
            document.getElementById("bpm-b").value = decks.a.bpm;
            document.getElementById("bpm-b-out").value = decks.a.bpm;
        });
        document.addEventListener("keydown", e => {
            if (e.code === "Space" && e.target === document.body) {
                e.preventDefault();
                const any = decks.a.playing || decks.b.playing;
                if (any) { if (decks.a.playing) togglePlay("a"); if (decks.b.playing) togglePlay("b"); }
                else { togglePlay("a"); togglePlay("b"); }
            }
        });
        drawMeter();
        document.getElementById("startOverlay").remove();
    } catch (err) {
        btn.disabled = false;
        document.getElementById("loadState").textContent = `読み込みに失敗しました: ${err.message}`;
    }
});
</script>
</body>
</html>
