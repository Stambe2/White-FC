<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Antica — ENIGMA_SIM</title>
<link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Exo+2:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --verde:       #00ff88;
  --verde-s:     #00cc6a;
  --verde-dim:   rgba(0,255,136,0.13);
  --verde-brd:   rgba(0,255,136,0.2);
  --nero:        #050a05;
  --nero-card:   #0d160d;
  --g-testo:     #8aaa8a;
  --b-testo:     #d8f0d8;
  --ciano:       #00e5ff;
  --ciano-dim:   rgba(0,229,255,0.1);
  --ciano-brd:   rgba(0,229,255,0.2);
  --giallo:      #f0c050;
  --rosso:       #ff4444;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html, body { width: 100%; }

body {
  background-color: var(--nero);
  background-image:
    radial-gradient(ellipse at 10% 20%, rgba(0,255,136,.05) 0%, transparent 50%),
    radial-gradient(ellipse at 90% 80%, rgba(0,229,255,.04) 0%, transparent 50%);
  color: var(--b-testo);
  font-family: 'Exo 2', sans-serif;
  min-height: 100vh;
  padding: 2rem 1rem 5rem;
  position: relative;
  overflow-x: hidden;
}

body::before {
  content: '';
  position: fixed; inset: 0;
  background: repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,.03) 2px,rgba(0,0,0,.03) 4px);
  pointer-events: none; z-index: 0;
}
body > * { position: relative; z-index: 1; }

.page-wrap {
  width: 100%;
  max-width: 780px;
  margin: 0 auto;
}

nav {
  position: fixed; top:0; left:0; right:0; z-index:100;
  display: flex; justify-content: space-between; align-items: center;
  padding: 0.9rem 2.5rem;
  background: rgba(5,10,5,.93);
  border-bottom: 1px solid var(--verde-brd);
  backdrop-filter: blur(14px);
  animation: fadeDown .6s ease both;
}
.nav-logo {
  font-family: 'Share Tech Mono', monospace;
  font-size: .9rem; color: var(--verde);
  letter-spacing: .15em; text-shadow: 0 0 12px rgba(0,255,136,.5);
}
.nav-links { display: flex; gap: .3rem; }
.nav-links a {
  text-decoration: none; color: var(--g-testo);
  font-family: 'Share Tech Mono', monospace;
  font-size: .68rem; letter-spacing: .18em; text-transform: uppercase;
  padding: .45rem .9rem; border-radius: 2px;
  border: 1px solid transparent; transition: all .2s;
}
.nav-links a:hover  { color: var(--verde); border-color: var(--verde-brd); background: var(--verde-dim); }
.nav-links a.active { color: var(--verde); border-color: rgba(0,255,136,.4); background: var(--verde-dim); }

.tappa-badge {
  margin-top: 6.5rem; margin-bottom: 1.2rem;
  display: flex; align-items: center; justify-content: center; gap: .6rem;
  font-family: 'Share Tech Mono', monospace;
  font-size: .63rem; letter-spacing: .22em; text-transform: uppercase;
  color: var(--g-testo);
  animation: fadeDown .6s ease .15s both;
}
.tappa-badge .current { color: var(--verde); font-weight: 700; }
.tappa-linea { width: 28px; height: 1px; background: var(--verde-brd); }

