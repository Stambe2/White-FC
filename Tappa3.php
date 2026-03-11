<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Antica - Crittografia Moderna</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@400;600&family=Share+Tech+Mono&family=Exo+2:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --verde: #00ff88;
    --verde-scuro: #00cc6a;
    --verde-dim: rgba(0, 255, 136, 0.15);
    --verde-bordo: rgba(0, 255, 136, 0.2);
    --nero: #050a05;
    --nero-medio: #0a120a;
    --nero-card: #0d160d;
    --grigio-scuro: #111a11;
    --grigio-testo: #8aaa8a;
    --bianco-testo: #d8f0d8;
    --ciano: #00e5ff;
    --ciano-dim: rgba(0, 229, 255, 0.12);
    --ciano-bordo: rgba(0, 229, 255, 0.2);
    --giallo-warn: #f0c050;
    --rosso-err: #ff4444;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background-color: var(--nero);
    background-image:
      radial-gradient(ellipse at 10% 20%, rgba(0,255,136,0.05) 0%, transparent 50%),
      radial-gradient(ellipse at 90% 80%, rgba(0,229,255,0.04) 0%, transparent 50%),
      linear-gradient(180deg, rgba(0,255,136,0.02) 0%, transparent 30%);
    color: var(--bianco-testo);
    font-family: 'Exo 2', sans-serif;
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
    position: fixed;
    inset: 0;
    background: repeating-linear-gradient(
      0deg,
      transparent,
      transparent 2px,
      rgba(0,0,0,0.03) 2px,
      rgba(0,0,0,0.03) 4px
    );
    pointer-events: none;
    z-index: 0;
  }

  body > * { position: relative; z-index: 1; }

  /* ── Navbar ── */
  nav.topnav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.9rem 2.5rem;
    background: rgba(5, 10, 5, 0.92);
    border-bottom: 1px solid var(--verde-bordo);
    backdrop-filter: blur(14px);
    animation: fadeDown 0.6s ease both;
  }

  .nav-logo {
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.9rem;
    color: var(--verde);
    letter-spacing: 0.15em;
    text-shadow: 0 0 12px rgba(0,255,136,0.5);
  }

  .nav-links { display: flex; gap: 0.3rem; }

  .nav-links a {
    text-decoration: none;
    color: var(--grigio-testo);
    font-size: 0.68rem;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    padding: 0.45rem 0.9rem;
    border-radius: 2px;
    border: 1px solid transparent;
    transition: all 0.2s;
    font-family: 'Share Tech Mono', monospace;
  }

  .nav-links a:hover {
    color: var(--verde);
    border-color: var(--verde-bordo);
    background: var(--verde-dim);
  }

  .nav-links a.active {
    color: var(--verde);
    border-color: rgba(0,255,136,0.4);
    background: var(--verde-dim);
  }

  /* ── Header ── */
  header {
    text-align: center;
    margin-top: 7rem;
    margin-bottom: 3rem;
    animation: fadeDown 0.8s ease 0.2s both;
  }

  .icona-header {
    font-size: 2.6rem;
    line-height: 1;
    margin-bottom: 0.8rem;
    filter: drop-shadow(0 0 18px rgba(0,255,136,0.6));
    animation: pulse-verde 3s ease infinite;
  }

  /* ── Breadcrumb ── */
  .breadcrumb {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
    margin-bottom: 1.6rem;
    position: static;
    background: none;
    border: none;
    backdrop-filter: none;
    padding: 0;
    animation: none;
  }

  .bc-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.2rem;
    text-decoration: none;
    padding: 0.45rem 0.65rem;
    border-radius: 2px;
    border: 1px solid transparent;
    transition: all 0.2s ease;
  }

  .bc-item:hover {
    border-color: var(--verde-bordo);
    background: var(--verde-dim);
  }

  .bc-item.active {
    border-color: rgba(0,255,136,0.45);
    background: rgba(0,255,136,0.1);
  }

  /* numero romano in stile monospace terminale */
  .bc-num {
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    line-height: 1;
    color: var(--verde);
    opacity: 0.35;
    transition: opacity 0.2s, text-shadow 0.2s;
  }

  .bc-item.active .bc-num {
    opacity: 1;
    text-shadow: 0 0 10px rgba(0,255,136,0.6);
  }

  .bc-item:hover .bc-num {
    opacity: 0.85;
    text-shadow: 0 0 8px rgba(0,255,136,0.4);
  }

  .bc-label {
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.48rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--grigio-testo);
    opacity: 0.35;
    transition: opacity 0.2s;
  }

  .bc-item.active .bc-label {
    opacity: 0.9;
    color: var(--verde);
  }

  .bc-item:hover .bc-label {
    opacity: 0.7;
  }

  /* separatore — piccolo `·` terminale */
  .bc-sep {
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: var(--verde);
    opacity: 0.18;
    margin: 0 0.05rem;
    flex-shrink: 0;
  }

  h1 {
    font-family: 'Exo 2', sans-serif;
    font-size: clamp(1.5rem, 4.5vw, 2.8rem);
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    background: linear-gradient(135deg, #ffffff 0%, var(--verde) 60%, var(--verde-scuro) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.4rem;
  }

  .sottotitolo {
    font-family: 'Share Tech Mono', monospace;
    color: var(--grigio-testo);
    font-size: 0.8rem;
    letter-spacing: 0.12em;
  }

  .sottotitolo .cursor {
    display: inline-block;
    width: 8px; height: 1em;
    background: var(--verde);
    margin-left: 2px;
    vertical-align: text-bottom;
    animation: blink 1s step-end infinite;
  }

  .divisore {
    width: 240px;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--verde-scuro), transparent);
    margin: 1rem auto;
    opacity: 0.5;
  }

  /* ── Card ── */
  .card {
    background: var(--nero-card);
    border: 1px solid var(--verde-bordo);
    border-radius: 3px;
    padding: 2rem 2.2rem;
    width: 100%;
    max-width: 780px;
    box-shadow:
      0 0 0 1px rgba(0,255,136,0.04),
      0 0 40px rgba(0,255,136,0.05),
      0 20px 60px rgba(0, 0, 0, 0.8);
    animation: fadeUp 0.8s ease 0.3s both;
    position: relative;
    margin-bottom: 1.8rem;
    overflow: hidden;
  }

  .card::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--verde-scuro), transparent);
    opacity: 0.6;
  }

  .card-tag {
    position: absolute;
    top: 0.6rem; right: 0.9rem;
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.58rem;
    color: var(--verde);
    opacity: 0.3;
    letter-spacing: 0.1em;
  }

  .sezione-label {
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.62rem;
    letter-spacing: 0.22em;
    color: var(--verde);
    text-transform: uppercase;
    margin-bottom: 0.8rem;
    opacity: 0.75;
  }

  .card h3 {
    font-family: 'Exo 2', sans-serif;
    font-size: 1.05rem;
    font-weight: 700;
    color: #e8ffe8;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 1rem;
  }

  .card p {
    font-family: 'Exo 2', sans-serif;
    font-size: 0.95rem;
    font-weight: 300;
    line-height: 1.85;
    color: var(--grigio-testo);
    margin-bottom: 0.9rem;
  }

  .card p em { color: var(--verde); font-style: normal; font-weight: 400; }
  .card p:last-child { margin-bottom: 0; }

  .divisore-card {
    width: 100%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--verde-bordo), transparent);
    margin: 1.5rem 0;
  }

  /* ── Terminal box ── */
  .terminal-box {
    background: rgba(0,0,0,0.6);
    border: 1px solid var(--verde-bordo);
    border-radius: 3px;
    padding: 0;
    margin-top: 1.2rem;
    overflow: hidden;
  }

  .terminal-header {
    background: rgba(0,255,136,0.07);
    border-bottom: 1px solid var(--verde-bordo);
    padding: 0.4rem 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .terminal-dot { width: 8px; height: 8px; border-radius: 50%; }
  .terminal-dot.r { background: #ff5f57; }
  .terminal-dot.y { background: #ffbd2e; }
  .terminal-dot.g { background: #28c840; }

  .terminal-title {
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.6rem;
    color: var(--grigio-testo);
    letter-spacing: 0.1em;
    margin-left: 0.3rem;
    opacity: 0.6;
  }

  .terminal-body {
    padding: 1rem 1.1rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }

  .terminal-riga {
    display: flex;
    align-items: baseline;
    gap: 0.8rem;
    flex-wrap: wrap;
  }

  .terminal-prompt {
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.7rem;
    color: var(--verde);
    opacity: 0.6;
    white-space: nowrap;
  }

  .terminal-testo {
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.82rem;
    letter-spacing: 0.08em;
    word-break: break-all;
  }

  .terminal-testo.chiaro  { color: var(--bianco-testo); }
  .terminal-testo.cifrato { color: var(--verde); text-shadow: 0 0 8px rgba(0,255,136,0.4); }
  .terminal-testo.chiave  { color: var(--ciano); text-shadow: 0 0 8px rgba(0,229,255,0.3); }
  .terminal-testo.hash    { color: var(--giallo-warn); }
  .terminal-sep { height: 1px; background: var(--verde-bordo); opacity: 0.4; }

  /* ── Griglia concetti ── */
  .concetti-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(215px, 1fr));
    gap: 1rem;
    margin-top: 1.2rem;
  }

  .concetto-box {
    background: rgba(0,0,0,0.4);
    border: 1px solid var(--verde-bordo);
    border-radius: 3px;
    padding: 1.1rem 1.2rem;
    transition: all 0.2s;
    position: relative;
    overflow: hidden;
  }

  .concetto-box.ciano { border-color: var(--ciano-bordo); }

  .concetto-box::before {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--verde-scuro), transparent);
    opacity: 0;
    transition: opacity 0.2s;
  }

  .concetto-box.ciano::before {
    background: linear-gradient(90deg, transparent, var(--ciano), transparent);
  }

  .concetto-box:hover {
    border-color: rgba(0,255,136,0.45);
    background: var(--verde-dim);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.6), 0 0 20px rgba(0,255,136,0.06);
  }

  .concetto-box.ciano:hover {
    border-color: rgba(0,229,255,0.45);
    background: var(--ciano-dim);
    box-shadow: 0 8px 24px rgba(0,0,0,0.6), 0 0 20px rgba(0,229,255,0.06);
  }

  .concetto-box:hover::before { opacity: 1; }

  .concetto-icon {
    font-size: 1.4rem;
    margin-bottom: 0.5rem;
    filter: drop-shadow(0 0 6px rgba(0,255,136,0.4));
  }

  .concetto-box.ciano .concetto-icon { filter: drop-shadow(0 0 6px rgba(0,229,255,0.4)); }

  .concetto-tipo {
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.52rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--verde);
    margin-bottom: 0.25rem;
    opacity: 0.7;
  }

  .concetto-box.ciano .concetto-tipo { color: var(--ciano); }

  .concetto-nome {
    font-family: 'Exo 2', sans-serif;
    font-size: 0.8rem;
    font-weight: 700;
    color: #d8f8d8;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 0.4rem;
  }

  .concetto-box.ciano .concetto-nome { color: #d0f4ff; }

  .concetto-desc {
    font-family: 'Exo 2', sans-serif;
    font-size: 0.82rem;
    font-weight: 300;
    color: var(--grigio-testo);
    line-height: 1.55;
  }

  /* ── Timeline ── */
  .timeline {
    margin-top: 1.2rem;
    display: flex;
    flex-direction: column;
    gap: 0;
  }

  .timeline-item {
    display: flex;
    gap: 1.2rem;
    position: relative;
    padding-bottom: 1.4rem;
  }

  .timeline-item:last-child { padding-bottom: 0; }

  .timeline-sx {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 60px;
  }

  .timeline-anno {
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.72rem;
    color: var(--verde);
    letter-spacing: 0.05em;
    white-space: nowrap;
    text-shadow: 0 0 8px rgba(0,255,136,0.4);
  }

  .timeline-dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    background: var(--verde);
    box-shadow: 0 0 8px rgba(0,255,136,0.6);
    margin-top: 0.35rem;
    flex-shrink: 0;
  }

  .timeline-linea {
    flex: 1;
    width: 1px;
    background: linear-gradient(180deg, var(--verde-bordo), transparent);
    margin-top: 0.2rem;
  }

  .timeline-item:last-child .timeline-linea { display: none; }

  .timeline-dx { padding-top: 0.15rem; }

  .timeline-titolo {
    font-family: 'Exo 2', sans-serif;
    font-size: 0.82rem;
    font-weight: 700;
    color: #e8ffe8;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    margin-bottom: 0.25rem;
  }

  .timeline-testo {
    font-family: 'Exo 2', sans-serif;
    font-size: 0.82rem;
    font-weight: 300;
    color: var(--grigio-testo);
    line-height: 1.6;
  }

  /* ── Confronto ── */
  .confronto {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-top: 1.2rem;
  }

  @media (max-width: 520px) { .confronto { grid-template-columns: 1fr; } }

  .confronto-col {
    background: rgba(0,0,0,0.35);
    border: 1px solid var(--verde-bordo);
    border-radius: 3px;
    padding: 1.1rem;
  }

  .confronto-col.asimm  { border-color: var(--ciano-bordo); }
  .confronto-col.simm   { border-top: 2px solid var(--verde-scuro); }
  .confronto-col.asimm  { border-top: 2px solid var(--ciano); }

  .confronto-titolo {
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.7rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    margin-bottom: 0.8rem;
  }

  .confronto-col.simm  .confronto-titolo { color: var(--verde); }
  .confronto-col.asimm .confronto-titolo { color: var(--ciano); }

  .confronto-lista {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
  }

  .confronto-lista li {
    font-family: 'Exo 2', sans-serif;
    font-size: 0.82rem;
    font-weight: 300;
    color: var(--grigio-testo);
    padding-left: 1rem;
    position: relative;
    line-height: 1.45;
  }

  .confronto-col.simm  .confronto-lista li::before { content: '>'; position: absolute; left: 0; color: var(--verde); opacity: 0.5; font-family: 'Share Tech Mono', monospace; font-size: 0.7rem; }
  .confronto-col.asimm .confronto-lista li::before { content: '>'; position: absolute; left: 0; color: var(--ciano); opacity: 0.5; font-family: 'Share Tech Mono', monospace; font-size: 0.7rem; }

  /* ── Nav tappo ── */
  .nav-tappo {
    display: flex;
    gap: 1rem;
    animation: fadeUp 0.8s ease 0.5s both;
    margin-bottom: 0.5rem;
    flex-wrap: wrap;
    justify-content: center;
  }

  .btn-tappa {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.6rem;
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.15em;
    text-decoration: none;
    text-transform: uppercase;
    border-radius: 2px;
    transition: all 0.2s;
  }

  .btn-tappa.indietro {
    color: var(--grigio-testo);
    border: 1px solid var(--verde-bordo);
    background: transparent;
  }

  .btn-tappa.indietro:hover {
    color: var(--verde);
    border-color: rgba(0,255,136,0.5);
    background: var(--verde-dim);
    transform: translateX(-2px);
  }

  .btn-tappa.avanti {
    color: var(--nero);
    background: linear-gradient(135deg, var(--verde) 0%, var(--verde-scuro) 100%);
    border: 1px solid transparent;
    box-shadow: 0 4px 18px rgba(0,255,136,0.25), 0 0 30px rgba(0,255,136,0.1);
  }

  .btn-tappa.avanti:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(0,255,136,0.4), 0 0 40px rgba(0,255,136,0.15);
  }

  /* ── Animazioni ── */
  @keyframes fadeDown {
    from { opacity: 0; transform: translateY(-16px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @keyframes pulse-verde {
    0%, 100% { filter: drop-shadow(0 0 10px rgba(0,255,136,0.5)); }
    50%       { filter: drop-shadow(0 0 26px rgba(0,255,136,0.85)); }
  }

  @keyframes blink {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0; }
  }

  /* ── Responsive ── */
  @media (max-width: 520px) {
    .bc-label { display: none; }
    .bc-item  { padding: 0.45rem 0.45rem; }
    .bc-num   { font-size: 0.7rem; }
  }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="topnav">
  <div class="nav-logo">NASCITA CRITTOGRAFIA MODERNA</div>
  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="storia.php" class="active">Storia</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<!-- HEADER -->
<header>

  <!-- BREADCRUMB TAPPE -->
  <nav class="breadcrumb" aria-label="Tappe">
    <a href="Tappa1.php" class="bc-item">
      <span class="bc-num">I</span>
      <span class="bc-label">Antica</span>
    </a>
    <span class="bc-sep"></span>
    <a href="Tappa2.php" class="bc-item">
      <span class="bc-num">II</span>
      <span class="bc-label">Classica</span>
    </a>
    <span class="bc-sep"></span>
    <a href="Tappa3.php" class="bc-item active" aria-current="page">
      <span class="bc-num">III</span>
      <span class="bc-label">Moderna</span>
    </a>
    <span class="bc-sep"></span>
    <a href="Tappa4.php" class="bc-item">
      <span class="bc-num">IV</span>
      <span class="bc-label">Simmetrica</span>
    </a>
    <span class="bc-sep"></span>
    <a href="Tappa5.php" class="bc-item">
      <span class="bc-num">V</span>
      <span class="bc-label">Asimmetrica</span>
    </a>
    <span class="bc-sep"></span>
    <a href="Tappa6.php" class="bc-item">
      <span class="bc-num">VI</span>
      <span class="bc-label">Oggi</span>
    </a>
  </nav>

  <h1>Crittografia Moderna</h1>
  <div class="divisore"></div>
</header>

<!-- CARD 1 — Introduzione -->
<div class="card">
  <div class="card-tag">MODULE_01.init</div>
  <p class="sezione-label">> introduzione</p>
  <h3>La Rivoluzione delle Macchine</h3>
  <p>
    Il XX secolo trasforma radicalmente la crittografia. Non più carta e penna, ma
    <em>macchine elettromeccaniche</em>, poi computer. La necessità di comunicazioni sicure durante
    la Seconda Guerra Mondiale spinge ingegneri e matematici a progettare sistemi di cifratura
    di complessità mai vista prima.
  </p>
  <p>
    La rottura di <em>Enigma</em> da parte di Alan Turing a Bletchley Park non è solo una
    vittoria militare — è la nascita dell'informatica moderna. Da quel momento, crittografia
    e matematica diventano inseparabili.
  </p>
</div>

<!-- CARD 2 — Timeline -->
<div class="card">
  <div class="card-tag">MODULE_02.timeline</div>
  <p class="sezione-label">> cronologia</p>
  <h3>Tappe Fondamentali</h3>

  <div class="timeline">
    <div class="timeline-item">
      <div class="timeline-sx">
        <div class="timeline-anno">1918</div>
        <div class="timeline-dot"></div>
        <div class="timeline-linea"></div>
      </div>
      <div class="timeline-dx">
        <div class="timeline-titolo">Macchina Enigma</div>
        <div class="timeline-testo">Arthur Scherbius brevetta la macchina Enigma. Adottata dalla Wehrmacht, cifra i messaggi con rotori intercambiabili che cambiano la sostituzione a ogni tasto premuto.</div>
      </div>
    </div>
    <div class="timeline-item">
      <div class="timeline-sx">
        <div class="timeline-anno">1943</div>
        <div class="timeline-dot"></div>
        <div class="timeline-linea"></div>
      </div>
      <div class="timeline-dx">
        <div class="timeline-titolo">Bletchley Park & Turing</div>
        <div class="timeline-testo">Alan Turing e il team di Bletchley Park violano sistematicamente Enigma con la Bombe elettromeccanica, accorciando la guerra di anni e salvando milioni di vite.</div>
      </div>
    </div>
    <div class="timeline-item">
      <div class="timeline-sx">
        <div class="timeline-anno">1949</div>
        <div class="timeline-dot"></div>
        <div class="timeline-linea"></div>
      </div>
      <div class="timeline-dx">
        <div class="timeline-titolo">Shannon e la Teoria dell'Informazione</div>
        <div class="timeline-testo">Claude Shannon pubblica "Communication Theory of Secrecy Systems", fondando la crittografia matematica moderna. Definisce concetti come sicurezza perfetta e diffusione/confusione.</div>
      </div>
    </div>
    <div class="timeline-item">
      <div class="timeline-sx">
        <div class="timeline-anno">1976</div>
        <div class="timeline-dot"></div>
        <div class="timeline-linea"></div>
      </div>
      <div class="timeline-dx">
        <div class="timeline-titolo">Diffie-Hellman — La Svolta</div>
        <div class="timeline-testo">Whitfield Diffie e Martin Hellman pubblicano "New Directions in Cryptography", introducendo il concetto rivoluzionario di crittografia a chiave pubblica. Per la prima volta, due sconosciuti possono comunicare in modo sicuro senza scambiarsi preventivamente una chiave segreta.</div>
      </div>
    </div>
    <div class="timeline-item">
      <div class="timeline-sx">
        <div class="timeline-anno">1977</div>
        <div class="timeline-dot"></div>
        <div class="timeline-linea"></div>
      </div>
      <div class="timeline-dx">
        <div class="timeline-titolo">RSA</div>
        <div class="timeline-testo">Rivest, Shamir e Adleman inventano RSA, il primo algoritmo pratico a chiave pubblica. Si basa sulla difficoltà computazionale di fattorizzare numeri interi molto grandi.</div>
      </div>
    </div>
    <div class="timeline-item">
      <div class="timeline-sx">
        <div class="timeline-anno">2001</div>
        <div class="timeline-dot"></div>
        <div class="timeline-linea"></div>
      </div>
      <div class="timeline-dx">
        <div class="timeline-titolo">Standard AES</div>
        <div class="timeline-testo">Il NIST adotta AES (Advanced Encryption Standard), sviluppato dai belgi Daemen e Rijmen, come standard crittografico mondiale. Ancora oggi protegge la maggior parte delle comunicazioni digitali.</div>
      </div>
    </div>
  </div>
</div>

<!-- CARD 3 — Crittografia simmetrica -->
<div class="card">
  <div class="card-tag">MODULE_03.symmetric</div>
  <p class="sezione-label">> crittografia simmetrica</p>
  <h3>Una Chiave Per Tutti e Due</h3>
  <p>
    Nella crittografia simmetrica mittente e destinatario usano la <em>stessa chiave segreta</em>
    sia per cifrare che per decifrare. È veloce ed efficiente, ma richiede uno scambio sicuro
    della chiave — il problema storico che per secoli ha limitato la crittografia.
  </p>

  <div class="terminal-box">
    <div class="terminal-header">
      <div class="terminal-dot r"></div>
      <div class="terminal-dot y"></div>
      <div class="terminal-dot g"></div>
      <span class="terminal-title">aes-256-cbc — esempio di cifratura simmetrica</span>
    </div>
    <div class="terminal-body">
      <div class="terminal-riga">
        <span class="terminal-prompt">plaintext  $</span>
        <span class="terminal-testo chiaro">Messaggio segreto</span>
      </div>
      <div class="terminal-riga">
        <span class="terminal-prompt">key        $</span>
        <span class="terminal-testo chiave">a3f8c2d1e9b047650123456789abcdef</span>
      </div>
      <div class="terminal-sep"></div>
      <div class="terminal-riga">
        <span class="terminal-prompt">ciphertext $</span>
        <span class="terminal-testo cifrato">8f3a2c1b9d4e7f05a6b8c3d2e1f0a9b8</span>
      </div>
    </div>
  </div>

  <div class="divisore-card"></div>
  <p class="sezione-label" style="margin-bottom:0.6rem">> algoritmi principali</p>
  <div class="concetti-grid">
    <div class="concetto-box">
      <div class="concetto-icon">������</div>
      <div class="concetto-tipo">Simmetrico · Blocco</div>
      <div class="concetto-nome">DES / 3DES</div>
      <div class="concetto-desc">Data Encryption Standard, adottato dal NIST nel 1977. Chiave da 56 bit, oggi considerato insicuro. Il 3DES applica DES tre volte per aumentarne la resistenza.</div>
    </div>
    <div class="concetto-box">
      <div class="concetto-icon">������️</div>
      <div class="concetto-tipo">Simmetrico · Blocco</div>
      <div class="concetto-nome">AES</div>
      <div class="concetto-desc">Advanced Encryption Standard, standard mondiale dal 2001. Chiavi da 128, 192 o 256 bit. Utilizzato ovunque: HTTPS, WiFi, disco cifrato, messaggistica.</div>
    </div>
    <div class="concetto-box">
      <div class="concetto-icon">⚡</div>
      <div class="concetto-tipo">Simmetrico · Stream</div>
      <div class="concetto-nome">ChaCha20</div>
      <div class="concetto-desc">Cifrario a flusso moderno progettato da Daniel Bernstein. Più veloce di AES su hardware senza istruzioni dedicate. Usato in TLS 1.3 e WireGuard.</div>
    </div>
  </div>
</div>

<!-- CARD 4 — Crittografia asimmetrica -->
<div class="card">
  <div class="card-tag">MODULE_04.asymmetric</div>
  <p class="sezione-label">> crittografia asimmetrica</p>
  <h3>Chiave Pubblica, Chiave Privata</h3>
  <p>
    La crittografia asimmetrica rivoluziona tutto: ogni utente possiede una <em>coppia di chiavi</em>.
    La chiave pubblica è condivisibile liberamente e serve a cifrare. La chiave privata, nota
    solo al proprietario, serve a decifrare. Il problema dello scambio sicuro è risolto per sempre.
  </p>

  <div class="terminal-box">
    <div class="terminal-header">
      <div class="terminal-dot r"></div>
      <div class="terminal-dot y"></div>
      <div class="terminal-dot g"></div>
      <span class="terminal-title">rsa-2048 — schema chiave pubblica/privata</span>
    </div>
    <div class="terminal-body">
      <div class="terminal-riga">
        <span class="terminal-prompt">pub_key    $</span>
        <span class="terminal-testo chiave" style="word-break:break-all;font-size:0.72rem">-----BEGIN PUBLIC KEY----- MIIBIjANBgkqh... -----END PUBLIC KEY-----</span>
      </div>
      <div class="terminal-sep"></div>
      <div class="terminal-riga">
        <span class="terminal-prompt">plaintext  $</span>
        <span class="terminal-testo chiaro">Ciao, mondo</span>
      </div>
      <div class="terminal-riga">
        <span class="terminal-prompt">encrypted  $</span>
        <span class="terminal-testo cifrato" style="font-size:0.72rem;word-break:break-all">7f3a9c2b1e8d4f06a5b7c4d3e2f1a0b9c8d7e6f5...</span>
      </div>
      <div class="terminal-sep"></div>
      <div class="terminal-riga">
        <span class="terminal-prompt">priv_key   $</span>
        <span class="terminal-testo" style="color:#ff6b6b;font-size:0.72rem">-----BEGIN PRIVATE KEY----- [SEGRETO] -----END PRIVATE KEY-----</span>
      </div>
      <div class="terminal-riga">
        <span class="terminal-prompt">decrypted  $</span>
        <span class="terminal-testo chiaro">Ciao, mondo ✓</span>
      </div>
    </div>
  </div>

  <div class="divisore-card"></div>
  <p class="sezione-label" style="margin-bottom:0.6rem">> algoritmi principali</p>
  <div class="concetti-grid">
    <div class="concetto-box ciano">
      <div class="concetto-icon">������</div>
      <div class="concetto-tipo">Asimmetrico</div>
      <div class="concetto-nome">RSA</div>
      <div class="concetto-desc">Basato sulla difficoltà di fattorizzare il prodotto di due numeri primi enormi. Chiavi da 2048–4096 bit. Standard per firme digitali e certificati SSL/TLS.</div>
    </div>
    <div class="concetto-box ciano">
      <div class="concetto-icon">������</div>
      <div class="concetto-tipo">Asimmetrico</div>
      <div class="concetto-nome">ECC</div>
      <div class="concetto-desc">Elliptic Curve Cryptography. Stessa sicurezza di RSA con chiavi molto più corte (256 bit ≈ RSA 3072 bit). Usato nelle criptovalute e in TLS moderno.</div>
    </div>
    <div class="concetto-box ciano">
      <div class="concetto-icon">������</div>
      <div class="concetto-tipo">Scambio Chiavi</div>
      <div class="concetto-nome">Diffie-Hellman</div>
      <div class="concetto-desc">Permette a due parti di concordare una chiave segreta su un canale pubblico. Alla base di HTTPS, SSH e praticamente ogni protocollo sicuro moderno.</div>
    </div>
  </div>
</div>

<!-- CARD 5 — Hash & Firme -->
<div class="card">
  <div class="card-tag">MODULE_05.hash_sign</div>
  <p class="sezione-label">> funzioni hash e firme digitali</p>
  <h3>Integrità e Autenticità</h3>
  <p>
    Oltre a cifrare, la crittografia moderna garantisce che un messaggio non sia stato
    alterato (<em>integrità</em>) e che provenga davvero dal mittente dichiarato (<em>autenticità</em>).
    Questi obiettivi si raggiungono tramite funzioni hash crittografiche e firme digitali.
  </p>

  <div class="terminal-box">
    <div class="terminal-header">
      <div class="terminal-dot r"></div>
      <div class="terminal-dot y"></div>
      <div class="terminal-dot g"></div>
      <span class="terminal-title">sha256 — funzione hash a senso unico</span>
    </div>
    <div class="terminal-body">
      <div class="terminal-riga">
        <span class="terminal-prompt">input  $</span>
        <span class="terminal-testo chiaro">Messaggio originale</span>
      </div>
      <div class="terminal-riga">
        <span class="terminal-prompt">hash   $</span>
        <span class="terminal-testo hash" style="font-size:0.72rem;word-break:break-all">a3f8c2d1e9b04765012abc3456789def0123456789abcdef0123456789abcdef</span>
      </div>
      <div class="terminal-sep"></div>
      <div class="terminal-riga">
        <span class="terminal-prompt">input  $</span>
        <span class="terminal-testo chiaro">Messaggio originale<span style="color:var(--rosso-err)">!</span></span>
      </div>
      <div class="terminal-riga">
        <span class="terminal-prompt">hash   $</span>
        <span class="terminal-testo hash" style="font-size:0.72rem;word-break:break-all;color:var(--rosso-err)">ff1a3c9b7d2e40820dead3456beef012abcdef0123456789abcdef0123456789</span>
      </div>
    </div>
  </div>

  <div class="divisore-card"></div>

  <div class="confronto">
    <div class="confronto-col simm">
      <div class="confronto-titolo">// Funzioni Hash</div>
      <ul class="confronto-lista">
        <li>Output lunghezza fissa</li>
        <li>Operazione a senso unico</li>
        <li>Minima modifica → hash totalmente diverso</li>
        <li>Esempi: MD5, SHA-1, SHA-256, SHA-3</li>
        <li>Usi: password, integrità file, blockchain</li>
      </ul>
    </div>
    <div class="confronto-col asimm">
      <div class="confronto-titolo">// Firme Digitali</div>
      <ul class="confronto-lista">
        <li>Hash del messaggio cifrato con chiave privata</li>
        <li>Verificabile da chiunque con la chiave pubblica</li>
        <li>Garantisce autenticità e non ripudio</li>
        <li>Esempi: RSA-PSS, ECDSA, EdDSA</li>
        <li>Usi: certificati SSL, email, codice firmato</li>
      </ul>
    </div>
  </div>
</div>

<!-- NAVIGAZIONE -->
<div class="nav-tappo">
  <a href="Cifrario3.php" class="btn-tappa avanti">Gioca</a>
</div>

</body>
</html>