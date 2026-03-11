<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Antica — Chiavi e Scatole</title>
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
    --ciano-hash:    #40d8e8;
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
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem 1rem 5rem;
    position: relative;
    overflow-x: hidden;
  }

  body::before {
    content: '';
    position: fixed; inset: 0;
    background-image:
      linear-gradient(rgba(180,140,255,0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(180,140,255,0.04) 1px, transparent 1px),
      linear-gradient(rgba(180,140,255,0.015) 1px, transparent 1px),
      linear-gradient(90deg, rgba(180,140,255,0.015) 1px, transparent 1px);
    background-size: 80px 80px, 80px 80px, 16px 16px, 16px 16px;
    pointer-events: none; z-index: 0;
  }

  body::after {
    content: '';
    position: fixed;
    top: -200px; right: -200px;
    width: 600px; height: 600px;
    border-radius: 50%;
    border: 1px solid rgba(180,140,255,0.06);
    box-shadow:
      inset 0 0 0 80px rgba(180,140,255,0.02),
      inset 0 0 0 160px rgba(180,140,255,0.015),
      inset 0 0 0 280px rgba(180,140,255,0.01);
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
  .nav-logo {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.2rem; font-weight: 600;
    letter-spacing: .25em; text-transform: uppercase;
    color: var(--oro-chiaro);
  }
  .nav-links { display: flex; gap: .3rem; }
  .nav-links a {
    text-decoration: none; color: var(--grigio-viola);
    font-size: .65rem; font-weight: 300;
    letter-spacing: .2em; text-transform: uppercase;
    padding: .4rem .85rem; border: 1px solid transparent; transition: all .25s;
  }
  .nav-links a:hover  { color: var(--lilla-chiaro); border-color: var(--viola-bordo); background: var(--viola-dim); }
  .nav-links a.active { color: var(--lilla-chiaro); border-color: rgba(180,140,255,.35); background: var(--viola-dim); }

  /* ── Breadcrumb ── */
  .tappa-badge {
    margin-top: 6.8rem; margin-bottom: 1.2rem;
    display: flex; align-items: center; gap: .6rem;
    font-size: .6rem; letter-spacing: .28em; text-transform: uppercase;
    color: var(--grigio-viola); font-weight: 300;
    animation: fadeDown .6s ease .15s both;
  }
  .tappa-badge span.current { color: var(--oro-chiaro); font-weight: 600; }
  .tappa-linea { width: 20px; height: 1px; background: var(--viola-bordo); }

  /* ── Header ── */
  header {
    text-align: center; margin-bottom: 2.8rem;
    animation: fadeDown .8s ease .2s both;
  }
  .emblema {
    width: 70px; height: 70px; margin: 0 auto 1.1rem;
  }
  .emblema svg {
    width: 100%; height: 100%;
    filter: drop-shadow(0 0 16px rgba(212,168,64,.35));
    animation: rotate-slow 20s linear infinite;
  }
  h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(1.7rem, 4.5vw, 3rem); font-weight: 300;
    letter-spacing: .12em; text-transform: uppercase;
    color: var(--bianco-perla); line-height: 1.1; margin-bottom: .3rem;
  }
  h1 em { font-style: italic; color: var(--oro-chiaro); font-weight: 300; }
  .sottotitolo {
    font-size: .68rem; font-weight: 300; letter-spacing: .22em;
    text-transform: uppercase; color: var(--grigio-viola); margin-top: .4rem;
  }
  .divisore {
    display: flex; align-items: center; gap: .6rem;
    justify-content: center; margin: 1rem auto; width: 280px;
  }
  .divisore::before { content:''; flex:1; height:1px; background: linear-gradient(90deg, transparent, var(--oro-bordo)); }
  .divisore::after  { content:''; flex:1; height:1px; background: linear-gradient(90deg, var(--oro-bordo), transparent); }
  .divisore-rombo { width:6px; height:6px; background: var(--oro); transform: rotate(45deg); flex-shrink:0; opacity:.7; }

  /* ── Card ── */
  .card {
    background: var(--viola-card);
    border: 1px solid var(--viola-bordo);
    border-radius: 2px; padding: 2.2rem 2.4rem;
    width: 100%; max-width: 820px;
    box-shadow: 0 0 0 1px rgba(180,140,255,.04), 0 24px 70px rgba(0,0,0,.6);
    position: relative; margin-bottom: 1.8rem; overflow: hidden;
    animation: fadeUp .8s ease .3s both;
  }
  .card::before {
    content: ''; position: absolute; top:12px; left:12px;
    width:24px; height:24px;
    border-top: 1px solid var(--oro-bordo); border-left: 1px solid var(--oro-bordo);
  }
  .card-corner-br {
    position: absolute; bottom:12px; right:12px;
    width:24px; height:24px;
    border-bottom: 1px solid var(--oro-bordo); border-right: 1px solid var(--oro-bordo);
  }
  .card-linea-top {
    position: absolute; top:0; left:10%; right:10%; height:1px;
    background: linear-gradient(90deg, transparent, var(--oro), transparent); opacity:.4;
  }
  .sezione-label {
    font-size: .58rem; font-weight: 600; letter-spacing: .28em;
    text-transform: uppercase; color: var(--oro-chiaro); margin-bottom: .7rem; opacity: .8;
    display: flex; align-items: center; gap: .7rem;
  }
  .sezione-label::before { content: '◆'; font-size: .45rem; color: var(--oro); }
  .card h3 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.45rem; font-weight: 600; letter-spacing: .05em;
    color: var(--bianco-perla); margin-bottom: .9rem; line-height: 1.25;
  }
  .card h3 em { font-style: italic; color: var(--lilla-chiaro); }
  .card p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem; font-weight: 300; line-height: 1.85;
    color: #c0b8d8; margin-bottom: .8rem;
  }
  .card p em { color: var(--lilla-chiaro); font-style: italic; }

  /* ═══════════════════════════════════════
     GIOCO — SCATOLA
  ═══════════════════════════════════════ */

  .gioco-wrap {
    display: flex; flex-direction: column; align-items: center; gap: 2rem;
    padding: 1rem 0 .5rem;
  }

  /* ── Scatola 3D ── */
  .scatola-scene {
    width: 200px; height: 210px;
    position: relative;
    perspective: 600px;
    cursor: default;
  }

  .scatola-corpo {
    position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
    width: 160px; height: 130px;
    background: linear-gradient(160deg, #2e1d52 0%, #1a0a2e 100%);
    border: 1px solid var(--viola-bordo);
    border-radius: 2px;
    box-shadow: 0 8px 32px rgba(0,0,0,.6), inset 0 1px 0 rgba(180,140,255,.15);
    display: flex; align-items: center; justify-content: center;
    transition: box-shadow .4s;
  }
  .scatola-corpo::before {
    content: '';
    position: absolute; left:50%; top:0; bottom:0; width:1px;
    background: linear-gradient(180deg, transparent, var(--oro-bordo), transparent);
    transform: translateX(-50%);
  }
  .scatola-cifrata .scatola-corpo {
    border-color: rgba(212,168,64,.4);
    box-shadow: 0 8px 32px rgba(0,0,0,.6), 0 0 30px rgba(212,168,64,.12), inset 0 1px 0 rgba(212,168,64,.2);
  }
  .scatola-aperta .scatola-corpo {
    border-color: rgba(80,224,160,.4);
    box-shadow: 0 8px 32px rgba(0,0,0,.6), 0 0 30px rgba(80,224,160,.12), inset 0 1px 0 rgba(80,224,160,.2);
  }

  .scatola-msg {
    font-family: 'DM Mono', monospace;
    font-size: .9rem; letter-spacing: .15em;
    color: var(--lilla-chiaro); font-weight: 400;
    text-align: center; padding: .5rem;
    transition: all .4s;
  }
  .scatola-cifrata .scatola-msg { color: var(--grigio-viola); font-size: .72rem; opacity: .55; }
  .scatola-aperta  .scatola-msg { color: var(--verde-ok); text-shadow: 0 0 12px rgba(80,224,160,.4); }

  /* Coperchio */
  .scatola-coperchio {
    position: absolute; top: 0; left: 50%; transform: translateX(-50%);
    width: 168px; height: 38px;
    background: linear-gradient(160deg, #3d2a68 0%, #251540 100%);
    border: 1px solid var(--viola-bordo);
    border-radius: 2px;
    transform-origin: bottom center;
    transition: transform .7s cubic-bezier(0.4,0,0.2,1), border-color .4s, background .4s;
    transform: translateX(-50%) rotateX(0deg);
    box-shadow: 0 -4px 12px rgba(0,0,0,.4);
    z-index: 2;
  }
  .scatola-coperchio::after {
    content: '';
    position: absolute; bottom: -1px; left: 10%; right: 10%; height: 1px;
    background: linear-gradient(90deg, transparent, var(--oro-bordo), transparent);
  }
  .scatola-cifrata .scatola-coperchio {
    transform: translateX(-50%) rotateX(-110deg);
    border-color: rgba(212,168,64,.4);
    background: linear-gradient(160deg, #4a3520 0%, #2e1e08 100%);
  }
  .scatola-aperta .scatola-coperchio {
    transform: translateX(-50%) rotateX(-135deg);
    border-color: rgba(80,224,160,.3);
    background: linear-gradient(160deg, #1a3528 0%, #0d2018 100%);
  }

  /* Lucchetto */
  .lucchetto {
    position: absolute; top: -18px; left: 50%;
    transform: translateX(-50%);
    font-size: 1.4rem; line-height: 1;
    transition: all .5s; z-index: 3;
    filter: drop-shadow(0 0 6px rgba(180,140,255,.3));
  }
  .scatola-cifrata .lucchetto {
    filter: drop-shadow(0 0 8px rgba(212,168,64,.5));
  }
  .scatola-aperta .lucchetto {
    filter: drop-shadow(0 0 8px rgba(80,224,160,.5));
  }

  /* Stato label */
  .scatola-stato {
    position: absolute; bottom: -28px; left: 50%; transform: translateX(-50%);
    font-size: .56rem; letter-spacing: .18em; text-transform: uppercase;
    white-space: nowrap; transition: color .4s;
    color: var(--grigio-viola);
  }
  .scatola-cifrata .scatola-stato { color: var(--oro-chiaro); }
  .scatola-aperta  .scatola-stato { color: var(--verde-ok); }

  /* ── Chiavi ── */
  .chiavi-area {
    width: 100%; display: flex; flex-direction: column; gap: 1.2rem;
  }

  .chiave-section {
    border: 1px solid var(--viola-bordo); border-radius: 2px;
    overflow: hidden;
  }

  .chiave-section-head {
    padding: .55rem 1rem;
    display: flex; align-items: center; gap: .6rem;
    font-size: .6rem; font-weight: 600; letter-spacing: .22em; text-transform: uppercase;
  }
  .chiave-section-head.pubblica { background: rgba(180,140,255,.08); color: var(--lilla); border-bottom: 1px solid var(--viola-bordo); }
  .chiave-section-head.privata  { background: rgba(212,168,64,.07); color: var(--oro-chiaro); border-bottom: 1px solid var(--oro-bordo); }

  .chiave-section-body {
    padding: .9rem 1rem; display: flex; gap: .7rem; flex-wrap: wrap;
  }

  .btn-chiave {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .6rem 1.2rem;
    font-family: 'DM Mono', monospace; font-size: .68rem; font-weight: 400;
    letter-spacing: .1em; text-transform: uppercase;
    border-radius: 2px; cursor: pointer; transition: all .2s; border: none;
    position: relative; overflow: hidden;
  }
  .btn-chiave::after {
    content: ''; position: absolute; inset: 0;
    background: rgba(255,255,255,.05);
    opacity: 0; transition: opacity .2s;
  }
  .btn-chiave:hover::after { opacity: 1; }
  .btn-chiave:disabled { opacity: .28; cursor: not-allowed; }
  .btn-chiave:disabled::after { display: none; }

  .btn-cifra-pub {
    color: var(--lilla-chiaro); background: rgba(180,140,255,.1);
    border: 1px solid rgba(180,140,255,.3);
  }
  .btn-cifra-pub:not(:disabled):hover { background: rgba(180,140,255,.2); border-color: rgba(180,140,255,.5); transform: translateY(-1px); }

  .btn-cifra-priv {
    color: var(--oro-chiaro); background: var(--oro-dim);
    border: 1px solid var(--oro-bordo);
  }
  .btn-cifra-priv:not(:disabled):hover { background: rgba(212,168,64,.22); border-color: rgba(212,168,64,.5); transform: translateY(-1px); }

  .btn-decifra-pub {
    color: var(--lilla-chiaro); background: rgba(180,140,255,.1);
    border: 1px solid rgba(180,140,255,.3);
  }
  .btn-decifra-pub:not(:disabled):hover { background: rgba(180,140,255,.2); border-color: rgba(180,140,255,.5); transform: translateY(-1px); }

  .btn-decifra-priv {
    color: var(--verde-ok); background: rgba(80,224,160,.08);
    border: 1px solid rgba(80,224,160,.3);
  }
  .btn-decifra-priv:not(:disabled):hover { background: rgba(80,224,160,.16); border-color: rgba(80,224,160,.5); transform: translateY(-1px); }

  .chiave-desc {
    font-family: 'Cormorant Garamond', serif;
    font-size: .88rem; color: var(--grigio-viola);
    line-height: 1.5; padding: 0 1rem .9rem;
  }

  /* ── Feedback messages ── */
  .feedback-area {
    width: 100%; min-height: 60px;
  }

  .msg-feedback {
    padding: .85rem 1.1rem; border-radius: 2px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem; font-weight: 300; line-height: 1.65;
    display: none; animation: fadeUp .3s ease;
  }
  .msg-feedback.show { display: block; }
  .msg-feedback.ok   { background: rgba(80,224,160,.07); border: 1px solid rgba(80,224,160,.25); color: var(--verde-ok); }
  .msg-feedback.err  { background: rgba(255,85,102,.07); border: 1px solid rgba(255,85,102,.2); color: #ff8899; }
  .msg-feedback.info { background: rgba(180,140,255,.07); border: 1px solid var(--viola-bordo); color: var(--lilla-chiaro); }
  .msg-feedback strong { font-weight: 600; }

  /* ── Stato step ── */
  .step-indicator {
    display: flex; align-items: center; gap: .5rem;
    font-size: .58rem; letter-spacing: .2em; text-transform: uppercase;
    color: var(--grigio-viola); font-weight: 300;
    margin-bottom: .5rem;
  }
  .step-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: var(--viola-chiaro); border: 1px solid var(--viola-bordo);
    transition: all .3s; flex-shrink: 0;
  }
  .step-dot.active  { background: var(--oro); border-color: var(--oro-chiaro); box-shadow: 0 0 6px rgba(212,168,64,.5); }
  .step-dot.done    { background: var(--verde-ok); border-color: var(--verde-ok); box-shadow: 0 0 6px rgba(80,224,160,.4); }

  /* ── Pulsante reset ── */
  .btn-reset {
    display: inline-flex; align-items: center; gap: .45rem;
    padding: .55rem 1.1rem;
    font-family: 'DM Mono', monospace; font-size: .62rem;
    letter-spacing: .14em; text-transform: uppercase;
    color: var(--grigio-viola); background: rgba(0,0,0,.3);
    border: 1px solid var(--viola-bordo); border-radius: 2px;
    cursor: pointer; transition: all .2s;
  }
  .btn-reset:hover { color: var(--lilla-chiaro); border-color: rgba(180,140,255,.4); background: var(--viola-dim); }

  /* ── Messaggio input ── */
  .msg-input-row {
    display: flex; align-items: center; gap: .8rem; flex-wrap: wrap;
    margin-bottom: 1.4rem;
  }
  .msg-label {
    font-family: 'DM Mono', monospace; font-size: .58rem;
    letter-spacing: .18em; text-transform: uppercase;
    color: var(--oro-chiaro); opacity: .7; flex-shrink: 0;
  }
  .msg-input {
    background: rgba(0,0,0,.4); border: 1px solid var(--oro-bordo);
    border-radius: 2px; padding: .52rem .9rem;
    font-family: 'DM Mono', monospace; font-size: .88rem;
    letter-spacing: .12em; color: var(--bianco-perla);
    text-transform: uppercase; outline: none; width: 200px;
    transition: border-color .2s, box-shadow .2s;
  }
  .msg-input:focus { border-color: rgba(212,168,64,.5); box-shadow: 0 0 0 3px rgba(212,168,64,.07); }
  .msg-input:disabled { opacity: .45; cursor: not-allowed; }

  /* ── Separatore spiegazione ── */
  .spieg-sep {
    width: 100%; height: 1px;
    background: linear-gradient(90deg, transparent, var(--viola-bordo), transparent);
    margin: 1.6rem 0;
  }

  .spieg-row {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(180px,1fr));
    gap: 1px; background: var(--viola-bordo);
    border: 1px solid var(--viola-bordo); border-radius: 2px; overflow: hidden;
    margin-top: 1rem;
  }
  .spieg-cell {
    background: var(--viola-card); padding: 1.1rem 1.2rem; transition: background .2s;
  }
  .spieg-cell:hover { background: rgba(180,140,255,.05); }
  .spieg-num {
    font-family: 'Cormorant Garamond', serif; font-size: 1.7rem; font-weight: 300;
    color: var(--oro); opacity: .35; line-height: 1; margin-bottom: .3rem;
  }
  .spieg-titolo {
    font-size: .7rem; font-weight: 600; letter-spacing: .12em;
    text-transform: uppercase; color: var(--lilla-chiaro); margin-bottom: .35rem;
  }
  .spieg-testo {
    font-family: 'Cormorant Garamond', serif;
    font-size: .9rem; color: #a898c8; line-height: 1.55;
  }

  /* ── Nav tappo ── */
  .nav-tappo {
    display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;
    animation: fadeUp .8s ease .5s both; margin-bottom: .5rem;
  }
  .btn-tappa {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .8rem 1.8rem;
    font-size: .65rem; font-weight: 600; letter-spacing: .22em;
    text-decoration: none; text-transform: uppercase; border-radius: 2px; transition: all .25s;
  }
  .btn-tappa.indietro { color: var(--grigio-viola); border: 1px solid var(--viola-bordo); background: transparent; }
  .btn-tappa.indietro:hover { color: var(--lilla-chiaro); border-color: rgba(180,140,255,.4); background: var(--viola-dim); transform: translateX(-2px); }
  .btn-tappa.avanti { color: var(--viola); background: linear-gradient(135deg, var(--oro-chiaro), var(--oro)); border: 1px solid transparent; box-shadow: 0 4px 20px rgba(212,168,64,.25); }
  .btn-tappa.avanti:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(212,168,64,.4); }

  /* ── Animazioni ── */
  @keyframes fadeDown { from{opacity:0;transform:translateY(-16px);}to{opacity:1;transform:translateY(0);} }
  @keyframes fadeUp   { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);} }
  @keyframes rotate-slow { from{transform:rotate(0deg);}to{transform:rotate(360deg);} }
  @keyframes shake {
    0%,100%{transform:translateX(0);}20%{transform:translateX(-7px);}
    40%{transform:translateX(7px);}60%{transform:translateX(-4px);}80%{transform:translateX(4px);}
  }
  @keyframes bounce-in {
    0%{transform:scale(.85);opacity:0;}60%{transform:scale(1.05);}100%{transform:scale(1);opacity:1;}
  }
  .bounce-in { animation: bounce-in .45s cubic-bezier(0.4,0,0.2,1) both; }
  .shake      { animation: shake .35s ease; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <div class="nav-logo">Asimmetrica e hash</div>
  <div class="nav-links">
    <a href="Pagina iniziale.php">Home</a>
    <a href="storia.php" class="active">Storia</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<!-- BREADCRUMB -->
<div class="tappa-badge">
  <span>I</span><div class="tappa-linea"></div>
  <span>II</span><div class="tappa-linea"></div>
  <span>III</span><div class="tappa-linea"></div>
  <span>IV</span><div class="tappa-linea"></div>
  <span class="current">V · GIOCO</span><div class="tappa-linea"></div>
  <span>VI</span>
</div>

<!-- HEADER -->
<header>
  <div class="emblema">
    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
      <polygon points="40,4 72,22 72,58 40,76 8,58 8,22" stroke="rgba(212,168,64,0.5)" stroke-width="1" fill="none"/>
      <polygon points="40,16 62,28 62,52 40,64 18,52 18,28" stroke="rgba(180,140,255,0.35)" stroke-width="0.5" fill="none"/>
      <circle cx="40" cy="40" r="12" stroke="rgba(212,168,64,0.6)" stroke-width="1" fill="none"/>
      <circle cx="40" cy="40" r="4" fill="rgba(212,168,64,0.5)"/>
      <line x1="40" y1="4"  x2="40" y2="28" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
      <line x1="40" y1="52" x2="40" y2="76" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
      <line x1="8"  y1="22" x2="28" y2="34" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
      <line x1="52" y1="46" x2="72" y2="58" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
      <line x1="72" y1="22" x2="52" y2="34" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
      <line x1="28" y1="46" x2="8"  y2="58" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
    </svg>
  </div>
  <h1>Chiavi e <em>Scatole</em></h1>
  <div class="divisore"><div class="divisore-rombo"></div></div>
  <p class="sottotitolo">Crittografia Asimmetrica · Chiave Pubblica & Privata</p>
</header>

<!-- CARD GIOCO -->
<div class="card" id="card-gioco">
  <div class="card-linea-top"></div>
  <div class="card-corner-br"></div>
  <p class="sezione-label">Laboratorio interattivo</p>
  <h3>Sperimenta la <em>Crittografia Asimmetrica</em></h3>
  <p>
    Cifra il messaggio con la <em>chiave pubblica</em> — quella che puoi condividere con tutti.
    Solo la <em>chiave privata</em> potrà aprire la scatola e rivelare il contenuto.
    Prova anche le chiavi sbagliate per capire perché non funzionano.
  </p>

  <!-- Step indicator -->
  <div class="step-indicator" id="step-indicator">
    <div class="step-dot active" id="dot-1"></div>
    <span id="step-text">Passo 1 — Cifra il messaggio con la chiave giusta</span>
  </div>

  <!-- Messaggio -->
  <div class="msg-input-row">
    <span class="msg-label">◆ Messaggio</span>
    <input type="text" class="msg-input" id="inp-msg" value="SEGRETO" maxlength="12" autocomplete="off" spellcheck="false">
    <button class="btn-reset" onclick="resetGioco()" style="margin-left:auto">↺ Ricomincia</button>
  </div>

  <!-- Scatola -->
  <div class="gioco-wrap">
    <div class="scatola-scene" id="scatola">
      <div class="scatola-coperchio"></div>
      <div class="scatola-corpo">
        <div class="scatola-msg" id="scatola-msg">SEGRETO</div>
      </div>
      <div class="lucchetto" id="lucchetto">🔓</div>
      <div class="scatola-stato" id="scatola-stato">aperta</div>
    </div>

    <!-- Chiavi -->
    <div class="chiavi-area">

      <!-- Chiave Pubblica -->
      <div class="chiave-section" id="section-pub">
        <div class="chiave-section-head pubblica">
          🔓 &nbsp;Chiave Pubblica
          <span style="margin-left:auto;font-size:.52rem;opacity:.5;font-weight:300">distribuibile a tutti</span>
        </div>
        <div class="chiave-section-body">
          <button class="btn-chiave btn-cifra-pub" id="btn-cifra-pub" onclick="usaChiave('cifra','pubblica')">
            🔒 Cifra con questa chiave
          </button>
          <button class="btn-chiave btn-decifra-pub" id="btn-decifra-pub" onclick="usaChiave('decifra','pubblica')" disabled>
            🔓 Decifra con questa chiave
          </button>
        </div>
        <div class="chiave-desc">
          La chiave pubblica <em>chiude</em> la scatola — chiunque può cifrare un messaggio per te.
          Ma non può aprirla: quella è la tua prerogativa esclusiva.
        </div>
      </div>

      <!-- Chiave Privata -->
      <div class="chiave-section" id="section-priv">
        <div class="chiave-section-head privata">
          🔐 &nbsp;Chiave Privata
          <span style="margin-left:auto;font-size:.52rem;opacity:.5;font-weight:300">solo tua — non condividerla mai</span>
        </div>
        <div class="chiave-section-body">
          <button class="btn-chiave btn-cifra-priv" id="btn-cifra-priv" onclick="usaChiave('cifra','privata')">
            🔒 Cifra con questa chiave
          </button>
          <button class="btn-chiave btn-decifra-priv" id="btn-decifra-priv" onclick="usaChiave('decifra','privata')" disabled>
            🔓 Decifra con questa chiave
          </button>
        </div>
        <div class="chiave-desc">
          La chiave privata <em>apre</em> la scatola — solo tu possiedi questa chiave,
          quindi solo tu puoi leggere i messaggi cifrati con la tua chiave pubblica.
        </div>
      </div>

    </div>

    <!-- Feedback -->
    <div class="feedback-area">
      <div class="msg-feedback" id="feedback"></div>
    </div>

  </div><!-- /gioco-wrap -->

  <!-- Spiegazione -->
  <div class="spieg-sep"></div>
  <p class="sezione-label">Perché funziona così</p>
  <div class="spieg-row">
    <div class="spieg-cell">
      <div class="spieg-num">I</div>
      <div class="spieg-titolo">Coppia di chiavi</div>
      <div class="spieg-testo">Le due chiavi sono generate insieme matematicamente. Ciò che una cifra, solo l'altra può decifrare — e viceversa.</div>
    </div>
    <div class="spieg-cell">
      <div class="spieg-num">II</div>
      <div class="spieg-titolo">Cifratura pubblica</div>
      <div class="spieg-testo">Chiunque ha la tua chiave pubblica può inviarti messaggi cifrati. Ma solo tu, con la chiave privata, puoi leggerli.</div>
    </div>
    <div class="spieg-cell">
      <div class="spieg-num">III</div>
      <div class="spieg-titolo">Nessuno scambio segreto</div>
      <div class="spieg-testo">Il rivoluzionario vantaggio: non devi mai condividere un segreto per iniziare a comunicare in modo sicuro.</div>
    </div>
    <div class="spieg-cell">
      <div class="spieg-num">IV</div>
      <div class="spieg-titolo">Chiave privata = cifra</div>
      <div class="spieg-testo">Se usi la privata per cifrare, chiunque può decifrare con la pubblica — così funzionano le <em>firme digitali</em>.</div>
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
//  STATO
// ═══════════════════════════════════════
// fase: 'aperta' | 'cifrata' | 'decifrata'
let fase = 'aperta';
let msgOriginale = '';
let msgCifrato   = '';

// ── Cifratura simbolica (non sicura, didattica) ──
// Usa la chiave pubblica: shift +7 su ogni lettera
// La chiave privata: shift -7 (inverso)
const ABC = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
function cifraMsg(testo) {
  return testo.toUpperCase().replace(/[^A-Z]/g,'').split('').map(c => {
    return ABC[(ABC.indexOf(c) + 7) % 26];
  }).join('');
}
function decifraMsg(testo) {
  return testo.toUpperCase().replace(/[^A-Z]/g,'').split('').map(c => {
    return ABC[((ABC.indexOf(c) - 7) + 26) % 26];
  }).join('');
}

// ── Aggiorna la UI della scatola ──
function aggiornaScatola() {
  const el    = document.getElementById('scatola');
  const msg   = document.getElementById('scatola-msg');
  const lock  = document.getElementById('lucchetto');
  const stato = document.getElementById('scatola-stato');

  el.className = 'scatola-scene';
  if (fase === 'cifrata')   { el.classList.add('scatola-cifrata'); }
  if (fase === 'decifrata') { el.classList.add('scatola-aperta');  }

  if (fase === 'aperta') {
    msg.textContent   = msgOriginale || document.getElementById('inp-msg').value.toUpperCase().replace(/[^A-Z]/g,'') || 'SEGRETO';
    lock.textContent  = '🔓';
    stato.textContent = 'aperta';
  } else if (fase === 'cifrata') {
    msg.textContent   = msgCifrato;
    lock.textContent  = '🔐';
    stato.textContent = 'cifrata — chiave pubblica';
  } else if (fase === 'decifrata') {
    msg.textContent   = msgOriginale;
    lock.textContent  = '🔓';
    stato.textContent = '✓ decifrata — chiave privata';
  }
}

// ── Aggiorna pulsanti ──
function aggiornaPulsanti() {
  const bCP = document.getElementById('btn-cifra-pub');
  const bcPR = document.getElementById('btn-cifra-priv');
  const bdPU = document.getElementById('btn-decifra-pub');
  const bdPR = document.getElementById('btn-decifra-priv');

  if (fase === 'aperta') {
    bCP.disabled  = false;
    bcPR.disabled = false;
    bdPU.disabled = true;
    bdPR.disabled = true;
  } else if (fase === 'cifrata') {
    bCP.disabled  = true;
    bcPR.disabled = true;
    bdPU.disabled = false;
    bdPR.disabled = false;
  } else if (fase === 'decifrata') {
    bCP.disabled  = true;
    bcPR.disabled = true;
    bdPU.disabled = true;
    bdPR.disabled = true;
  }
}

// ── Aggiorna step indicator ──
function aggiornaStep() {
  const dot1 = document.getElementById('dot-1');
  const txt  = document.getElementById('step-text');

  if (fase === 'aperta') {
    dot1.className = 'step-dot active';
    txt.textContent = 'Passo 1 — Cifra il messaggio con la chiave giusta';
  } else if (fase === 'cifrata') {
    dot1.className = 'step-dot done';
    txt.textContent = 'Passo 2 — Ora prova ad aprire la scatola con la chiave giusta';
  } else {
    dot1.className = 'step-dot done';
    txt.textContent = '✓ Completato — hai visto come funziona la crittografia asimmetrica';
  }
}

// ── Mostra feedback ──
function mostraFeedback(testo, tipo, elementId) {
  const fb = document.getElementById(elementId || 'feedback');
  fb.innerHTML = testo;
  fb.className = `msg-feedback ${tipo} show`;
  // Shake se errore
  if (tipo === 'err') {
    fb.classList.remove('shake');
    void fb.offsetWidth;
    fb.classList.add('shake');
  }
}

// ── Logica principale ──
function usaChiave(azione, chiave) {
  const msgEl = document.getElementById('inp-msg');

  if (azione === 'cifra') {
    if (fase !== 'aperta') return;

    msgOriginale = msgEl.value.toUpperCase().replace(/[^A-Z]/g,'');
    if (!msgOriginale) {
      mostraFeedback('⚠ Inserisci un messaggio prima di cifrare.', 'err');
      return;
    }

    if (chiave === 'pubblica') {
      // ✅ Corretto
      msgCifrato = cifraMsg(msgOriginale);
      fase = 'cifrata';
      aggiornaScatola();
      aggiornaPulsanti();
      aggiornaStep();
      msgEl.disabled = true;
      mostraFeedback(
        `<strong>✓ Perfetto!</strong> La scatola è ora <em>chiusa e cifrata</em> con la chiave pubblica.<br>
         Il contenuto è diventato <strong>${msgCifrato}</strong> — incomprensibile senza la chiave privata.<br>
         Ora prova ad aprirla. Quale chiave userai?`,
        'ok'
      );
      // Bounce sulla scatola
      document.getElementById('scatola').classList.add('bounce-in');
      setTimeout(() => document.getElementById('scatola').classList.remove('bounce-in'), 500);

    } else {
      // ❌ Sbagliato — si può fare (firma digitale) ma non è il caso didattico qui
      mostraFeedback(
        `<strong>Non è la scelta giusta</strong> per questo scenario.<br>
         La chiave <em>privata</em> viene usata per cifrare nelle <em>firme digitali</em> —
         non per proteggere messaggi riservati. Per cifrare un messaggio per un destinatario,
         usa sempre la sua <strong>chiave pubblica</strong>.`,
        'err'
      );
    }

  } else if (azione === 'decifra') {
    if (fase !== 'cifrata') return;

    if (chiave === 'privata') {
      // ✅ Corretto
      const decifrato = decifraMsg(msgCifrato);
      fase = 'decifrata';
      aggiornaScatola();
      aggiornaPulsanti();
      aggiornaStep();
      mostraFeedback(
        `<strong>✓ Messaggio recuperato!</strong> La chiave privata ha aperto la scatola.<br>
         <strong>${msgCifrato}</strong> → <strong style="color:var(--verde-ok)">${decifrato}</strong><br>
         Solo chi possiede la chiave privata può leggere questo messaggio.
         Ecco il cuore della crittografia asimmetrica.`,
        'ok'
      );
      document.getElementById('scatola').classList.add('bounce-in');
      setTimeout(() => document.getElementById('scatola').classList.remove('bounce-in'), 500);

    } else {
      // ❌ Sbagliato — chiave pubblica non può decifrare
      mostraFeedback(
        `<strong>❌ La chiave pubblica non può aprire la scatola.</strong><br>
         Questa è proprio la garanzia della crittografia asimmetrica: chiunque può
         <em>cifrare</em> con la chiave pubblica, ma solo il proprietario della
         <strong>chiave privata</strong> può <em>decifrare</em>. Riprova con quella giusta.`,
        'err'
      );
    }
  }
}

// ── Reset ──
function resetGioco() {
  fase = 'aperta';
  msgOriginale = ''; msgCifrato = '';
  const msgEl = document.getElementById('inp-msg');
  msgEl.disabled = false;
  msgEl.value = 'SEGRETO';
  aggiornaScatola();
  aggiornaPulsanti();
  aggiornaStep();
  const fb = document.getElementById('feedback');
  fb.className = 'msg-feedback';
  fb.innerHTML = '';
}

// ── Aggiorna scatola al typing ──
document.getElementById('inp-msg').addEventListener('input', function() {
  if (fase === 'aperta') {
    document.getElementById('scatola-msg').textContent =
      this.value.toUpperCase().replace(/[^A-Z]/g,'') || '...';
  }
});

// ── Init ──
aggiornaScatola();
aggiornaPulsanti();
aggiornaStep();
</script>
</body>
</html>