header {
  text-align: center; margin-bottom: 2.2rem;
  animation: fadeDown .8s ease .2s both;
}
.icona-header {
  font-size: 2.6rem; margin-bottom: .7rem;
  filter: drop-shadow(0 0 18px rgba(0,255,136,.6));
  animation: pulse-verde 3s ease infinite;
}
h1 {
  font-family: 'Exo 2', sans-serif;
  font-size: clamp(1.5rem, 4.5vw, 2.8rem);
  font-weight: 700; letter-spacing: .12em; text-transform: uppercase;
  background: linear-gradient(135deg, #fff 0%, var(--verde) 60%, var(--verde-s) 100%);
  -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
  margin-bottom: .4rem;
}
.sottotitolo {
  font-family: 'Share Tech Mono', monospace;
  color: var(--g-testo); font-size: .8rem; letter-spacing: .12em;
}
.cursor {
  display: inline-block; width: 8px; height: 1em; background: var(--verde);
  margin-left: 2px; vertical-align: text-bottom;
  animation: blink 1s step-end infinite;
}
.divisore {
  width: 240px; height: 1px;
  background: linear-gradient(90deg, transparent, var(--verde-s), transparent);
  margin: 1rem auto; opacity: .5;
}

.hud-bar {
  display: flex; align-items: center; justify-content: space-between;
  padding: .65rem 1.2rem;
  background: var(--nero-card);
  border: 1px solid var(--verde-brd); border-radius: 3px;
  margin-bottom: 1.2rem;
  animation: fadeUp .6s ease .2s both;
  flex-wrap: wrap; gap: .8rem;
}
.hud-group { display: flex; gap: 1.5rem; align-items: center; flex-wrap: wrap; }
.hud-item  { display: flex; flex-direction: column; align-items: center; gap: .05rem; min-width: 44px; }
.hud-val {
  font-family: 'Share Tech Mono', monospace;
  font-size: 1.3rem; color: var(--verde); line-height: 1;
  text-shadow: 0 0 10px rgba(0,255,136,.4); transition: all .2s;
}
.hud-val.giallo { color: var(--giallo); text-shadow: 0 0 10px rgba(240,192,80,.4); }
.hud-val.flash  { animation: flash-val .4s ease; }
.hud-lbl {
  font-family: 'Share Tech Mono', monospace;
  font-size: .44rem; letter-spacing: .18em; text-transform: uppercase;
  color: var(--g-testo); opacity: .5;
}
.hud-sep { width: 1px; height: 26px; background: var(--verde-brd); }

.timer-wrap { flex: 1; max-width: 175px; }
.timer-label-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: .3rem; }
.timer-label {
  font-family: 'Share Tech Mono', monospace;
  font-size: .45rem; letter-spacing: .12em; text-transform: uppercase;
  color: var(--g-testo); opacity: .5;
}
.timer-num {
  font-family: 'Share Tech Mono', monospace;
  font-size: .75rem; color: var(--verde);
  text-shadow: 0 0 6px rgba(0,255,136,.4); transition: color .3s;
}
.timer-num.urgent { color: var(--rosso); animation: blink .5s step-end infinite; }
.timer-bg { height: 4px; background: rgba(0,255,136,.1); border-radius: 2px; overflow: hidden; }
.timer-fill {
  height: 100%; border-radius: 2px;
  background: linear-gradient(90deg, var(--verde-s), var(--verde));
  transition: width .9s linear, background .5s;
}
.timer-fill.urgent { background: linear-gradient(90deg, #a00, var(--rosso)); }

.card {
  background: var(--nero-card);
  border: 1px solid var(--verde-brd); border-radius: 3px;
  padding: 2rem 2.2rem; width: 100%;
  box-shadow: 0 0 0 1px rgba(0,255,136,.04), 0 0 40px rgba(0,255,136,.05), 0 20px 60px rgba(0,0,0,.8);
  animation: fadeUp .8s ease .3s both;
  position: relative; overflow: hidden;
  margin-bottom: 1.5rem;
}
.card::after {
  content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px;
  background: linear-gradient(90deg, transparent, var(--verde-s), transparent); opacity: .6;
}
.card-tag {
  position: absolute; top: .6rem; right: .9rem;
  font-family: 'Share Tech Mono', monospace; font-size: .56rem;
  color: var(--verde); opacity: .3; letter-spacing: .1em;
}
.sec-label {
  font-family: 'Share Tech Mono', monospace;
  font-size: .62rem; letter-spacing: .22em; text-transform: uppercase;
  color: var(--verde); opacity: .75; margin-bottom: .7rem;
}
.card h3 {
  font-family: 'Exo 2', sans-serif; font-size: 1rem; font-weight: 700;
  color: #e8ffe8; letter-spacing: .06em; text-transform: uppercase; margin-bottom: .9rem;
}
.card-desc {
  font-family: 'Exo 2', sans-serif; font-size: .9rem; font-weight: 300;
  line-height: 1.8; color: var(--g-testo); margin-bottom: 1.2rem;
}
.card-desc em { color: var(--verde); font-style: normal; }
.div-card {
  width: 100%; height: 1px;
  background: linear-gradient(90deg, transparent, var(--verde-brd), transparent);
  margin: 1.3rem 0;
}

.pausa-overlay { display: none; }

.msg-box {
  background: rgba(0,0,0,.5);
  border: 1px solid var(--verde-brd); border-radius: 3px;
  overflow: hidden; margin-bottom: 1rem;
}
.box-head {
  background: rgba(0,255,136,.06); border-bottom: 1px solid var(--verde-brd);
  padding: .42rem .9rem; display: flex; justify-content: space-between; align-items: center;
}
.box-head-label {
  font-family: 'Share Tech Mono', monospace;
  font-size: .52rem; letter-spacing: .18em; text-transform: uppercase;
  color: var(--verde); opacity: .7;
}
.box-head-meta {
  font-family: 'Share Tech Mono', monospace;
  font-size: .5rem; color: var(--g-testo); opacity: .4;
}
.msg-body {
  padding: .9rem 1.1rem;
  font-family: 'Share Tech Mono', monospace;
  font-size: .95rem; letter-spacing: .25em; color: var(--verde);
  line-height: 1.7; word-break: break-all;
  text-shadow: 0 0 8px rgba(0,255,136,.25); transition: all .3s;
}
.msg-body.glitch { animation: glitch .35s ease; }

.rotori-grid {
  display: grid; grid-template-columns: repeat(3,1fr); gap: 1rem;
  margin-bottom: 1rem;
}
@media(max-width: 500px) { .rotori-grid { grid-template-columns: 1fr; } }

.rotore {
  background: rgba(0,0,0,.5);
  border: 1px solid var(--verde-brd); border-radius: 3px; overflow: hidden;
  transition: border-color .25s, box-shadow .25s;
}
.rotore:hover { border-color: rgba(0,255,136,.45); box-shadow: 0 0 14px rgba(0,255,136,.07); }
.rot-head {
  background: rgba(0,255,136,.06); border-bottom: 1px solid var(--verde-brd);
  padding: .4rem .8rem; display: flex; justify-content: space-between; align-items: center;
}
.rot-nome {
  font-family: 'Share Tech Mono', monospace;
  font-size: .52rem; letter-spacing: .14em; text-transform: uppercase;
  color: var(--verde); opacity: .65;
}
.rot-sub {
  font-family: 'Share Tech Mono', monospace;
  font-size: .43rem; color: var(--g-testo); opacity: .32;
}
.rot-drum {
  padding: .5rem .5rem .3rem;
  display: flex; flex-direction: column; align-items: center; gap: 1px;
  position: relative;
}
.drum-line {
  position: absolute; left: 6px; right: 6px; height: 1px; top: 50%;
  background: linear-gradient(90deg, transparent, rgba(0,255,136,.22), transparent);
  pointer-events: none;
}
.d-row { display: flex; justify-content: center; width: 100%; }
.d-cell {
  font-family: 'Share Tech Mono', monospace;
  font-size: .7rem; width: 24px; height: 20px;
  display: flex; align-items: center; justify-content: center;
  border-radius: 2px; transition: all .12s;
  color: var(--g-testo); opacity: .18; flex-shrink: 0;
}
.d-cell.near   { opacity: .42; color: var(--verde-s); }
.d-cell.active {
  color: var(--verde); opacity: 1; font-size: .92rem; font-weight: 700;
  background: rgba(0,255,136,.1); border: 1px solid rgba(0,255,136,.35);
  text-shadow: 0 0 10px rgba(0,255,136,.7); width: 28px; height: 24px;
}
.rot-btns {
  display: flex; gap: .4rem; padding: .4rem .8rem .55rem;
}
.btn-rot {
  flex: 1; padding: .38rem 0;
  font-family: 'Share Tech Mono', monospace; font-size: .72rem;
  color: var(--verde); background: rgba(0,255,136,.05);
  border: 1px solid var(--verde-brd); border-radius: 2px;
  cursor: pointer; transition: all .15s; user-select: none;
}
.btn-rot:hover  { background: var(--verde-dim); border-color: rgba(0,255,136,.45); }
.btn-rot:active { background: rgba(0,255,136,.2); transform: scale(.96); }

.cfg-row {
  display: flex; align-items: center; gap: .8rem;
  padding: .52rem 1rem;
  background: rgba(0,0,0,.45); border: 1px solid var(--verde-brd); border-radius: 3px;
  flex-wrap: wrap; margin-bottom: 1rem;
}
.cfg-label {
  font-family: 'Share Tech Mono', monospace;
  font-size: .5rem; letter-spacing: .14em; text-transform: uppercase;
  color: var(--g-testo); opacity: .5;
}
.cfg-val {
  font-family: 'Share Tech Mono', monospace;
  font-size: 1rem; letter-spacing: .3em;
  color: var(--giallo); text-shadow: 0 0 8px rgba(240,192,80,.4);
}
.cfg-hint {
  font-family: 'Share Tech Mono', monospace;
  font-size: .44rem; color: var(--g-testo); opacity: .28; margin-left: auto;
}

.decode-box {
  background: rgba(0,0,0,.45);
  border: 1px solid var(--ciano-brd); border-radius: 3px;
  overflow: hidden; margin-bottom: 1rem;
  transition: border-color .4s, box-shadow .4s;
}
.decode-box.completo {
  border-color: rgba(0,255,136,.55); box-shadow: 0 0 22px rgba(0,255,136,.1);
}
.dec-head {
  background: rgba(0,229,255,.05); border-bottom: 1px solid var(--ciano-brd);
  padding: .42rem .9rem; display: flex; justify-content: space-between; align-items: center;
}
.dec-head-label {
  font-family: 'Share Tech Mono', monospace;
  font-size: .52rem; letter-spacing: .18em; text-transform: uppercase;
  color: var(--ciano); opacity: .7;
}
.dec-pct {
  font-family: 'Share Tech Mono', monospace;
  font-size: .52rem; color: var(--g-testo); opacity: .4; transition: color .3s;
}
.dec-pct.ok { color: var(--verde); opacity: 1; text-shadow: 0 0 6px rgba(0,255,136,.4); }
.dec-body {
  padding: .9rem 1.1rem;
  font-family: 'Share Tech Mono', monospace;
  font-size: .95rem; letter-spacing: .2em; line-height: 1.7;
  word-break: break-all; min-height: 3rem;
}
.dc    { display: inline; transition: color .1s; }
.dc.ok { color: var(--verde); text-shadow: 0 0 6px rgba(0,255,136,.4); }
.dc.nr { color: var(--giallo); opacity: .75; }
.dc.bd { color: var(--rosso); opacity: .45; }

.ctrl-row { display: flex; gap: .7rem; flex-wrap: wrap; margin-bottom: 1rem; }
.btn {
  display: inline-flex; align-items: center; gap: .42rem;
  padding: .52rem 1.1rem;
  font-family: 'Share Tech Mono', monospace;
  font-size: .62rem; letter-spacing: .13em; text-transform: uppercase;
  border-radius: 2px; cursor: pointer; transition: all .2s; border: none;
}
.btn.pausa   { color: var(--giallo); background: rgba(240,192,80,.09); border: 1px solid rgba(240,192,80,.3); }
.btn.pausa:hover { background: rgba(240,192,80,.18); border-color: rgba(240,192,80,.55); }
.btn.pausa.on { color: var(--verde); background: var(--verde-dim); border-color: var(--verde-brd); }
.btn.ind     { color: var(--ciano); background: var(--ciano-dim); border: 1px solid var(--ciano-brd); }
.btn.ind:hover { background: rgba(0,229,255,.2); border-color: rgba(0,229,255,.5); }
.btn.ind:disabled, .btn.pausa:disabled { opacity: .3; cursor: not-allowed; }
.btn.reset   { color: var(--g-testo); background: rgba(0,0,0,.35); border: 1px solid var(--verde-brd); }
.btn.reset:hover { color: var(--b-testo); background: rgba(255,255,255,.05); }

.indizi-list { display: flex; flex-direction: column; gap: .5rem; margin-bottom: 1rem; }
.ind-item {
  padding: .52rem .9rem;
  background: rgba(0,0,0,.4); border: 1px solid var(--ciano-brd); border-radius: 2px;
  font-family: 'Share Tech Mono', monospace; font-size: .68rem;
  color: var(--ciano); line-height: 1.55;
  animation: fadeUp .3s ease;
}
.ind-item strong { color: var(--b-testo); }

.feedback {
  padding: .9rem 1.1rem; border-radius: 2px; display: none;
  font-family: 'Share Tech Mono', monospace; font-size: .7rem;
  line-height: 1.7; letter-spacing: .04em; white-space: pre-line;
  animation: fadeUp .3s ease;
}
.feedback.show { display: block; }
.feedback.ok { color: var(--verde); background: rgba(0,255,136,.07); border: 1px solid rgba(0,255,136,.2); }

.btn-rigioca {
  display: none; align-items: center; gap: .5rem;
  padding: .72rem 1.7rem; margin-top: 1rem;
  font-family: 'Share Tech Mono', monospace;
  font-size: .7rem; letter-spacing: .18em; text-transform: uppercase;
  color: var(--nero); background: linear-gradient(135deg, var(--verde), var(--verde-s));
  border: none; border-radius: 2px; cursor: pointer;
  box-shadow: 0 4px 18px rgba(0,255,136,.25); transition: all .2s;
}
.btn-rigioca:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,255,136,.4); }
.btn-rigioca.show  { display: inline-flex; }

