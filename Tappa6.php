<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>La Crittografia Oggi</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Anybody:ital,wght@0,100;0,400;0,700;0,900;1,100;1,900&family=IBM+Plex+Mono:ital,wght@0,300;0,400;1,300&display=swap" rel="stylesheet">
<style>
  :root {
    --nero:        #080808;
    --bianco:      #f2f0eb;
    --grigio:      #1a1a1a;
    --grigio-mid:  #2e2e2e;
    --grigio-testo:#888880;
    --electric:    #00ffcc;
    --electric-dim:rgba(0,255,204,0.1);
    --electric-brd:rgba(0,255,204,0.22);
    --giallo:      #f5e642;
    --giallo-dim:  rgba(245,230,66,0.1);
    --rosso:       #ff2d55;
    --rosso-dim:   rgba(255,45,85,0.1);
    --bianco-dim:  rgba(242,240,235,0.06);
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background-color: var(--nero);
    color: var(--bianco);
    font-family: 'Anybody', sans-serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem 1rem 5rem;
    overflow-x: hidden;
  }

  /* ── Rumore di sfondo ── */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.035'/%3E%3C/svg%3E");
    background-size: 200px 200px;
    pointer-events: none;
    z-index: 0;
    opacity: 0.6;
  }

  body > * { position: relative; z-index: 1; }

  /* ── Navbar ── */
  nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 2.5rem;
    height: 52px;
    background: var(--nero);
    border-bottom: 1px solid rgba(255,255,255,0.08);
    animation: fadeDown 0.5s ease both;
  }

  .nav-logo {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1.3rem;
    letter-spacing: 0.18em;
    color: var(--bianco);
  }

  .nav-links { display: flex; gap: 0; }

  .nav-links a {
    text-decoration: none;
    color: var(--grigio-testo);
    font-size: 0.62rem;
    font-weight: 400;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    padding: 0 1rem;
    height: 52px;
    display: flex;
    align-items: center;
    border-left: 1px solid rgba(255,255,255,0.06);
    transition: all 0.2s;
  }

  .nav-links a:hover  { color: var(--bianco); background: var(--bianco-dim); }
  .nav-links a.active { color: var(--electric); background: var(--electric-dim); }

  /* ── Breadcrumb ── */
  .tappa-badge {
    margin-top: 6.8rem;
    margin-bottom: 0.8rem;
    display: flex;
    align-items: center;
    gap: 0;
    font-family: 'IBM Plex Mono', monospace;
    font-size: 0.6rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    animation: fadeDown 0.5s ease 0.1s both;
  }

  .tappa-step {
    padding: 0.25rem 0.6rem;
    border: 1px solid rgba(255,255,255,0.08);
    color: var(--grigio-testo);
    border-right: none;
  }

  .tappa-step:first-child { border-radius: 2px 0 0 2px; }

  .tappa-step.current {
    background: var(--electric);
    color: var(--nero);
    border-color: var(--electric);
    font-weight: 700;
    border-radius: 0 2px 2px 0;
    border-right: 1px solid var(--electric);
  }

  /* ── HERO HEADER — editoriale ── */
  header {
    width: 100%;
    max-width: 900px;
    margin-bottom: 3rem;
    animation: fadeDown 0.7s ease 0.2s both;
    position: relative;
  }

  .hero-overline {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 0.62rem;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: var(--electric);
    margin-bottom: 0.8rem;
    display: flex;
    align-items: center;
    gap: 0.8rem;
  }

  .hero-overline::before {
    content: '';
    display: block;
    width: 32px; height: 1px;
    background: var(--electric);
  }

  h1 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(4rem, 14vw, 9.5rem);
    line-height: 0.88;
    letter-spacing: 0.02em;
    color: var(--bianco);
    margin-bottom: 1.2rem;
  }

  h1 .accent { color: var(--electric); }
  h1 .stroke {
    color: transparent;
    -webkit-text-stroke: 1px rgba(242,240,235,0.25);
  }

  .hero-sotto {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 2rem;
    flex-wrap: wrap;
    padding-top: 1rem;
    border-top: 1px solid rgba(255,255,255,0.1);
  }

  .hero-desc {
    font-size: 0.82rem;
    font-weight: 100;
    line-height: 1.7;
    color: var(--grigio-testo);
    max-width: 480px;
    letter-spacing: 0.02em;
  }

  .hero-stats {
    display: flex;
    gap: 2rem;
    flex-shrink: 0;
  }

  .stat-item { text-align: right; }

  .stat-num {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2.4rem;
    line-height: 1;
    color: var(--bianco);
    letter-spacing: 0.02em;
  }

  .stat-label {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 0.52rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--grigio-testo);
  }

  /* ── LAYOUT GRIGLIA EDITORIALE ── */
  .page {
    width: 100%;
    max-width: 900px;
    display: flex;
    flex-direction: column;
    gap: 1px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.06);
    margin-bottom: 1.6rem;
    animation: fadeUp 0.7s ease 0.3s both;
  }

  .row {
    display: flex;
    gap: 1px;
    background: rgba(255,255,255,0.06);
  }

  .cell {
    background: var(--nero);
    padding: 1.8rem 2rem;
    flex: 1;
  }

  .cell.wide  { flex: 2; }
  .cell.dark  { background: var(--grigio); }
  .cell.electric { background: var(--electric); color: var(--nero); }
  .cell.giallo   { background: var(--giallo);   color: var(--nero); }

  /* ── Tipografia interna ── */
  .cell-tag {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 0.56rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--electric);
    margin-bottom: 0.6rem;
    opacity: 0.75;
  }

  .cell.electric .cell-tag,
  .cell.giallo   .cell-tag { color: rgba(0,0,0,0.5); }

  .cell h2 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(1.5rem, 3vw, 2.2rem);
    letter-spacing: 0.04em;
    line-height: 1.05;
    color: var(--bianco);
    margin-bottom: 0.8rem;
  }

  .cell.electric h2,
  .cell.giallo   h2 { color: var(--nero); }

  .cell h3 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1.2rem;
    letter-spacing: 0.06em;
    color: var(--bianco);
    margin-bottom: 0.5rem;
  }

  .cell.electric h3,
  .cell.giallo   h3 { color: var(--nero); }

  .cell p {
    font-size: 0.82rem;
    font-weight: 100;
    line-height: 1.75;
    color: var(--grigio-testo);
    letter-spacing: 0.01em;
  }

  .cell p em { color: var(--electric); font-style: normal; font-weight: 400; }

  .cell.electric p,
  .cell.giallo   p { color: rgba(0,0,0,0.65); }

  .cell.electric p em,
  .cell.giallo   p em { color: var(--nero); font-weight: 700; }

  /* ── Numero gigante decorativo ── */
  .big-num {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 5rem;
    line-height: 1;
    color: transparent;
    -webkit-text-stroke: 1px rgba(255,255,255,0.1);
    margin-bottom: 0.5rem;
    letter-spacing: 0.02em;
  }

  .cell.electric .big-num { -webkit-text-stroke-color: rgba(0,0,0,0.15); }

  /* ── Lista a tick ── */
  .tick-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-top: 0.8rem;
  }

  .tick-list li {
    font-size: 0.8rem;
    font-weight: 300;
    color: var(--grigio-testo);
    padding-left: 1.2rem;
    position: relative;
    line-height: 1.4;
  }

  .tick-list li::before {
    content: '→';
    position: absolute;
    left: 0;
    color: var(--electric);
    font-size: 0.7rem;
    font-family: 'IBM Plex Mono', monospace;
  }

  /* ── Ticker / protocolli ── */
  .proto-list {
    display: flex;
    flex-direction: column;
    gap: 1px;
    margin-top: 0.8rem;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.06);
  }

  .proto-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.6rem 0.8rem;
    background: var(--nero);
    transition: background 0.15s;
  }

  .proto-item:hover { background: var(--bianco-dim); }

  .proto-nome {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 0.72rem;
    font-weight: 400;
    color: var(--bianco);
    letter-spacing: 0.06em;
    min-width: 90px;
  }

  .proto-desc {
    font-size: 0.75rem;
    font-weight: 100;
    color: var(--grigio-testo);
    flex: 1;
  }

  .proto-badge {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 0.52rem;
    letter-spacing: 0.1em;
    padding: 0.15rem 0.5rem;
    border-radius: 1px;
    flex-shrink: 0;
    text-transform: uppercase;
  }

  .proto-badge.ok   { background: rgba(0,255,204,0.12); color: var(--electric); border: 1px solid var(--electric-brd); }
  .proto-badge.warn { background: var(--giallo-dim);    color: var(--giallo);   border: 1px solid rgba(245,230,66,0.25); }
  .proto-badge.ko   { background: var(--rosso-dim);     color: var(--rosso);    border: 1px solid rgba(255,45,85,0.25); }

  /* ── Progress bars uso reale ── */
  .uso-list {
    display: flex;
    flex-direction: column;
    gap: 0.9rem;
    margin-top: 0.8rem;
  }

  .uso-item {}

  .uso-top {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-bottom: 0.3rem;
  }

  .uso-nome {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 0.65rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--bianco);
  }

  .uso-perc {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1rem;
    color: var(--electric);
    letter-spacing: 0.05em;
  }

  .uso-bar-wrap {
    height: 3px;
    background: rgba(255,255,255,0.07);
    border-radius: 2px;
    overflow: hidden;
  }

  .uso-bar {
    height: 100%;
    background: var(--electric);
    border-radius: 2px;
  }

  .uso-bar.giallo { background: var(--giallo); }
  .uso-bar.rosso  { background: var(--rosso); }

  /* ── Minacce quantum ── */
  .threat-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: rgba(255,45,85,0.15);
    border: 1px solid rgba(255,45,85,0.2);
    margin-top: 0.8rem;
    border-radius: 1px;
    overflow: hidden;
  }

  .threat-box {
    background: var(--nero);
    padding: 1rem 1.1rem;
    transition: background 0.15s;
  }

  .threat-box:hover { background: var(--rosso-dim); }

  .threat-titolo {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1rem;
    letter-spacing: 0.05em;
    color: var(--rosso);
    margin-bottom: 0.3rem;
  }

  .threat-desc {
    font-size: 0.76rem;
    font-weight: 100;
    color: var(--grigio-testo);
    line-height: 1.55;
  }

  /* ── Post-quantum card ── */
  .pq-grid {
    display: flex;
    flex-direction: column;
    gap: 1px;
    background: rgba(0,255,204,0.08);
    border: 1px solid var(--electric-brd);
    margin-top: 0.8rem;
    overflow: hidden;
    border-radius: 1px;
  }

  .pq-item {
    display: grid;
    grid-template-columns: 130px 1fr auto;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem 1rem;
    background: var(--nero);
    transition: background 0.15s;
  }

  .pq-item:hover { background: var(--electric-dim); }

  .pq-nome {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 0.72rem;
    font-weight: 400;
    color: var(--electric);
    letter-spacing: 0.05em;
  }

  .pq-desc {
    font-size: 0.75rem;
    font-weight: 100;
    color: var(--grigio-testo);
    line-height: 1.4;
  }

  .pq-anno {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1rem;
    color: rgba(255,255,255,0.2);
    letter-spacing: 0.05em;
    text-align: right;
    flex-shrink: 0;
  }

  /* ── Linea separatrice editoriale ── */
  .sep-editoriale {
    width: 100%;
    max-width: 900px;
    display: flex;
    align-items: center;
    gap: 1rem;
    margin: 0.4rem 0 1.2rem;
    animation: fadeUp 0.7s ease 0.25s both;
  }

  .sep-label {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 0.85rem;
    letter-spacing: 0.18em;
    color: rgba(255,255,255,0.15);
    white-space: nowrap;
  }

  .sep-line {
    flex: 1;
    height: 1px;
    background: rgba(255,255,255,0.06);
  }

  /* ── Card finale ── */
  .card-finale {
    width: 100%;
    max-width: 900px;
    border: 1px solid rgba(255,255,255,0.08);
    padding: 2.5rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 1rem;
    animation: fadeUp 0.7s ease 0.35s both;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
  }

  .card-finale::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at 50% 0%, rgba(0,255,204,0.05) 0%, transparent 70%);
    pointer-events: none;
  }

  .card-finale h2 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(2rem, 6vw, 4rem);
    letter-spacing: 0.06em;
    color: var(--bianco);
    line-height: 1;
  }

  .card-finale p {
    font-size: 0.85rem;
    font-weight: 100;
    color: var(--grigio-testo);
    line-height: 1.7;
    max-width: 560px;
  }

  /* ── Nav tappo ── */
  .nav-tappo {
    display: flex;
    gap: 0;
    animation: fadeUp 0.7s ease 0.45s both;
    flex-wrap: wrap;
    justify-content: center;
  }

  .btn-tappa {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.85rem 2rem;
    font-family: 'Anybody', sans-serif;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-decoration: none;
    text-transform: uppercase;
    transition: all 0.2s;
    border: 1px solid transparent;
  }

  .btn-tappa.indietro {
    color: var(--grigio-testo);
    border-color: rgba(255,255,255,0.1);
    background: transparent;
    border-right: none;
  }

  .btn-tappa.indietro:hover {
    color: var(--bianco);
    background: var(--bianco-dim);
  }

  .btn-tappa.gioca {
    color: var(--nero);
    background: var(--electric);
    border-color: var(--electric);
  }

  .btn-tappa.gioca:hover {
    background: #33ffda;
    box-shadow: 0 0 30px rgba(0,255,204,0.3);
  }

  /* ── Animazioni ── */
  @keyframes fadeDown {
    from { opacity: 0; transform: translateY(-14px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(18px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @keyframes ticker {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
  }

  /* ── Ticker applicazioni ── */
  .ticker-wrap {
    width: 100%;
    max-width: 900px;
    overflow: hidden;
    border-top: 1px solid rgba(255,255,255,0.06);
    border-bottom: 1px solid rgba(255,255,255,0.06);
    padding: 0.6rem 0;
    margin-bottom: 1.6rem;
    animation: fadeUp 0.7s ease 0.28s both;
  }

  .ticker {
    display: flex;
    gap: 0;
    animation: ticker 28s linear infinite;
    width: max-content;
  }

  .ticker-item {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0 2rem;
    border-right: 1px solid rgba(255,255,255,0.06);
    white-space: nowrap;
  }

  .ticker-dot {
    width: 5px; height: 5px;
    border-radius: 50%;
    background: var(--electric);
    flex-shrink: 0;
  }

  .ticker-txt {
    font-family: 'IBM Plex Mono', monospace;
    font-size: 0.62rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--grigio-testo);
  }

  /* ── Responsive ── */
  @media (max-width: 600px) {
    .row { flex-direction: column; }
    .threat-grid { grid-template-columns: 1fr; }
    .pq-item { grid-template-columns: 1fr auto; }
    .pq-nome { grid-column: 1 / -1; }
    .hero-stats { gap: 1rem; }
    .stat-item { text-align: left; }
  }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <div class="nav-logo">CRITTOGRAFIA OGGI</div>
  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="storia.php" class="active">Storia</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<!-- BREADCRUMB -->
<div class="tappa-badge">
  <div class="tappa-step">I</div>
  <div class="tappa-step">II</div>
  <div class="tappa-step">III</div>
  <div class="tappa-step">IV</div>
  <div class="tappa-step">V</div>
  <div class="tappa-step current">VI — FINALE</div>
</div>

<!-- HERO HEADER -->
<header>
  <div class="hero-overline">Tappa Finale · 2024</div>
  <h1>LA CRITTA<span class="accent">-</span><br><span class="stroke">GRA</span>FIA<br>OGGI</h1>
  <div class="hero-sotto">
    <p class="hero-desc">
      Ogni click, ogni acquisto, ogni messaggio. La crittografia è invisibile ma ovunque —
      l'infrastruttura silenziosa su cui regge l'intera civiltà digitale.
      E il prossimo capitolo è già scritto: i computer quantistici bussano alla porta.
    </p>
    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-num">6B+</div>
        <div class="stat-label">Connessioni TLS/giorno</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">256</div>
        <div class="stat-label">Bit — chiave AES standard</div>
      </div>
    </div>
  </div>
</header>

<!-- TICKER APPLICAZIONI -->
<div class="ticker-wrap">
  <div class="ticker">
    <!-- duplicato per loop continuo -->
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">HTTPS / TLS 1.3</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">End-to-End Encryption</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Bitcoin & Blockchain</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">VPN & WireGuard</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Passaporti Biometrici</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Firma Digitale</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Disco Cifrato</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Signal Protocol</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Post-Quantum NIST 2024</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Zero-Knowledge Proof</span></div>
    <!-- replica -->
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">HTTPS / TLS 1.3</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">End-to-End Encryption</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Bitcoin & Blockchain</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">VPN & WireGuard</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Passaporti Biometrici</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Firma Digitale</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Disco Cifrato</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Signal Protocol</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Post-Quantum NIST 2024</span></div>
    <div class="ticker-item"><div class="ticker-dot"></div><span class="ticker-txt">Zero-Knowledge Proof</span></div>
  </div>
</div>

<!-- BLOCCO 1 — Dove vive la crittografia -->
<div class="sep-editoriale"><span class="sep-label">01 — Dove vive la crittografia</span><div class="sep-line"></div></div>

<div class="page">
  <div class="row">
    <div class="cell wide">
      <div class="cell-tag">Ogni giorno, senza saperlo</div>
      <h2>La Usate Già Tutti</h2>
      <p>
        Quando il browser mostra il lucchetto verde, quando WhatsApp garantisce che solo tu e
        il tuo interlocutore leggiate il messaggio, quando paghi online — la crittografia lavora
        in silenzio. Non è un'opzione: è il <em>fondamento strutturale</em> di Internet.
      </p>
    </div>
    <div class="cell dark">
      <div class="cell-tag">Diffusione · Stima 2024</div>
      <div class="uso-list">
        <div class="uso-item">
          <div class="uso-top"><span class="uso-nome">HTTPS sul web</span><span class="uso-perc">95%</span></div>
          <div class="uso-bar-wrap"><div class="uso-bar" style="width:95%"></div></div>
        </div>
        <div class="uso-item">
          <div class="uso-top"><span class="uso-nome">Email cifrata</span><span class="uso-perc">58%</span></div>
          <div class="uso-bar-wrap"><div class="uso-bar giallo" style="width:58%"></div></div>
        </div>
        <div class="uso-item">
          <div class="uso-top"><span class="uso-nome">Smartphone cifrati</span><span class="uso-perc">82%</span></div>
          <div class="uso-bar-wrap"><div class="uso-bar" style="width:82%"></div></div>
        </div>
        <div class="uso-item">
          <div class="uso-top"><span class="uso-nome">DNS cifrato (DoH)</span><span class="uso-perc">31%</span></div>
          <div class="uso-bar-wrap"><div class="uso-bar giallo" style="width:31%"></div></div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="cell electric">
      <div class="big-num">TLS</div>
      <div class="cell-tag">Il protocollo che protegge tutto</div>
      <p>Transport Layer Security 1.3 — il protocollo su cui si regge l'intera HTTPS. <em>Zero round-trip</em> per la ripresa della sessione, solo algoritmi moderni (AES-GCM, ChaCha20, X25519), <em>perfect forward secrecy</em> obbligatoria. Ogni versione precedente è proibita.</p>
    </div>
    <div class="cell">
      <div class="cell-tag">Protocolli in produzione</div>
      <div class="proto-list">
        <div class="proto-item">
          <span class="proto-nome">TLS 1.3</span>
          <span class="proto-desc">Web, API, email sicura</span>
          <span class="proto-badge ok">Standard</span>
        </div>
        <div class="proto-item">
          <span class="proto-nome">Signal</span>
          <span class="proto-desc">Messaggistica E2E</span>
          <span class="proto-badge ok">Best-in-class</span>
        </div>
        <div class="proto-item">
          <span class="proto-nome">WireGuard</span>
          <span class="proto-desc">VPN moderna, ChaCha20</span>
          <span class="proto-badge ok">Consigliato</span>
        </div>
        <div class="proto-item">
          <span class="proto-nome">TLS 1.2</span>
          <span class="proto-desc">Ancora diffuso</span>
          <span class="proto-badge warn">Legacy</span>
        </div>
        <div class="proto-item">
          <span class="proto-nome">SSL / TLS ≤1.1</span>
          <span class="proto-desc">Deprecato dal IETF</span>
          <span class="proto-badge ko">Vietato</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- BLOCCO 2 — Blockchain & E2E -->
<div class="sep-editoriale"><span class="sep-label">02 — Nuovi Usi</span><div class="sep-line"></div></div>

<div class="page">
  <div class="row">
    <div class="cell">
      <div class="cell-tag">Applicazione emergente</div>
      <h3>Blockchain</h3>
      <p>Una blockchain è essenzialmente un <em>registro distribuito firmato crittograficamente</em>. Ogni blocco contiene l'hash di quello precedente — modificare un blocco invalida tutta la catena. SHA-256 e ECDSA garantiscono l'integrità senza un'autorità centrale.</p>
      <ul class="tick-list">
        <li>Ogni transazione è firmata con chiave privata ECDSA</li>
        <li>L'hash del blocco precedente incatena la storia</li>
        <li>Proof-of-Work è una funzione hash difficile da invertire</li>
        <li>Gli smart contract usano hash per verificare le condizioni</li>
      </ul>
    </div>
    <div class="cell">
      <div class="cell-tag">Messaging · Privacy</div>
      <h3>End-to-End Encryption</h3>
      <p>WhatsApp, Signal, iMessage cifrano i messaggi <em>prima di inviarli</em> — neanche il provider li può leggere. Il Signal Protocol combina Double Ratchet (chiavi temporanee per ogni messaggio) con X3DH (scambio chiave iniziale).</p>
      <ul class="tick-list">
        <li>Ogni messaggio usa una chiave diversa (forward secrecy)</li>
        <li>Le chiavi non vengono mai trasmesse in chiaro</li>
        <li>Compromettere una chiave non espone i messaggi precedenti</li>
        <li>3 miliardi di utenti protetti ogni giorno</li>
      </ul>
    </div>
    <div class="cell dark">
      <div class="cell-tag">Frontiera · ZKP</div>
      <h3>Zero-Knowledge Proof</h3>
      <p>Dimostrare di conoscere un segreto <em>senza rivelarlo</em>. Un sistema ZKP permette di provare "ho più di 18 anni" senza mostrare la carta d'identità. Alla base di privacy coin (Zcash) e sistemi di identità digitale.</p>
      <ul class="tick-list">
        <li>zk-SNARKs: prove compatte e veloci</li>
        <li>zk-STARKs: resistenti ai computer quantistici</li>
        <li>Applicazioni: voto elettronico, KYC privacy-first</li>
      </ul>
    </div>
  </div>
</div>

<!-- BLOCCO 3 — Minaccia Quantistica -->
<div class="sep-editoriale"><span class="sep-label">03 — La Minaccia Quantistica</span><div class="sep-line"></div></div>

<div class="page">
  <div class="row">
    <div class="cell giallo">
      <div class="big-num">Q-DAY</div>
      <div class="cell-tag">La data che cambia tutto</div>
      <h2>I Computer Quantistici Arrivano</h2>
      <p>Un computer quantistico abbastanza potente potrebbe violare RSA e ECC in <em>ore invece che miliardi di anni</em>. L'algoritmo di Shor fattorizza numeri grandi in tempo polinomiale. Non è fantascienza: è una questione di <em>quando</em>, non di se.</p>
    </div>
    <div class="cell wide">
      <div class="cell-tag">Algoritmi a rischio</div>
      <div class="threat-grid">
        <div class="threat-box">
          <div class="threat-titolo">RSA</div>
          <div class="threat-desc">Algoritmo di Shor lo rompe in O(log³n). Chiavi fino a 4096 bit sarebbero violate in poche ore su un quantum computer abbastanza grande.</div>
        </div>
        <div class="threat-box">
          <div class="threat-titolo">ECC / ECDSA</div>
          <div class="threat-desc">Il logaritmo discreto su curve ellittiche è vulnerabile all'algoritmo di Shor. Anche chiavi a 256 bit sarebbero insicure.</div>
        </div>
        <div class="threat-box">
          <div class="threat-titolo">Diffie-Hellman</div>
          <div class="threat-desc">Lo scambio di chiavi DH e ECDH, base di TLS, SSH e VPN, sarebbe completamente compromesso.</div>
        </div>
        <div class="threat-box">
          <div class="threat-titolo">AES-128</div>
          <div class="threat-desc">L'algoritmo di Grover dimezza la sicurezza effettiva. AES-128 diventa AES-64 — insufficiente. AES-256 resiste, dimezzato a 128 bit.</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- BLOCCO 4 — Post-Quantum -->
<div class="sep-editoriale"><span class="sep-label">04 — La Risposta: Crittografia Post-Quantum</span><div class="sep-line"></div></div>

<div class="page">
  <div class="row">
    <div class="cell wide">
      <div class="cell-tag">NIST Post-Quantum Standards 2024</div>
      <h2>Gli Algoritmi del Futuro</h2>
      <p>
        Dal 2016 al 2024 il NIST ha condotto una competizione globale per standardizzare
        algoritmi resistenti ai computer quantistici. I vincitori si basano su problemi
        matematici che <em>né i computer classici né quelli quantistici</em> sanno risolvere
        efficientemente: reticoli modulari, codici a correzione d'errore, hash.
      </p>
      <div class="pq-grid">
        <div class="pq-item">
          <span class="pq-nome">CRYSTALS-Kyber</span>
          <span class="pq-desc">Scambio di chiavi (KEM). Sostituisce ECDH e RSA per la cifratura. Basato su reticoli modulari (Module-LWE). Rinominato ML-KEM dallo standard FIPS 203.</span>
          <span class="pq-anno">2024</span>
        </div>
        <div class="pq-item">
          <span class="pq-nome">CRYSTALS-Dilithium</span>
          <span class="pq-desc">Firme digitali. Sostituisce ECDSA e RSA-PSS. Basato su reticoli modulari (Module-LWE/SIS). Rinominato ML-DSA dallo standard FIPS 204.</span>
          <span class="pq-anno">2024</span>
        </div>
        <div class="pq-item">
          <span class="pq-nome">SPHINCS+</span>
          <span class="pq-desc">Firme digitali basate esclusivamente su funzioni hash — nessun problema algebrico. Più lento ma sicurezza ben compresa. Rinominato SLH-DSA (FIPS 205).</span>
          <span class="pq-anno">2024</span>
        </div>
        <div class="pq-item">
          <span class="pq-nome">FALCON</span>
          <span class="pq-desc">Firme compatte su reticoli NTRU. Chiavi e firme piccole — ideale per dispositivi con memoria limitata. Candidato per standardizzazione futura.</span>
          <span class="pq-anno">In corso</span>
        </div>
      </div>
    </div>
    <div class="cell dark">
      <div class="cell-tag">La transizione in corso</div>
      <h3>Harvest Now,<br>Decrypt Later</h3>
      <p style="margin-bottom:0.8rem">
        Alcuni stati raccolgono <em>oggi</em> comunicazioni cifrate con RSA, contando di decifrarle
        quando avranno computer quantistici. Dati classificati per decenni sono già a rischio.
        La migrazione a algoritmi post-quantum è urgente.
      </p>
      <ul class="tick-list">
        <li>NSA ordina migrazione PQC entro 2030</li>
        <li>Google ha già abilitato ML-KEM in Chrome</li>
        <li>Cloudflare serve TLS ibrido classico+PQ</li>
        <li>OpenSSH 9.0+ supporta CRYSTALS-Kyber</li>
        <li>I certificati X.509 si aggiornano lentamente</li>
      </ul>
    </div>
  </div>
</div>

<!-- CARD FINALE -->
<div class="sep-editoriale"><span class="sep-label">Fine del percorso</span><div class="sep-line"></div></div>

<div class="card-finale">
  <h2>Dalla Scitala Spartana<br>al Post-Quantum</h2>
  <p>
    Hai percorso tremila anni di crittografia — dalle prime incisioni su bastone alle curve ellittiche,
    dagli alfabeti invertiti agli algoritmi che proteggeranno i nostri segreti dall'era quantistica.
    La crittografia non finisce mai: è una corsa senza arrivo tra chi nasconde e chi cerca di scoprire.
    Ora metti alla prova quello che hai imparato.
  </p>
  <div class="nav-tappo" style="margin-top:0.5rem">
    <a href="Cifrario6.php" class="btn-tappa gioca">⚔ Gioca al Cifrario</a>
  </div>
</div>

</body>
</html>