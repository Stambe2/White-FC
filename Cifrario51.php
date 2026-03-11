<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Antica — Effetto Valanga</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=Josefin+Sans:wght@100;300;400;600&family=DM+Mono:ital,wght@0,300;0,400;1,300&display=swap" rel="stylesheet">
<style>
  :root {
    --viola:         #1a0a2e;
    --viola-medio:   #251540;
    --viola-card:    #1e1233;
    --viola-chiaro:  #2e1d52;
    --viola-bordo:   rgba(180, 140, 255, 0.18);
    --viola-dim:     rgba(180, 140, 255, 0.07);
    --lilla:         #b48cff;
    --lilla-chiaro:  #d4b8ff;
    --oro:           #d4a840;
    --oro-chiaro:    #f0cc70;
    --oro-dim:       rgba(212, 168, 64, 0.12);
    --oro-bordo:     rgba(212, 168, 64, 0.25);
    --bianco-perla:  #ece8f5;
    --grigio-viola:  #8878aa;
    --verde-ok:      #50e0a0;
    --rosso-no:      #ff5566;
    --ciano:         #40d8e8;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background-color: var(--viola);
    background-image:
      radial-gradient(ellipse at 25% 0%,   rgba(100,60,200,0.15) 0%, transparent 55%),
      radial-gradient(ellipse at 80% 100%, rgba(212,168,64,0.07) 0%, transparent 50%),
      radial-gradient(ellipse at 60% 45%,  rgba(64,216,232,0.04) 0%, transparent 45%);
    color: var(--bianco-perla);
    font-family: 'Josefin Sans', sans-serif;
    min-height: 100vh;
    display: flex; flex-direction: column; align-items: center;
    padding: 2rem 1rem 5rem;
    position: relative; overflow-x: hidden;
  }

  body::before {
    content: ''; position: fixed; inset: 0;
    background-image:
      linear-gradient(rgba(180,140,255,0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(180,140,255,0.04) 1px, transparent 1px),
      linear-gradient(rgba(180,140,255,0.015) 1px, transparent 1px),
      linear-gradient(90deg, rgba(180,140,255,0.015) 1px, transparent 1px);
    background-size: 80px 80px, 80px 80px, 16px 16px, 16px 16px;
    pointer-events: none; z-index: 0;
  }
  body::after {
    content: ''; position: fixed;
    top: -200px; right: -200px; width: 600px; height: 600px;
    border-radius: 50%;
    border: 1px solid rgba(180,140,255,0.06);
    box-shadow: inset 0 0 0 80px rgba(180,140,255,0.02), inset 0 0 0 160px rgba(180,140,255,0.015), inset 0 0 0 280px rgba(180,140,255,0.01);
    pointer-events: none; z-index: 0;
  }
  body > * { position: relative; z-index: 1; }

  /* ── Navbar ── */
  nav {
    position: fixed; top:0; left:0; right:0; z-index:100;
    display: flex; justify-content: space-between; align-items: center;
    padding: 0.85rem 2.5rem;
    background: rgba(18,8,35,0.92);
    border-bottom: 1px solid var(--viola-bordo);
    backdrop-filter: blur(16px);
    animation: fadeDown .6s ease both;
  }
  .nav-logo { font-family:'Cormorant Garamond',serif; font-size:1.2rem; font-weight:600; letter-spacing:.25em; text-transform:uppercase; color:var(--oro-chiaro); }
  .nav-links { display:flex; gap:.3rem; }
  .nav-links a { text-decoration:none; color:var(--grigio-viola); font-size:.65rem; font-weight:300; letter-spacing:.2em; text-transform:uppercase; padding:.4rem .85rem; border:1px solid transparent; transition:all .25s; }
  .nav-links a:hover  { color:var(--lilla-chiaro); border-color:var(--viola-bordo); background:var(--viola-dim); }
  .nav-links a.active { color:var(--lilla-chiaro); border-color:rgba(180,140,255,.35); background:var(--viola-dim); }

  /* ── Breadcrumb ── */
  .tappa-badge {
    margin-top:6.8rem; margin-bottom:1.2rem;
    display:flex; align-items:center; gap:.6rem;
    font-size:.6rem; letter-spacing:.28em; text-transform:uppercase;
    color:var(--grigio-viola); font-weight:300;
    animation: fadeDown .6s ease .15s both;
  }
  .tappa-badge span.current { color:var(--oro-chiaro); font-weight:600; }
  .tappa-linea { width:20px; height:1px; background:var(--viola-bordo); }

  /* ── Header ── */
  header { text-align:center; margin-bottom:2.8rem; animation:fadeDown .8s ease .2s both; }
  .emblema { width:70px; height:70px; margin:0 auto 1.1rem; }
  .emblema svg { width:100%; height:100%; filter:drop-shadow(0 0 16px rgba(64,216,232,.4)); animation:rotate-slow 20s linear infinite; }
  h1 { font-family:'Cormorant Garamond',serif; font-size:clamp(1.7rem,4.5vw,3rem); font-weight:300; letter-spacing:.12em; text-transform:uppercase; color:var(--bianco-perla); line-height:1.1; margin-bottom:.3rem; }
  h1 em { font-style:italic; color:var(--ciano); font-weight:300; }
  .sottotitolo { font-size:.68rem; font-weight:300; letter-spacing:.22em; text-transform:uppercase; color:var(--grigio-viola); margin-top:.4rem; }
  .divisore { display:flex; align-items:center; gap:.6rem; justify-content:center; margin:1rem auto; width:280px; }
  .divisore::before { content:''; flex:1; height:1px; background:linear-gradient(90deg,transparent,var(--oro-bordo)); }
  .divisore::after  { content:''; flex:1; height:1px; background:linear-gradient(90deg,var(--oro-bordo),transparent); }
  .divisore-rombo { width:6px; height:6px; background:var(--ciano); transform:rotate(45deg); flex-shrink:0; opacity:.7; }

  /* ── Card ── */
  .card {
    background:var(--viola-card); border:1px solid var(--viola-bordo); border-radius:2px;
    padding:2.2rem 2.4rem; width:100%; max-width:820px;
    box-shadow:0 0 0 1px rgba(180,140,255,.04), 0 24px 70px rgba(0,0,0,.6);
    position:relative; margin-bottom:1.8rem; overflow:hidden;
    animation:fadeUp .8s ease .3s both;
  }
  .card::before { content:''; position:absolute; top:12px; left:12px; width:24px; height:24px; border-top:1px solid var(--oro-bordo); border-left:1px solid var(--oro-bordo); }
  .card-corner-br { position:absolute; bottom:12px; right:12px; width:24px; height:24px; border-bottom:1px solid var(--oro-bordo); border-right:1px solid var(--oro-bordo); }
  .card-linea-top { position:absolute; top:0; left:10%; right:10%; height:1px; background:linear-gradient(90deg,transparent,var(--ciano),transparent); opacity:.25; }
  .sezione-label { font-size:.58rem; font-weight:600; letter-spacing:.28em; text-transform:uppercase; color:var(--ciano); margin-bottom:.7rem; opacity:.8; display:flex; align-items:center; gap:.7rem; }
  .sezione-label::before { content:'∑'; font-size:.75rem; color:var(--ciano); opacity:.7; }
  .card h3 { font-family:'Cormorant Garamond',serif; font-size:1.45rem; font-weight:600; letter-spacing:.05em; color:var(--bianco-perla); margin-bottom:.9rem; line-height:1.25; }
  .card h3 em { font-style:italic; color:var(--ciano); }
  .card p { font-family:'Cormorant Garamond',serif; font-size:1rem; font-weight:300; line-height:1.85; color:#c0b8d8; margin-bottom:.8rem; }
  .card p em { color:var(--ciano); font-style:italic; }

  /* ═══════════════════════════════════════
     INPUT AREA
  ═══════════════════════════════════════ */
  .input-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem;
    margin-bottom: 1.2rem;
  }
  @media(max-width:580px) { .input-grid { grid-template-columns: 1fr; } }

  .input-slot { display:flex; flex-direction:column; gap:.45rem; }
  .input-slot label {
    font-family:'DM Mono',monospace; font-size:.55rem; letter-spacing:.2em;
    text-transform:uppercase; color:var(--ciano); opacity:.75;
  }
  .input-slot textarea {
    background:rgba(0,0,0,.4); border:1px solid rgba(64,216,232,.2);
    border-radius:2px; padding:.7rem .9rem; resize:none; height:70px;
    font-family:'DM Mono',monospace; font-size:.85rem; letter-spacing:.06em;
    color:var(--bianco-perla); outline:none; line-height:1.5;
    transition:border-color .2s, box-shadow .2s;
  }
  .input-slot textarea:focus { border-color:rgba(64,216,232,.45); box-shadow:0 0 0 3px rgba(64,216,232,.06); }
  .input-slot .hint { font-family:'DM Mono',monospace; font-size:.5rem; letter-spacing:.1em; color:var(--grigio-viola); opacity:.4; }

  /* ── Bottone hash ── */
  .btn-row { display:flex; gap:.8rem; align-items:center; flex-wrap:wrap; margin-bottom:1.4rem; }
  .btn-hash {
    display:inline-flex; align-items:center; gap:.5rem;
    padding:.65rem 1.5rem;
    font-family:'DM Mono',monospace; font-size:.68rem; font-weight:400;
    letter-spacing:.14em; text-transform:uppercase;
    color:var(--viola); background:linear-gradient(135deg, var(--ciano), #28b8cc);
    border:none; border-radius:2px; cursor:pointer;
    box-shadow:0 4px 20px rgba(64,216,232,.25); transition:all .2s;
  }
  .btn-hash:hover { transform:translateY(-2px); box-shadow:0 8px 30px rgba(64,216,232,.4); }
  .btn-reset {
    display:inline-flex; align-items:center; gap:.4rem;
    padding:.55rem 1.1rem;
    font-family:'DM Mono',monospace; font-size:.62rem;
    letter-spacing:.14em; text-transform:uppercase;
    color:var(--grigio-viola); background:rgba(0,0,0,.3);
    border:1px solid var(--viola-bordo); border-radius:2px;
    cursor:pointer; transition:all .2s;
  }
  .btn-reset:hover { color:var(--lilla-chiaro); border-color:rgba(180,140,255,.4); background:var(--viola-dim); }

  /* ═══════════════════════════════════════
     RISULTATI HASH
  ═══════════════════════════════════════ */
  .risultati-area { display:flex; flex-direction:column; gap:1rem; }

  .hash-result-box {
    background:rgba(0,0,0,.4); border:1px solid rgba(64,216,232,.15);
    border-radius:2px; overflow:hidden;
    opacity:0; transform:translateY(8px);
    transition:opacity .35s ease, transform .35s ease;
  }
  .hash-result-box.visible { opacity:1; transform:translateY(0); }

  .hrb-head {
    background:rgba(64,216,232,.06); border-bottom:1px solid rgba(64,216,232,.12);
    padding:.42rem .9rem; display:flex; justify-content:space-between; align-items:center;
  }
  .hrb-label { font-family:'DM Mono',monospace; font-size:.52rem; letter-spacing:.18em; text-transform:uppercase; color:var(--ciano); opacity:.7; }
  .hrb-algo  { font-family:'DM Mono',monospace; font-size:.48rem; letter-spacing:.12em; text-transform:uppercase; color:var(--grigio-viola); opacity:.45; }

  .hrb-input {
    padding:.55rem .9rem;
    font-family:'DM Mono',monospace; font-size:.78rem; letter-spacing:.06em;
    color:var(--bianco-perla); border-bottom:1px solid rgba(64,216,232,.08);
    word-break:break-all;
  }
  .hrb-input span { color:var(--grigio-viola); opacity:.5; font-size:.55rem; margin-right:.4rem; text-transform:uppercase; letter-spacing:.12em; }

  .hrb-hash {
    padding:.7rem .9rem 1rem;
    font-family:'DM Mono',monospace; font-size:.8rem; letter-spacing:.06em;
    line-height:1.7;
  }
  .hrb-hash > span { color:var(--grigio-viola); opacity:.5; font-size:.55rem; margin-right:.4rem; text-transform:uppercase; letter-spacing:.12em; display:block; margin-bottom:.35rem; }

  .hash-line {
    display:block; white-space:nowrap; overflow-x:auto;
    padding-bottom:.25rem;
    scrollbar-width:thin; scrollbar-color:rgba(64,216,232,.2) transparent;
  }
  .hash-line::-webkit-scrollbar { height:3px; }
  .hash-line::-webkit-scrollbar-track { background:transparent; }
  .hash-line::-webkit-scrollbar-thumb { background:rgba(64,216,232,.25); border-radius:2px; }

  /* Caratteri dell'hash: match = ciano, diff = rosso */
  .hc { transition:color .15s; display:inline; }
  .hc.match { color:var(--ciano); text-shadow:0 0 8px rgba(64,216,232,.3); }
  .hc.diff  { color:var(--rosso-no); text-shadow:0 0 8px rgba(255,85,102,.35); }
  .hc.solo  { color:var(--lilla-chiaro); }

  /* ── Separatore con stats ── */
  .diff-bar {
    background:rgba(0,0,0,.45); border:1px solid rgba(180,140,255,.15);
    border-radius:2px; padding:.75rem 1rem;
    display:none; animation:fadeUp .3s ease;
  }
  .diff-bar.show { display:flex; align-items:center; gap:1rem; flex-wrap:wrap; }

  .diff-stat {
    display:flex; flex-direction:column; align-items:center; gap:.1rem;
  }
  .diff-stat-val {
    font-family:'DM Mono',monospace; font-size:1.2rem; font-weight:400;
    line-height:1; transition:color .3s;
  }
  .diff-stat-lbl { font-family:'DM Mono',monospace; font-size:.46rem; letter-spacing:.14em; text-transform:uppercase; color:var(--grigio-viola); opacity:.5; }

  .diff-bar-fill-wrap {
    flex:1; min-width:120px;
  }
  .diff-bar-label { font-family:'DM Mono',monospace; font-size:.5rem; letter-spacing:.12em; text-transform:uppercase; color:var(--grigio-viola); opacity:.45; margin-bottom:.3rem; }
  .diff-bar-bg { height:6px; background:rgba(64,216,232,.08); border-radius:3px; overflow:hidden; }
  .diff-bar-fill {
    height:100%; border-radius:3px;
    background:linear-gradient(90deg, var(--ciano), var(--rosso-no));
    transition:width .6s cubic-bezier(0.4,0,0.2,1);
  }
  .diff-msg {
    font-family:'Cormorant Garamond',serif; font-size:.95rem; font-weight:300;
    color:var(--lilla-chiaro); flex:2; min-width:160px; line-height:1.5;
  }
  .diff-msg em { color:var(--ciano); font-style:italic; }

  /* ── Spiegazione ── */
  .spieg-sep { width:100%; height:1px; background:linear-gradient(90deg,transparent,var(--viola-bordo),transparent); margin:1.6rem 0; }
  .spieg-row { display:grid; grid-template-columns:repeat(auto-fit,minmax(175px,1fr)); gap:1px; background:var(--viola-bordo); border:1px solid var(--viola-bordo); border-radius:2px; overflow:hidden; margin-top:1rem; }
  .spieg-cell { background:var(--viola-card); padding:1.1rem 1.2rem; transition:background .2s; }
  .spieg-cell:hover { background:rgba(64,216,232,.04); }
  .spieg-num { font-family:'Cormorant Garamond',serif; font-size:1.7rem; font-weight:300; color:var(--ciano); opacity:.3; line-height:1; margin-bottom:.3rem; }
  .spieg-titolo { font-size:.7rem; font-weight:600; letter-spacing:.12em; text-transform:uppercase; color:var(--ciano); margin-bottom:.35rem; opacity:.9; }
  .spieg-testo { font-family:'Cormorant Garamond',serif; font-size:.9rem; color:#a898c8; line-height:1.55; }

  /* ── Nav tappo ── */
  .nav-tappo { display:flex; gap:1rem; flex-wrap:wrap; justify-content:center; animation:fadeUp .8s ease .5s both; margin-bottom:.5rem; }
  .btn-tappa { display:inline-flex; align-items:center; gap:.5rem; padding:.8rem 1.8rem; font-size:.65rem; font-weight:600; letter-spacing:.22em; text-decoration:none; text-transform:uppercase; border-radius:2px; transition:all .25s; }
  .btn-tappa.indietro { color:var(--grigio-viola); border:1px solid var(--viola-bordo); background:transparent; }
  .btn-tappa.indietro:hover { color:var(--lilla-chiaro); border-color:rgba(180,140,255,.4); background:var(--viola-dim); transform:translateX(-2px); }
  .btn-tappa.avanti { color:var(--viola); background:linear-gradient(135deg,var(--oro-chiaro),var(--oro)); border:1px solid transparent; box-shadow:0 4px 20px rgba(212,168,64,.25); }
  .btn-tappa.avanti:hover { transform:translateY(-2px); box-shadow:0 8px 30px rgba(212,168,64,.4); }

  /* ── Animazioni ── */
  @keyframes fadeDown { from{opacity:0;transform:translateY(-16px);}to{opacity:1;transform:translateY(0);} }
  @keyframes fadeUp   { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);} }
  @keyframes rotate-slow { from{transform:rotate(0deg);}to{transform:rotate(360deg);} }
  @keyframes pulse-char {
    0%,100%{opacity:1;} 50%{opacity:.4;}
  }
  .computing .hc { animation: pulse-char .5s ease infinite; }
</style>
</head>
<body>

<nav>
  <div class="nav-logo">Asimmetrica e hash</div>
  <div class="nav-links">
    <a href="Pagina iniziale.php">Home</a>
    <a href="storia.php" class="active">Storia</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<div class="tappa-badge">
  <span>I</span><div class="tappa-linea"></div>
  <span>II</span><div class="tappa-linea"></div>
  <span>III</span><div class="tappa-linea"></div>
  <span>IV</span><div class="tappa-linea"></div>
  <span class="current">V · HASH</span><div class="tappa-linea"></div>
  <span>VI</span>
</div>

<header>
  <div class="emblema">
    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
      <circle cx="40" cy="40" r="34" stroke="rgba(64,216,232,0.3)" stroke-width="1" fill="none"/>
      <circle cx="40" cy="40" r="24" stroke="rgba(64,216,232,0.2)" stroke-width=".5" fill="none"/>
      <circle cx="40" cy="40" r="8"  stroke="rgba(64,216,232,0.5)" stroke-width="1" fill="none"/>
      <circle cx="40" cy="40" r="2"  fill="rgba(64,216,232,0.7)"/>
      <line x1="40" y1="6"  x2="40" y2="32" stroke="rgba(64,216,232,0.2)" stroke-width=".5"/>
      <line x1="40" y1="48" x2="40" y2="74" stroke="rgba(64,216,232,0.2)" stroke-width=".5"/>
      <line x1="6"  y1="40" x2="32" y2="40" stroke="rgba(64,216,232,0.2)" stroke-width=".5"/>
      <line x1="48" y1="40" x2="74" y2="40" stroke="rgba(64,216,232,0.2)" stroke-width=".5"/>
      <line x1="16" y1="16" x2="34" y2="34" stroke="rgba(212,168,64,0.15)" stroke-width=".5"/>
      <line x1="46" y1="46" x2="64" y2="64" stroke="rgba(212,168,64,0.15)" stroke-width=".5"/>
      <line x1="64" y1="16" x2="46" y2="34" stroke="rgba(212,168,64,0.15)" stroke-width=".5"/>
      <line x1="34" y1="46" x2="16" y2="64" stroke="rgba(212,168,64,0.15)" stroke-width=".5"/>
    </svg>
  </div>
  <h1>Effetto <em>Valanga</em></h1>
  <div class="divisore"><div class="divisore-rombo"></div></div>
  <p class="sottotitolo">SHA-256 · Integrità dei Dati · Funzione Hash</p>
</header>

<!-- CARD GIOCO -->
<div class="card">
  <div class="card-linea-top"></div>
  <div class="card-corner-br"></div>
  <p class="sezione-label">Laboratorio interattivo</p>
  <h3>Osserva l'<em>Effetto Valanga</em> in azione</h3>
  <p>
    Inserisci due testi nei campi sottostanti — anche quasi identici. Premi <em>Calcola Hash</em>
    e osserva come anche una singola lettera diversa produce digest SHA-256 completamente
    differenti. I caratteri in <span style="color:var(--rosso-no);font-style:normal">rosso</span>
    differiscono tra i due hash; quelli in <span style="color:var(--ciano);font-style:normal">ciano</span> coincidono.
  </p>

  <!-- Input -->
  <div class="input-grid">
    <div class="input-slot">
      <label>◆ Testo A</label>
      <textarea id="inp-a" placeholder="es: CIAO" spellcheck="false">CIAO</textarea>
      <span class="hint">// qualsiasi testo — lettere, numeri, spazi</span>
    </div>
    <div class="input-slot">
      <label>◆ Testo B</label>
      <textarea id="inp-b" placeholder="es: ciao" spellcheck="false">ciao</textarea>
      <span class="hint">// prova una piccola variazione del Testo A</span>
    </div>
  </div>

  <!-- Bottoni -->
  <div class="btn-row">
    <button class="btn-hash" onclick="calcolaHash()">∑ Calcola Hash</button>
    <button class="btn-reset" onclick="resetGioco()">↺ Reset</button>
  </div>

  <!-- Risultati -->
  <div class="risultati-area" id="risultati-area">

    <!-- Hash A -->
    <div class="hash-result-box" id="box-a">
      <div class="hrb-head">
        <span class="hrb-label">Hash A</span>
        <span class="hrb-algo">SHA-256 · 256 bit · 64 hex chars</span>
      </div>
      <div class="hrb-input" id="hrb-input-a">
        <span>input</span><span id="show-input-a"></span>
      </div>
      <div class="hrb-hash" id="hrb-hash-a">
        <span>SHA-256</span>
        <div id="hash-chars-a"></div>
      </div>
    </div>

    <!-- Barra diff -->
    <div class="diff-bar" id="diff-bar">
      <div class="diff-stat">
        <div class="diff-stat-val" id="diff-pct" style="color:var(--rosso-no)">—</div>
        <div class="diff-stat-lbl">% diversi</div>
      </div>
      <div class="diff-stat">
        <div class="diff-stat-val" id="diff-chars" style="color:var(--lilla-chiaro)">—</div>
        <div class="diff-stat-lbl">char diff</div>
      </div>
      <div class="diff-bar-fill-wrap">
        <div class="diff-bar-label">// divergenza tra i due hash</div>
        <div class="diff-bar-bg"><div class="diff-bar-fill" id="diff-fill" style="width:0%"></div></div>
      </div>
      <div class="diff-msg" id="diff-msg"></div>
    </div>

    <!-- Hash B -->
    <div class="hash-result-box" id="box-b">
      <div class="hrb-head">
        <span class="hrb-label">Hash B</span>
        <span class="hrb-algo">SHA-256 · 256 bit · 64 hex chars</span>
      </div>
      <div class="hrb-input" id="hrb-input-b">
        <span>input</span><span id="show-input-b"></span>
      </div>
      <div class="hrb-hash" id="hrb-hash-b">
        <span>SHA-256</span>
        <div id="hash-chars-b"></div>
      </div>
    </div>

  </div>

  <!-- Spiegazione -->
  <div class="spieg-sep"></div>
  <p class="sezione-label">Come funziona</p>
  <div class="spieg-row">
    <div class="spieg-cell">
      <div class="spieg-num">I</div>
      <div class="spieg-titolo">Lunghezza fissa</div>
      <div class="spieg-testo">SHA-256 produce sempre 256 bit (64 caratteri esadecimali), qualunque sia la dimensione dell'input — una lettera o un intero libro.</div>
    </div>
    <div class="spieg-cell">
      <div class="spieg-num">II</div>
      <div class="spieg-titolo">Effetto valanga</div>
      <div class="spieg-testo">Modificare anche un solo bit nell'input cambia circa il 50% dei bit nell'output — completamente imprevedibile e non reversibile.</div>
    </div>
    <div class="spieg-cell">
      <div class="spieg-num">III</div>
      <div class="spieg-titolo">A senso unico</div>
      <div class="spieg-testo">Dato un hash, è computazionalmente impossibile risalire all'input originale. SHA-256 non è cifratura: non c'è chiave per "decifrare".</div>
    </div>
    <div class="spieg-cell">
      <div class="spieg-num">IV</div>
      <div class="spieg-titolo">Integrità</div>
      <div class="spieg-testo">Se un file viene modificato — anche di un bit — il suo hash cambia completamente. È così che si verifica l'integrità di download, firme e certificati.</div>
    </div>
  </div>
</div>

<!-- NAVIGAZIONE -->
<div class="nav-tappo">
  <a href="Tappa5.php" class="btn-tappa indietro">← Torna alla Teoria</a>
  <a href="Tappa6.php" class="btn-tappa avanti">Tappa Successiva →</a>
</div>

<script>
// ═══════════════════════════════════════
//  SHA-256 — implementazione pura JS
//  (funziona su file://, HTTP e HTTPS)
// ═══════════════════════════════════════
function sha256hex(msg) {
  // Costanti K
  const K = [
    0x428a2f98,0x71374491,0xb5c0fbcf,0xe9b5dba5,0x3956c25b,0x59f111f1,0x923f82a4,0xab1c5ed5,
    0xd807aa98,0x12835b01,0x243185be,0x550c7dc3,0x72be5d74,0x80deb1fe,0x9bdc06a7,0xc19bf174,
    0xe49b69c1,0xefbe4786,0x0fc19dc6,0x240ca1cc,0x2de92c6f,0x4a7484aa,0x5cb0a9dc,0x76f988da,
    0x983e5152,0xa831c66d,0xb00327c8,0xbf597fc7,0xc6e00bf3,0xd5a79147,0x06ca6351,0x14292967,
    0x27b70a85,0x2e1b2138,0x4d2c6dfc,0x53380d13,0x650a7354,0x766a0abb,0x81c2c92e,0x92722c85,
    0xa2bfe8a1,0xa81a664b,0xc24b8b70,0xc76c51a3,0xd192e819,0xd6990624,0xf40e3585,0x106aa070,
    0x19a4c116,0x1e376c08,0x2748774c,0x34b0bcb5,0x391c0cb3,0x4ed8aa4a,0x5b9cca4f,0x682e6ff3,
    0x748f82ee,0x78a5636f,0x84c87814,0x8cc70208,0x90befffa,0xa4506ceb,0xbef9a3f7,0xc67178f2
  ];
  // Valori iniziali H
  let H = [0x6a09e667,0xbb67ae85,0x3c6ef372,0xa54ff53a,0x510e527f,0x9b05688c,0x1f83d9ab,0x5be0cd19];

  // Pre-processing: converti stringa in bytes UTF-8
  const bytes = [];
  for (let i = 0; i < msg.length; i++) {
    const code = msg.charCodeAt(i);
    if (code < 0x80)       { bytes.push(code); }
    else if (code < 0x800) { bytes.push(0xc0|(code>>6), 0x80|(code&0x3f)); }
    else                   { bytes.push(0xe0|(code>>12), 0x80|((code>>6)&0x3f), 0x80|(code&0x3f)); }
  }
  const bitLen = bytes.length * 8;
  bytes.push(0x80);
  while (bytes.length % 64 !== 56) bytes.push(0);
  // Lunghezza a 64 bit big-endian
  for (let i = 7; i >= 0; i--) bytes.push((bitLen / Math.pow(2, i*8)) & 0xff);

  // Helpers
  const rotr = (x, n) => (x >>> n) | (x << (32-n));
  const add  = (...args) => args.reduce((a,b) => (a + b) >>> 0);

  // Processa ogni blocco da 512 bit
  for (let off = 0; off < bytes.length; off += 64) {
    const W = new Array(64);
    for (let i = 0; i < 16; i++)
      W[i] = (bytes[off+i*4]<<24)|(bytes[off+i*4+1]<<16)|(bytes[off+i*4+2]<<8)|bytes[off+i*4+3];
    for (let i = 16; i < 64; i++) {
      const s0 = rotr(W[i-15],7) ^ rotr(W[i-15],18) ^ (W[i-15]>>>3);
      const s1 = rotr(W[i-2],17) ^ rotr(W[i-2],19)  ^ (W[i-2]>>>10);
      W[i] = add(W[i-16], s0, W[i-7], s1);
    }
    let [a,b,c,d,e,f,g,h] = H;
    for (let i = 0; i < 64; i++) {
      const S1  = rotr(e,6)^rotr(e,11)^rotr(e,25);
      const ch  = (e&f)^(~e&g);
      const t1  = add(h, S1, ch, K[i], W[i]);
      const S0  = rotr(a,2)^rotr(a,13)^rotr(a,22);
      const maj = (a&b)^(a&c)^(b&c);
      const t2  = add(S0, maj);
      h=g; g=f; f=e; e=add(d,t1); d=c; c=b; b=a; a=add(t1,t2);
    }
    H = H.map((v,i)=>add(v,[a,b,c,d,e,f,g,h][i]));
  }
  return H.map(v => v.toString(16).padStart(8,'0')).join('');
}

// ═══════════════════════════════════════
//  Render hash con caratteri colorati
// ═══════════════════════════════════════
function renderHashChars(containerId, hashStr, otherHashStr) {
  const el = document.getElementById(containerId);
  let inner = '';
  for (let i = 0; i < hashStr.length; i++) {
    const c = hashStr[i];
    const cls = otherHashStr ? ((c === otherHashStr[i]) ? 'match' : 'diff') : 'solo';
    inner += `<span class="hc ${cls}">${c}</span>`;
    if ((i + 1) % 8 === 0 && i < hashStr.length - 1) inner += '&nbsp;';
  }
  el.innerHTML = `<span class="hash-line">${inner}</span>`;
}

// ═══════════════════════════════════════
//  Calcola e mostra
// ═══════════════════════════════════════
function calcolaHash() {
  const txtA = document.getElementById('inp-a').value;
  const txtB = document.getElementById('inp-b').value;

  if (!txtA && !txtB) {
    document.getElementById('inp-a').style.borderColor = 'rgba(255,85,102,.5)';
    setTimeout(() => document.getElementById('inp-a').style.borderColor = '', 800);
    return;
  }

  const boxA = document.getElementById('box-a');
  const boxB = document.getElementById('box-b');

  const hashA = sha256hex(txtA);
  const hashB = sha256hex(txtB);

  // Popola input display
  document.getElementById('show-input-a').textContent = txtA || '(vuoto)';
  document.getElementById('show-input-b').textContent = txtB || '(vuoto)';

  // Conta caratteri diversi
  let diffCount = 0;
  for (let i = 0; i < 64; i++) {
    if (hashA[i] !== hashB[i]) diffCount++;
  }
  const diffPct = Math.round(diffCount / 64 * 100);

  // Render hash con colori comparativi
  renderHashChars('hash-chars-a', hashA, hashB);
  renderHashChars('hash-chars-b', hashB, hashA);

  // Stagger reveal
  setTimeout(() => { boxA.classList.add('visible'); }, 50);
  setTimeout(() => { boxB.classList.add('visible'); }, 200);

  // Barra diff
  const diffBar = document.getElementById('diff-bar');
  diffBar.classList.add('show');

  document.getElementById('diff-pct').textContent   = diffPct + '%';
  document.getElementById('diff-chars').textContent = diffCount + '/64';
  document.getElementById('diff-fill').style.width  = diffPct + '%';

  // Messaggio contestuale
  const msgEl = document.getElementById('diff-msg');
  if (txtA === txtB) {
    document.getElementById('diff-pct').style.color   = 'var(--verde-ok)';
    document.getElementById('diff-chars').style.color = 'var(--verde-ok)';
    msgEl.innerHTML = '<em>Input identici</em> → hash identici. L\'hash è deterministico: stesso input, sempre stesso output.';
  } else if (diffPct < 20) {
    document.getElementById('diff-pct').style.color   = 'var(--oro-chiaro)';
    document.getElementById('diff-chars').style.color = 'var(--oro-chiaro)';
    msgEl.innerHTML = `<em>${diffCount} caratteri diversi</em> su 64 — divergenza inaspettatamente bassa. Riprova con input più diversi.`;
  } else if (diffPct >= 45 && diffPct <= 55) {
    document.getElementById('diff-pct').style.color   = 'var(--rosso-no)';
    document.getElementById('diff-chars').style.color = 'var(--rosso-no)';
    msgEl.innerHTML = `<em>Effetto valanga perfetto</em> — circa il 50% dei bit cambia, esattamente come previsto dalla teoria crittografica.`;
  } else {
    document.getElementById('diff-pct').style.color   = 'var(--rosso-no)';
    document.getElementById('diff-chars').style.color = 'var(--rosso-no)';
    msgEl.innerHTML = `<em>${diffCount} caratteri su 64</em> sono completamente diversi — nonostante l'input cambi di pochissimo. Questo è l'effetto valanga.`;
  }
}

// ═══════════════════════════════════════
//  Reset
// ═══════════════════════════════════════
function resetGioco() {
  document.getElementById('inp-a').value = 'CIAO';
  document.getElementById('inp-b').value = 'ciao';
  document.getElementById('box-a').classList.remove('visible');
  document.getElementById('box-b').classList.remove('visible');
  document.getElementById('diff-bar').classList.remove('show');
  document.getElementById('hash-chars-a').innerHTML = '';
  document.getElementById('hash-chars-b').innerHTML = '';
  document.getElementById('show-input-a').textContent = '';
  document.getElementById('show-input-b').textContent = '';
  document.getElementById('diff-fill').style.width = '0%';
}

// Enter nei textarea → calcola
['inp-a','inp-b'].forEach(id => {
  document.getElementById(id).addEventListener('keydown', e => {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); calcolaHash(); }
  });
});
</script>
</body>
</html>