.nav-tappo {
  display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;
  animation: fadeUp .8s ease .5s both;
}
.btn-tappa {
  display: inline-flex; align-items: center; gap: .5rem;
  padding: .72rem 1.6rem;
  font-family: 'Share Tech Mono', monospace;
  font-size: .72rem; letter-spacing: .15em; text-transform: uppercase; text-decoration: none;
  border-radius: 2px; transition: all .2s;
}
.btn-tappa.back { color: var(--g-testo); border: 1px solid var(--verde-brd); background: transparent; }
.btn-tappa.back:hover { color: var(--verde); border-color: rgba(0,255,136,.5); background: var(--verde-dim); transform: translateX(-2px); }

@keyframes fadeDown { from{opacity:0;transform:translateY(-16px);}to{opacity:1;transform:translateY(0);} }
@keyframes fadeUp   { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);} }
@keyframes pulse-verde { 0%,100%{filter:drop-shadow(0 0 10px rgba(0,255,136,.5));}50%{filter:drop-shadow(0 0 26px rgba(0,255,136,.85));} }
@keyframes blink    { 0%,100%{opacity:1;}50%{opacity:0;} }
@keyframes flash-val{ 0%{color:var(--verde);}50%{color:var(--b-testo);transform:scale(1.15);}100%{color:var(--verde);} }
@keyframes glitch   { 0%,100%{transform:none;filter:none;}25%{transform:skewX(3deg);filter:brightness(1.4);}50%{transform:skewX(-2deg);}75%{transform:none;filter:brightness(1.2);} }
@keyframes drum-tick{ 0%{transform:translateY(0);}40%{transform:translateY(-5px);}100%{transform:translateY(0);} }
</style>
</head>
<body>

