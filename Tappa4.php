<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Antica - Crittografia Simmetrica Moderna</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Barlow+Condensed:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
  :root {
    --arancio:        #ff6b00;
    --arancio-chiaro: #ff9240;
    --arancio-dim:    rgba(255, 107, 0, 0.12);
    --arancio-bordo:  rgba(255, 107, 0, 0.25);
    --giallo:         #ffd060;
    --bianco:         #f0ece4;
    --grigio-chiaro:  #a8a099;
    --grigio-medio:   #3a3530;
    --grigio-scuro:   #1e1b17;
    --nero:           #111009;
    --nero-card:      #161410;
    --rosso-bit:      #ff3a3a;
    --verde-bit:      #44ff88;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background-color: var(--nero);
    background-image:
      radial-gradient(ellipse at 0% 50%, rgba(255,107,0,0.07) 0%, transparent 55%),
      radial-gradient(ellipse at 100% 0%, rgba(255,107,0,0.05) 0%, transparent 45%);
    color: var(--bianco);
    font-family: 'Space Grotesk', sans-serif;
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
    background-image:
      linear-gradient(rgba(255,107,0,0.03) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,107,0,0.03) 1px, transparent 1px);
    background-size: 48px 48px;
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
    padding: 0.85rem 2.5rem;
    background: rgba(10, 9, 7, 0.93);
    border-bottom: 1px solid var(--arancio-bordo);
    backdrop-filter: blur(14px);
    animation: fadeDown 0.6s ease both;
  }

  .nav-logo {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 1.1rem;
    font-weight: 800;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--arancio);
  }

  .nav-links { display: flex; gap: 0.3rem; }

  .nav-links a {
    text-decoration: none;
    color: var(--grigio-chiaro);
    font-size: 0.68rem;
    font-weight: 600;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    padding: 0.4rem 0.85rem;
    border-radius: 2px;
    border: 1px solid transparent;
    transition: all 0.2s;
    font-family: 'Space Mono', monospace;
  }

  .nav-links a:hover {
    color: var(--arancio-chiaro);
    border-color: var(--arancio-bordo);
    background: var(--arancio-dim);
  }

  .nav-links a.active {
    color: var(--arancio-chiaro);
    border-color: rgba(255,107,0,0.4);
    background: var(--arancio-dim);
  }

  /* ── Header ── */
  header {
    text-align: center;
    margin-top: 7rem;
    margin-bottom: 3.2rem;
    animation: fadeDown 0.8s ease 0.2s both;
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
    gap: 0.18rem;
    text-decoration: none;
    padding: 0.45rem 0.65rem;
    border-radius: 2px;
    border: 1px solid transparent;
    transition: all 0.2s ease;
  }

  .bc-item:hover {
    border-color: var(--arancio-bordo);
    background: var(--arancio-dim);
  }

  .bc-item.active {
    border-color: rgba(255,107,0,0.45);
    background: rgba(255,107,0,0.1);
  }

  /* numeri romani in Barlow Condensed — coerente col titolo e nav-logo */
  .bc-num {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 1rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    line-height: 1;
    text-transform: uppercase;
    color: var(--arancio);
    opacity: 0.28;
    transition: opacity 0.2s;
  }

  .bc-item.active .bc-num {
    opacity: 1;
  }

  .bc-item:hover .bc-num {
    opacity: 0.8;
  }

  .bc-label {
    font-family: 'Space Mono', monospace;
    font-size: 0.46rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--grigio-chiaro);
    opacity: 0.35;
    transition: opacity 0.2s;
  }

  .bc-item.active .bc-label {
    opacity: 0.85;
    color: var(--arancio-chiaro);
  }

  .bc-item:hover .bc-label {
    opacity: 0.65;
  }

  /* separatore — lineetta arancio coerente con .divisore-card */
  .bc-sep {
    width: 14px;
    height: 1px;
    background: var(--arancio);
    opacity: 0.18;
    margin: 0 0.05rem;
    flex-shrink: 0;
    align-self: center;
    margin-bottom: 0.9rem; /* allineato alla riga dei numeri */
  }

  .numero-tappa {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: clamp(6rem, 18vw, 11rem);
    font-weight: 800;
    line-height: 0.85;
    letter-spacing: -0.02em;
    color: transparent;
    -webkit-text-stroke: 1px rgba(255,107,0,0.2);
    user-select: none;
    margin-bottom: -1rem;
  }

  h1 {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: clamp(1.8rem, 5vw, 3.2rem);
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    line-height: 1.1;
    color: var(--bianco);
    margin-bottom: 0.5rem;
  }

  h1 span { color: var(--arancio); }

  .sottotitolo {
    font-family: 'Space Mono', monospace;
    color: var(--grigio-chiaro);
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    opacity: 0.7;
  }

  .divisore {
    width: 60px;
    height: 3px;
    background: var(--arancio);
    margin: 1rem auto;
    border-radius: 2px;
  }

  /* ── Card ── */
  .card {
    background: var(--nero-card);
    border: 1px solid rgba(255,107,0,0.15);
    border-left: 3px solid var(--arancio);
    border-radius: 2px;
    padding: 2rem 2.2rem;
    width: 100%;
    max-width: 780px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.7);
    animation: fadeUp 0.8s ease 0.3s both;
    position: relative;
    margin-bottom: 1.6rem;
  }

  .card-num {
    position: absolute;
    top: 1.5rem; right: 1.8rem;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 3.5rem;
    font-weight: 800;
    color: rgba(255,107,0,0.06);
    line-height: 1;
    user-select: none;
  }

  .sezione-label {
    font-family: 'Space Mono', monospace;
    font-size: 0.6rem;
    letter-spacing: 0.22em;
    color: var(--arancio);
    text-transform: uppercase;
    margin-bottom: 0.7rem;
    opacity: 0.8;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .sezione-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--arancio-bordo);
    max-width: 80px;
  }

  .card h3 {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 1.5rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--bianco);
    margin-bottom: 1rem;
  }

  .card p {
    font-size: 0.93rem;
    font-weight: 400;
    line-height: 1.85;
    color: var(--grigio-chiaro);
    margin-bottom: 0.85rem;
  }

  .card p em { color: var(--arancio-chiaro); font-style: normal; font-weight: 500; }
  .card p:last-child { margin-bottom: 0; }

  .divisore-card {
    width: 100%;
    height: 1px;
    background: rgba(255,107,0,0.1);
    margin: 1.5rem 0;
  }

  /* ── Block cipher visual ── */
  .block-visual {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    justify-content: center;
    margin: 1.4rem 0;
    flex-wrap: wrap;
  }

  .block {
    background: rgba(0,0,0,0.5);
    border: 1px solid var(--arancio-bordo);
    border-radius: 2px;
    padding: 0.6rem 0.8rem;
    text-align: center;
    min-width: 80px;
  }

  .block.chiave { border-color: rgba(255,208,96,0.3); }
  .block.output { border-color: rgba(255,107,0,0.5); background: var(--arancio-dim); }

  .block-label {
    font-family: 'Space Mono', monospace;
    font-size: 0.52rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--grigio-chiaro);
    opacity: 0.6;
    margin-bottom: 0.3rem;
  }

  .block-val {
    font-family: 'Space Mono', monospace;
    font-size: 0.75rem;
    letter-spacing: 0.08em;
    line-height: 1.3;
    word-break: break-all;
  }

  .block .block-val        { color: var(--bianco); }
  .block.chiave .block-val { color: var(--giallo); }
  .block.output .block-val { color: var(--arancio-chiaro); }

  .arrow {
    font-size: 1.1rem;
    color: var(--arancio);
    opacity: 0.5;
    flex-shrink: 0;
  }

  .cipher-box {
    background: var(--arancio);
    border-radius: 2px;
    padding: 0.7rem 1rem;
    text-align: center;
    flex-shrink: 0;
  }

  .cipher-box-label {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--nero);
  }

  /* ── Griglia algoritmi ── */
  .algo-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1px;
    background: rgba(255,107,0,0.1);
    border: 1px solid rgba(255,107,0,0.1);
    border-radius: 2px;
    overflow: hidden;
    margin-top: 1.2rem;
  }

  .algo-box {
    background: var(--nero-card);
    padding: 1.2rem 1.3rem;
    transition: background 0.2s;
    position: relative;
  }

  .algo-box:hover { background: rgba(255,107,0,0.06); }

  .algo-status {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-family: 'Space Mono', monospace;
    font-size: 0.52rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    margin-bottom: 0.5rem;
  }

  .status-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
  }

  .status-dot.secure { background: var(--verde-bit); box-shadow: 0 0 6px rgba(68,255,136,0.5); }
  .status-dot.legacy { background: var(--giallo);    box-shadow: 0 0 6px rgba(255,208,96,0.5); }
  .status-dot.broken { background: var(--rosso-bit); box-shadow: 0 0 6px rgba(255,58,58,0.5);  }

  .algo-status.secure { color: var(--verde-bit); }
  .algo-status.legacy { color: var(--giallo); }
  .algo-status.broken { color: var(--rosso-bit); }

  .algo-nome {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 1.1rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--bianco);
    margin-bottom: 0.3rem;
  }

  .algo-specs {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 0.5rem;
  }

  .spec-tag {
    font-family: 'Space Mono', monospace;
    font-size: 0.58rem;
    letter-spacing: 0.08em;
    color: var(--arancio-chiaro);
    background: var(--arancio-dim);
    border: 1px solid var(--arancio-bordo);
    border-radius: 2px;
    padding: 0.15rem 0.4rem;
  }

  .algo-desc {
    font-size: 0.82rem;
    font-weight: 400;
    color: var(--grigio-chiaro);
    line-height: 1.55;
    opacity: 0.85;
  }

  /* ── Modalità operative ── */
  .modi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-top: 1.2rem;
  }

  .modo-box {
    border: 1px solid rgba(255,107,0,0.15);
    border-radius: 2px;
    padding: 1.1rem 1.2rem;
    background: rgba(0,0,0,0.3);
    transition: all 0.2s;
    position: relative;
    overflow: hidden;
  }

  .modo-box::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 2px;
    background: var(--arancio);
    opacity: 0;
    transition: opacity 0.2s;
  }

  .modo-box:hover { background: var(--arancio-dim); }
  .modo-box:hover::before { opacity: 1; }

  .modo-sigla {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 1.3rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--arancio);
    margin-bottom: 0.15rem;
  }

  .modo-nome {
    font-family: 'Space Mono', monospace;
    font-size: 0.58rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--grigio-chiaro);
    opacity: 0.6;
    margin-bottom: 0.5rem;
  }

  .modo-desc {
    font-size: 0.82rem;
    color: var(--grigio-chiaro);
    line-height: 1.5;
  }

  /* ── Round visual ── */
  .round-visual {
    margin-top: 1.2rem;
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
  }

  .round-row {
    display: flex;
    align-items: center;
    gap: 0.6rem;
  }

  .round-label {
    font-family: 'Space Mono', monospace;
    font-size: 0.6rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--grigio-chiaro);
    opacity: 0.5;
    min-width: 58px;
    text-align: right;
  }

  .round-bar-wrap {
    flex: 1;
    height: 24px;
    background: rgba(0,0,0,0.4);
    border: 1px solid rgba(255,107,0,0.1);
    border-radius: 2px;
    overflow: hidden;
    position: relative;
  }

  .round-bar {
    height: 100%;
    background: linear-gradient(90deg, var(--arancio), var(--arancio-chiaro));
    display: flex;
    align-items: center;
    padding: 0 0.5rem;
    transition: width 0.8s cubic-bezier(0.4,0,0.2,1);
  }

  .round-bar-text {
    font-family: 'Space Mono', monospace;
    font-size: 0.58rem;
    letter-spacing: 0.08em;
    color: var(--nero);
    font-weight: 700;
    white-space: nowrap;
  }

  .round-info {
    font-family: 'Space Mono', monospace;
    font-size: 0.6rem;
    color: var(--grigio-chiaro);
    opacity: 0.5;
    min-width: 40px;
    text-align: right;
  }

  /* ── Tabella confronto ── */
  .table-wrap {
    margin-top: 1.2rem;
    border: 1px solid rgba(255,107,0,0.15);
    border-radius: 2px;
    overflow: hidden;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.82rem;
  }

  thead tr {
    background: rgba(255,107,0,0.1);
    border-bottom: 1px solid var(--arancio-bordo);
  }

  thead th {
    font-family: 'Space Mono', monospace;
    font-size: 0.58rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--arancio-chiaro);
    padding: 0.65rem 1rem;
    text-align: left;
    font-weight: 400;
  }

  tbody tr {
    border-bottom: 1px solid rgba(255,107,0,0.07);
    transition: background 0.15s;
  }

  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: rgba(255,107,0,0.04); }

  tbody td {
    padding: 0.6rem 1rem;
    color: var(--grigio-chiaro);
    font-weight: 400;
  }

  tbody td:first-child {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--bianco);
    letter-spacing: 0.05em;
  }

  .badge {
    display: inline-block;
    font-family: 'Space Mono', monospace;
    font-size: 0.58rem;
    padding: 0.15rem 0.45rem;
    border-radius: 2px;
    letter-spacing: 0.08em;
    text-transform: uppercase;
  }

  .badge.ok   { background: rgba(68,255,136,0.12);  color: var(--verde-bit); border: 1px solid rgba(68,255,136,0.25); }
  .badge.warn { background: rgba(255,208,96,0.12);   color: var(--giallo);    border: 1px solid rgba(255,208,96,0.25); }
  .badge.err  { background: rgba(255,58,58,0.12);    color: var(--rosso-bit); border: 1px solid rgba(255,58,58,0.25);  }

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
    font-family: 'Space Mono', monospace;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-decoration: none;
    text-transform: uppercase;
    border-radius: 2px;
    transition: all 0.2s;
  }

  .btn-tappa.indietro {
    color: var(--grigio-chiaro);
    border: 1px solid rgba(255,107,0,0.2);
    background: transparent;
  }

  .btn-tappa.indietro:hover {
    color: var(--arancio-chiaro);
    border-color: var(--arancio-bordo);
    background: var(--arancio-dim);
    transform: translateX(-2px);
  }

  .btn-tappa.avanti {
    color: var(--nero);
    background: var(--arancio);
    border: 1px solid transparent;
    box-shadow: 0 4px 20px rgba(255,107,0,0.3);
  }

  .btn-tappa.avanti:hover {
    background: var(--arancio-chiaro);
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(255,107,0,0.5);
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

  /* ── Responsive ── */
  @media (max-width: 520px) {
    .bc-label { display: none; }
    .bc-item  { padding: 0.4rem 0.45rem; }
    .bc-num   { font-size: 0.88rem; }
  }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="topnav">
  <div class="nav-logo">CRITTOGRAFIA MODERNA</div>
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
    <a href="Tappa3.php" class="bc-item">
      <span class="bc-num">III</span>
      <span class="bc-label">Moderna</span>
    </a>
    <span class="bc-sep"></span>
    <a href="Tappa4.php" class="bc-item active" aria-current="page">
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

  <h1>Crittografia <span>Simmetrica</span> Moderna</h1>
  <div class="divisore"></div>
</header>

<!-- CARD 1 — Intro -->
<div class="card">
  <div class="card-num">01</div>
  <p class="sezione-label">Panoramica</p>
  <h3>Una Chiave, Due Operazioni</h3>
  <p>
    La crittografia simmetrica moderna usa la <em>stessa chiave segreta</em> per cifrare e
    decifrare. A differenza dei cifrari storici basati su sostituzioni, gli algoritmi odierni
    trasformano i dati attraverso molteplici <em>round di operazioni matematiche</em> — confusione,
    diffusione, permutazione — rendendo ogni attacco computazionalmente proibitivo.
  </p>
  <p>
    Due famiglie dominano il panorama: i <em>cifrari a blocchi</em>, che elaborano dati
    in chunk di dimensione fissa, e i <em>cifrari a flusso</em>, che generano un keystream
    pseudocasuale da combinare con il testo in chiaro bit a bit.
  </p>

  <div class="block-visual">
    <div class="block">
      <div class="block-label">Plaintext</div>
      <div class="block-val">48 65 6C 6C 6F</div>
    </div>
    <div class="arrow">+</div>
    <div class="block chiave">
      <div class="block-label">Key</div>
      <div class="block-val">256-bit</div>
    </div>
    <div class="arrow">→</div>
    <div class="cipher-box">
      <div class="cipher-box-label">AES<br>Engine</div>
    </div>
    <div class="arrow">→</div>
    <div class="block output">
      <div class="block-label">Ciphertext</div>
      <div class="block-val">8F 3A C2 D1 E9</div>
    </div>
  </div>
</div>

<!-- CARD 2 — Cifrari a blocchi -->
<div class="card">
  <div class="card-num">02</div>
  <p class="sezione-label">Block Ciphers</p>
  <h3>Cifrari a Blocchi</h3>
  <p>
    Un cifrario a blocchi divide il messaggio in segmenti di lunghezza fissa (tipicamente
    128 bit) e li cifra uno alla volta attraverso una serie di <em>round</em>. Ogni round
    applica operazioni di sostituzione (S-box) e permutazione (P-box) mescolando i bit
    in modo controllato dalla chiave.
  </p>

  <p class="sezione-label" style="margin-top:1rem">Round AES-128 — complessità per numero di round</p>
  <div class="round-visual">
    <div class="round-row">
      <span class="round-label">DES</span>
      <div class="round-bar-wrap">
        <div class="round-bar" style="width:60%"><span class="round-bar-text">16 round · 56-bit key</span></div>
      </div>
      <span class="round-info" style="color:var(--rosso-bit)">⚠ broken</span>
    </div>
    <div class="round-row">
      <span class="round-label">3DES</span>
      <div class="round-bar-wrap">
        <div class="round-bar" style="width:72%; background: linear-gradient(90deg, var(--giallo), #ffa030)"><span class="round-bar-text">48 round · 112-bit key</span></div>
      </div>
      <span class="round-info" style="color:var(--giallo)">legacy</span>
    </div>
    <div class="round-row">
      <span class="round-label">AES-128</span>
      <div class="round-bar-wrap">
        <div class="round-bar" style="width:85%"><span class="round-bar-text">10 round · 128-bit key</span></div>
      </div>
      <span class="round-info" style="color:var(--verde-bit)">✓ secure</span>
    </div>
    <div class="round-row">
      <span class="round-label">AES-256</span>
      <div class="round-bar-wrap">
        <div class="round-bar" style="width:100%"><span class="round-bar-text">14 round · 256-bit key</span></div>
      </div>
      <span class="round-info" style="color:var(--verde-bit)">✓ secure</span>
    </div>
  </div>

  <div class="divisore-card"></div>

  <p class="sezione-label">Algoritmi principali</p>
  <div class="algo-grid">
    <div class="algo-box">
      <div class="algo-status broken"><div class="status-dot broken"></div>Compromesso</div>
      <div class="algo-nome">DES</div>
      <div class="algo-specs">
        <span class="spec-tag">56-bit</span>
        <span class="spec-tag">64-bit block</span>
        <span class="spec-tag">1977</span>
      </div>
      <div class="algo-desc">Data Encryption Standard. Standard USA per vent'anni, oggi violabile con attacchi brute-force in poche ore grazie a hardware moderno.</div>
    </div>
    <div class="algo-box">
      <div class="algo-status legacy"><div class="status-dot legacy"></div>Legacy</div>
      <div class="algo-nome">3DES</div>
      <div class="algo-specs">
        <span class="spec-tag">112-bit</span>
        <span class="spec-tag">64-bit block</span>
        <span class="spec-tag">1998</span>
      </div>
      <div class="algo-desc">Triple DES: applica DES tre volte con chiavi diverse. Più sicuro ma lento. Deprecato dal NIST nel 2023, ancora diffuso in ambito bancario legacy.</div>
    </div>
    <div class="algo-box">
      <div class="algo-status secure"><div class="status-dot secure"></div>Sicuro</div>
      <div class="algo-nome">AES</div>
      <div class="algo-specs">
        <span class="spec-tag">128/192/256-bit</span>
        <span class="spec-tag">128-bit block</span>
        <span class="spec-tag">2001</span>
      </div>
      <div class="algo-desc">Advanced Encryption Standard. Standard mondiale, accelerato via hardware (AES-NI). Usato in HTTPS, WiFi WPA2/3, dischi cifrati, VPN e sistemi militari.</div>
    </div>
    <div class="algo-box">
      <div class="algo-status secure"><div class="status-dot secure"></div>Sicuro</div>
      <div class="algo-nome">Blowfish</div>
      <div class="algo-specs">
        <span class="spec-tag">32–448-bit</span>
        <span class="spec-tag">64-bit block</span>
        <span class="spec-tag">1993</span>
      </div>
      <div class="algo-desc">Progettato da Bruce Schneier, è veloce su CPU a 32-bit e dominio pubblico. Ancora usato in bcrypt per l'hashing delle password.</div>
    </div>
  </div>
</div>

<!-- CARD 3 — Cifrari a flusso -->
<div class="card">
  <div class="card-num">03</div>
  <p class="sezione-label">Stream Ciphers</p>
  <h3>Cifrari a Flusso</h3>
  <p>
    Un cifrario a flusso genera un <em>keystream</em> — una sequenza pseudocasuale di bit —
    derivata dalla chiave, e la combina con il plaintext tramite XOR bit a bit. Il risultato
    è estremamente veloce su hardware senza istruzioni AES dedicate, ideale per dispositivi
    embedded e comunicazioni in tempo reale.
  </p>
  <p>
    La sicurezza dipende interamente dalla <em>qualità del generatore pseudocasuale</em>:
    riutilizzare lo stesso keystream con due messaggi diversi (two-time pad) è catastrofico
    e rivela immediatamente la differenza XOR dei plaintexts.
  </p>

  <div class="algo-grid" style="margin-top:1.2rem">
    <div class="algo-box">
      <div class="algo-status legacy"><div class="status-dot legacy"></div>Deprecato</div>
      <div class="algo-nome">RC4</div>
      <div class="algo-specs">
        <span class="spec-tag">40–2048-bit</span>
        <span class="spec-tag">Stream</span>
        <span class="spec-tag">1987</span>
      </div>
      <div class="algo-desc">Creato da Ron Rivest, usato per anni in SSL e WEP. Vulnerabilità nel keystream iniziale lo hanno reso obsoleto: proibito in TLS dal 2015.</div>
    </div>
    <div class="algo-box">
      <div class="algo-status secure"><div class="status-dot secure"></div>Sicuro</div>
      <div class="algo-nome">Salsa20</div>
      <div class="algo-specs">
        <span class="spec-tag">128/256-bit</span>
        <span class="spec-tag">Stream</span>
        <span class="spec-tag">2005</span>
      </div>
      <div class="algo-desc">Progettato da Daniel Bernstein. Basato su operazioni ARX (add-rotate-XOR), senza S-box. Estremamente veloce e resistente agli attacchi timing.</div>
    </div>
    <div class="algo-box">
      <div class="algo-status secure"><div class="status-dot secure"></div>Sicuro</div>
      <div class="algo-nome">ChaCha20</div>
      <div class="algo-specs">
        <span class="spec-tag">256-bit</span>
        <span class="spec-tag">Stream</span>
        <span class="spec-tag">2008</span>
      </div>
      <div class="algo-desc">Variante di Salsa20 con migliore diffusione. Adottato da Google in TLS, usato in WireGuard e QUIC. La scelta moderna quando AES-NI non è disponibile.</div>
    </div>
  </div>
</div>

<!-- CARD 4 — Modalità operative -->
<div class="card">
  <div class="card-num">04</div>
  <p class="sezione-label">Modes of Operation</p>
  <h3>Modalità Operative</h3>
  <p>
    Un cifrario a blocchi da solo può cifrare solo un blocco alla volta. Le <em>modalità operative</em>
    definiscono come applicarlo a messaggi di lunghezza arbitraria, determinando sicurezza,
    parallelizzabilità e resistenza agli attacchi. La scelta della modalità è critica quanto
    quella dell'algoritmo.
  </p>

  <div class="modi-grid">
    <div class="modo-box">
      <div class="modo-sigla">ECB</div>
      <div class="modo-nome">Electronic Codebook</div>
      <div class="modo-desc">Ogni blocco cifrato indipendentemente. Blocchi identici producono ciphertext identico — rivela pattern nel messaggio. Da non usare mai.</div>
    </div>
    <div class="modo-box">
      <div class="modo-sigla">CBC</div>
      <div class="modo-nome">Cipher Block Chaining</div>
      <div class="modo-desc">Ogni blocco XOR-ato con il ciphertext precedente prima di cifrare. Richiede IV casuale. Sequenziale, non parallelizzabile. Standard storico per SSL.</div>
    </div>
    <div class="modo-box">
      <div class="modo-sigla">CTR</div>
      <div class="modo-nome">Counter Mode</div>
      <div class="modo-desc">Cifra un contatore incrementale e XOR-a il risultato con il plaintext. Parallelizzabile, trasforma il block cipher in stream cipher. Usato in AES-GCM.</div>
    </div>
    <div class="modo-box">
      <div class="modo-sigla">GCM</div>
      <div class="modo-nome">Galois/Counter Mode</div>
      <div class="modo-desc">CTR + autenticazione GHASH. Fornisce sia cifratura che integrità (AEAD). Standard moderno per TLS 1.3, SSH, IPsec. La scelta corretta nel 2024.</div>
    </div>
  </div>
</div>

<!-- CARD 5 — Confronto finale -->
<div class="card">
  <div class="card-num">05</div>
  <p class="sezione-label">Confronto</p>
  <h3>Algoritmi a Confronto</h3>
  <p>Panoramica comparativa degli algoritmi simmetrici moderni per sicurezza, velocità e stato attuale:</p>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Algoritmo</th>
          <th>Tipo</th>
          <th>Chiave</th>
          <th>Velocità</th>
          <th>Stato</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>DES</td>
          <td>Blocco</td>
          <td>56-bit</td>
          <td>Lenta</td>
          <td><span class="badge err">Compromesso</span></td>
        </tr>
        <tr>
          <td>3DES</td>
          <td>Blocco</td>
          <td>112-bit</td>
          <td>Molto lenta</td>
          <td><span class="badge warn">Deprecato</span></td>
        </tr>
        <tr>
          <td>RC4</td>
          <td>Flusso</td>
          <td>40–2048-bit</td>
          <td>Veloce</td>
          <td><span class="badge err">Vietato TLS</span></td>
        </tr>
        <tr>
          <td>AES-128</td>
          <td>Blocco</td>
          <td>128-bit</td>
          <td>Molto veloce</td>
          <td><span class="badge ok">Sicuro</span></td>
        </tr>
        <tr>
          <td>AES-256</td>
          <td>Blocco</td>
          <td>256-bit</td>
          <td>Veloce</td>
          <td><span class="badge ok">Sicuro</span></td>
        </tr>
        <tr>
          <td>ChaCha20</td>
          <td>Flusso</td>
          <td>256-bit</td>
          <td>Molto veloce</td>
          <td><span class="badge ok">Sicuro</span></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- NAVIGAZIONE -->
<div class="nav-tappo">
  <a href="Cifrario4.php" class="btn-tappa avanti">Gioca</a>
</div>

</body>
</html>