<nav>
  <div class="nav-logo">NASCITA CRITTOGRAFIA MODERNA</div>
  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="storia.php" class="active">Storia</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<div class="page-wrap">

  <div class="tappa-badge">
    <span>Tappa 1</span><div class="tappa-linea"></div>
    <span>Tappa 2</span><div class="tappa-linea"></div>
    <span class="current">Tappa 3</span><div class="tappa-linea"></div>
    <span>Tappa 4</span><div class="tappa-linea"></div>
    <span>Tappa 5</span> <div class="tappa-linea"></div><span>Tappa 6</span>
  </div>

  <header>
    <div class="icona-header">⚙️</div>
    <h1>ENIGMA_SIM</h1>
    <div class="divisore"></div>
    <p class="sottotitolo">// Simula i Rotori · Decifra il Messaggio<span class="cursor"></span></p>
  </header>

  <div class="hud-bar">
    <div class="hud-group">
      <div class="hud-item">
        <div class="hud-val giallo" id="hud-rc">0</div>
        <div class="hud-lbl">Riconfig.</div>
      </div>
    </div>
    <div class="timer-wrap">
      <div class="timer-label-row">
        <span class="timer-label">// prossima riconfigurazione</span>
        <span style="display:flex;align-items:center;gap:.4rem;">
          <span class="timer-pausa-badge" id="pausa-badge" style="display:none;font-family:'Share Tech Mono',monospace;font-size:.46rem;letter-spacing:.14em;color:var(--giallo);border:1px solid rgba(240,192,80,.35);padding:.1rem .35rem;border-radius:2px;">PAUSA</span>
          <span class="timer-num" id="tnum">60</span>
        </span>
      </div>
      <div class="timer-bg"><div class="timer-fill" id="tbar" style="width:100%"></div></div>
    </div>
  </div>

  <div id="area-gioco"></div>

  <div class="nav-tappo">
    <a href="Tappa3.php" class="btn-tappa back">← Torna alla Teoria</a>
  </div>

</div>

<script>
// ── COSTANTI ENIGMA (permutazioni storiche reali) ─────────────
// Usando le permutazioni vere dell'Enigma I, la soluzione è UNICA (26³ tentativi, 1 sola risposta corretta)
const ABC = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

// Rotori storici Enigma I
const PERM = [
  'EKMFLGDQVZNTOWYHXUSPAIBRCJ', // Rotor I
  'AJDKSIRUXBLHWTMCQGZNPYFVOE', // Rotor II
  'BDFHJLCPRTXVZNYEIWGAKMUSQO', // Rotor III
];

// Permutazioni inverse (per il percorso backward)
const PERM_INV = PERM.map(p => {
  const inv = new Array(26);
  for (let i = 0; i < 26; i++) inv[p.charCodeAt(i) - 65] = ABC[i];
  return inv.join('');
});

// Riflettore B storico
const RIFL = 'YRUHQSLDPXNGOKMIEBFZCWVJAT';

// ── FUNZIONE ENIGMA (simmetrica: enigma(enigma(x,k),k) === x) ─
// Usa permutazioni reali: ogni configurazione ha UN'UNICA soluzione
function enigma(testo, pos) {
  return testo.toUpperCase().replace(/[^A-Z]/g, '').split('').map(c => {
    let n = c.charCodeAt(0) - 65;
    // Forward: attraverso i 3 rotori con offset di posizione
    for (let r = 0; r < 3; r++) {
      n = (PERM[r].charCodeAt((n + pos[r]) % 26) - 65 - pos[r] + 26) % 26;
    }
    // Riflettore
    n = RIFL.charCodeAt(n) - 65;
    // Backward: attraverso i 3 rotori in ordine inverso
    for (let r = 2; r >= 0; r--) {
      n = (PERM_INV[r].charCodeAt((n + pos[r]) % 26) - 65 - pos[r] + 26) % 26;
    }
    return ABC[n];
  }).join('');
}

function avanzaRotori(p) {
  const r = [...p];
  r[0] = (r[0] + 1) % 26;
  if (r[0] === 0) { r[1] = (r[1] + 1) % 26; if (r[1] === 0) r[2] = (r[2] + 1) % 26; }
  return r;
}

// ── POOL DI MESSAGGI ─────────────────────────────────────────
const pool = [
  { testo:'ATTACCARE ALBA',        contesto:'Fronte orientale, 1941' },
  { testo:'RITIRATA IMMEDIATA',    contesto:'Berlino, 1942' },
  { testo:'SOMMERGIBILE ALFA',     contesto:'Atlantico Nord, 1942' },
  { testo:'DIFENDERE LA POSIZIONE',contesto:'Stalingrado, 1943' },
  { testo:'LA GUERRA E FINITA',    contesto:'Berlino, maggio 1945' },
  { testo:'OPERAZIONE BARBAROSSA', contesto:'OKW Berlino, giugno 1941' },
  { testo:'AVANZARE VERSO EST',    contesto:'Gruppo Armate Centro, 1941' },
  { testo:'COLPIRE IL CONVOGLIO',  contesto:'Marina Kriegsmarine, 1942' },
  { testo:'RINFORZI IN ARRIVO',    contesto:'Afrika Korps, 1942' },
  { testo:'CAPITOLAZIONE FIRMATA', contesto:'OKW, 8 maggio 1945' },
];

// ── GENERA INDIZI DALLA CHIAVE CORRENTE ──────────────────────
// Ordine: prima Rotor III, poi II, poi I (dal meno significativo al più)
function getIndizi() {
  return [
    `> <strong>ROTOR III</strong> — imposta il terzo tamburo su <strong>${ABC[chiave[2]]}</strong>`,
    `> <strong>ROTOR II</strong> — imposta il secondo tamburo su <strong>${ABC[chiave[1]]}</strong>`,
    `> <strong>ROTOR I</strong> — imposta il primo tamburo su <strong>${ABC[chiave[0]]}</strong>`,
  ];
}

// ── STATO ─────────────────────────────────────────────────────
let totalRc=0, rcCount=0, indiziAperti=0;
let rotori=[0,0,0], chiave=[0,0,0];
let cifrato='', chiaro='';
let inPausa=false, risolto=false;
let timerSec=60, timerInterval=null;
let missione=null;

// ── SCEGLI MISSIONE CASUALE ───────────────────────────────────
function scegliMissione() {
  missione = pool[Math.floor(Math.random() * pool.length)];
  chiave = [
    Math.floor(Math.random()*26),
    Math.floor(Math.random()*26),
    Math.floor(Math.random()*26),
  ];
}

// ── RENDER ────────────────────────────────────────────────────
function renderGioco() {
  scegliMissione();
  rotori=[0,0,0]; inPausa=false; risolto=false;
  indiziAperti=0; rcCount=0;

  chiaro  = missione.testo.toUpperCase().replace(/[^A-Z]/g,'');
  cifrato = enigma(chiaro, chiave);

  document.getElementById('hud-rc').textContent=totalRc;

  document.getElementById('area-gioco').innerHTML=`
    <div class="card" id="card-p">
      <div class="card-tag">ENIGMA_MODULE · ${missione.contesto.toUpperCase()}</div>

      <div class="pausa-overlay" id="pausa-overlay">
        <span class="pausa-msg">// TIMER IN PAUSA //</span>
      </div>

      <p class="sec-label">> Trasmissione intercettata // ${missione.contesto}</p>
      <h3>Configura i Rotori — Decifra il Messaggio</h3>
      <p class="card-desc">
        Il messaggio è stato cifrato con una configurazione <em>sconosciuta</em> dei 3 rotori.
        Ruota i tamburi finché il testo decifrato diventa leggibile.
        Ogni 60 secondi i rotori avanzano automaticamente —
        usa la <em>pausa</em> se hai bisogno di tempo.
      </p>

      <div class="msg-box">
        <div class="box-head">
          <span class="box-head-label">> testo cifrato</span>
          <span class="box-head-meta">${cifrato.length} caratteri · Enigma I</span>
        </div>
        <div class="msg-body" id="msg-cifrato">${cifrato}</div>
      </div>

      <p class="sec-label" style="margin-bottom:.7rem;">> configurazione rotori</p>
      <div class="rotori-grid">
        ${[0,1,2].map(buildRotore).join('')}
      </div>
      <div class="cfg-row">
        <span class="cfg-label">config:</span>
        <span class="cfg-val" id="cfg-val">A · A · A</span>
        <span class="cfg-hint">▲ ▼ per ruotare ogni tamburo</span>
      </div>

      <div class="decode-box" id="decode-box">
        <div class="dec-head">
          <span class="dec-head-label">> decifratura live</span>
          <span class="dec-pct" id="dec-pct">0% match</span>
        </div>
        <div class="dec-body" id="dec-body">
          <span style="color:var(--g-testo);opacity:.3;font-size:.72rem;">[ ruota i rotori per decifrare ]</span>
        </div>
      </div>

      <div class="div-card"></div>

      <div class="ctrl-row">
        <button class="btn pausa" id="btn-pausa" onclick="togglePausa()">⏸ Pausa Timer</button>
        <button class="btn ind"   id="btn-ind"   onclick="sbloccaIndizio()">◈ Indizio (3)</button>
        <button class="btn reset" onclick="resetRotori()">↺ Reset</button>
      </div>

      <div class="indizi-list" id="indizi-list"></div>
      <div class="feedback" id="feedback"></div>

      <button class="btn-rigioca" id="btn-rg" onclick="rigioca()">↺ Nuovo Messaggio</button>
    </div>
  `;

  for(let i=0;i<3;i++) aggiornaNastro(i);
  aggiornaConfigVal();
  aggiornaDecifra();
  avviaTimer();
}

function buildRotore(idx) {
  const nomi=['ROTOR I','ROTOR II','ROTOR III'];
  const subs=['ogni tick','ogni 26','ogni 26²'];
  return `
    <div class="rotore" id="rot-${idx}">
      <div class="rot-head">
        <span class="rot-nome">${nomi[idx]}</span>
        <span class="rot-sub">${subs[idx]}</span>
      </div>
      <div class="rot-drum" id="drum-${idx}">
        <div class="drum-line"></div>
        <div id="nastro-${idx}"></div>
      </div>
      <div class="rot-btns">
        <button class="btn-rot" onclick="ruota(${idx},-1)">▲</button>
        <button class="btn-rot" onclick="ruota(${idx},+1)">▼</button>
      </div>
    </div>`;
}

function aggiornaNastro(idx) {
  const pos=rotori[idx], el=document.getElementById('nastro-'+idx);
  if(!el) return;
  let html='';
  for(let d=-2;d<=2;d++){
    const li=(pos+d+26)%26;
    const cls=d===0?'d-cell active':Math.abs(d)===1?'d-cell near':'d-cell';
    html+=`<div class="d-row"><div class="${cls}">${ABC[li]}</div></div>`;
  }
  el.innerHTML=html;
}

function aggiornaConfigVal() {
  const el=document.getElementById('cfg-val');
  if(el) el.textContent=`${ABC[rotori[0]]} · ${ABC[rotori[1]]} · ${ABC[rotori[2]]}`;
}

// ── ROTORI ────────────────────────────────────────────────────
function ruota(idx,dir) {
  if(risolto) return;
  rotori[idx]=(rotori[idx]+dir+26)%26;
  const drum=document.getElementById('drum-'+idx);
  if(drum){drum.style.animation='none';void drum.offsetWidth;drum.style.animation='drum-tick .18s ease';}
  aggiornaNastro(idx); aggiornaConfigVal(); aggiornaDecifra();
}

function resetRotori() {
  rotori=[0,0,0];
  for(let i=0;i<3;i++) aggiornaNastro(i);
  aggiornaConfigVal(); aggiornaDecifra();
}

// ── DECIFRATURA LIVE ──────────────────────────────────────────
function aggiornaDecifra() {
  const tentativo = enigma(cifrato, rotori);
  // Confronto ESATTO: corretto solo se tutte le lettere coincidono
  const corretto = (tentativo === chiaro);

  let match = 0;
  for(let i=0; i<tentativo.length; i++) if(tentativo[i]===chiaro[i]) match++;
  const pct = Math.round(match / chiaro.length * 100);

  let html = '';
  for(let i=0; i<tentativo.length; i++){
    const cls = tentativo[i]===chiaro[i] ? 'ok' : pct>55 ? 'nr' : 'bd';
    html += `<span class="dc ${cls}">${tentativo[i]}</span>`;
  }

  const db   = document.getElementById('dec-body');
  const dp   = document.getElementById('dec-pct');
  const dbox = document.getElementById('decode-box');
  if(db)   db.innerHTML = html;
  if(dp){  dp.textContent = pct+'% match'; dp.className='dec-pct'+(corretto?' ok':''); }
  if(dbox) dbox.className='decode-box'+(corretto?' completo':'');

  // Vittoria solo se 100% esatto
  if(corretto) trovato();
}

// ── TROVATO ───────────────────────────────────────────────────
function trovato() {
  if(risolto) return;
  risolto=true;
  clearInterval(timerInterval);

  const cfg=`${ABC[chiave[0]]}·${ABC[chiave[1]]}·${ABC[chiave[2]]}`;
  const fb=document.getElementById('feedback');
  if(fb){
    fb.className='feedback show ok';
    fb.innerHTML=
      `>> DECIFRATURA RIUSCITA\n`+
      `>> Configurazione corretta: [ ${cfg} ]\n`+
      `>> Messaggio: "${chiaro}"\n\n`+
      `// I rotori usano le permutazioni storiche dell'Enigma I.\n`+
      `// La soluzione [ ${cfg} ] è l'UNICA configurazione che decifra questo messaggio.`;
  }

  const bp=document.getElementById('btn-pausa');
  const bi=document.getElementById('btn-ind');
  if(bp) bp.disabled=true;
  if(bi) bi.disabled=true;
  document.getElementById('btn-rg').classList.add('show');
}

// ── TIMER ─────────────────────────────────────────────────────
function avviaTimer() {
  clearInterval(timerInterval); timerSec=60; aggiornaTimerUI();
  timerInterval=setInterval(()=>{
    if(inPausa||risolto) return;
    timerSec--; aggiornaTimerUI();
    if(timerSec<=0) riconfigura();
  },1000);
}

function aggiornaTimerUI() {
  const tv=document.getElementById('tnum');
  const tb=document.getElementById('tbar');
  if(!tv||!tb) return;
  tv.textContent=timerSec;
  const u=timerSec<=10;
  tv.className='timer-num'+(u?' urgent':'');
  tb.style.width=(timerSec/60*100)+'%';
  tb.className='timer-fill'+(u?' urgent':'');
}

function riconfigura() {
  if(risolto) return;
  rcCount++; totalRc++;
  chiave=avanzaRotori(chiave);
  cifrato=enigma(chiaro,chiave);
  const el=document.getElementById('msg-cifrato');
  if(el){ el.classList.add('glitch'); setTimeout(()=>{ el.classList.remove('glitch'); el.textContent=cifrato; },180); }
  document.getElementById('hud-rc').textContent=totalRc;
  timerSec=60; aggiornaTimerUI(); aggiornaDecifra();

  // Aggiorna gli indizi già sbloccati con la nuova chiave
  const indizi = getIndizi();
  const items = document.querySelectorAll('#indizi-list .ind-item');
  items.forEach((item, i) => { if(indizi[i]) item.innerHTML = indizi[i]; });
}

function togglePausa() {
  inPausa=!inPausa;
  const btn=document.getElementById('btn-pausa');
  const badge=document.getElementById('pausa-badge');
  const tbar=document.getElementById('tbar');
  if(btn){ btn.className='btn pausa'+(inPausa?' on':''); btn.textContent=inPausa?'▶ Riprendi':'⏸ Pausa Timer'; }
  if(badge) badge.style.display=inPausa?'inline':'none';
  if(tbar) tbar.style.transition=inPausa?'none':'width .9s linear, background .5s';
}

// ── INDIZI ────────────────────────────────────────────────────
function sbloccaIndizio() {
  const indizi = getIndizi();
  if(indiziAperti >= indizi.length) return;
  const list = document.getElementById('indizi-list'); if(!list) return;
  const el = document.createElement('div'); el.className='ind-item';
  el.innerHTML = indizi[indiziAperti]; list.appendChild(el);
  indiziAperti++;
  const btn = document.getElementById('btn-ind');
  const rim = indizi.length - indiziAperti;
  if(btn){ btn.textContent = rim > 0 ? `◈ Indizio (${rim})` : '◈ Nessun indizio'; if(rim===0) btn.disabled=true; }
}

// ── RIGIOCA ───────────────────────────────────────────────────
function rigioca() {
  clearInterval(timerInterval);
  renderGioco();
  window.scrollTo({top:0,behavior:'smooth'});
}

// ── AVVIO ─────────────────────────────────────────────────────
renderGioco();
</script>
</body>
</html>