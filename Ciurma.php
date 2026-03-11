<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>LA CIURMA</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --bg-deep: #0f172a;
    --bg-mid: #1e3a5f;
    --bg-light: #2c5282;
    --accent: #60a5fa;
    --accent-glow: rgba(96,165,250,0.5);
    --text: #e2e8f0;
    --muted: #94a3b8;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: var(--bg-deep);
    font-family: 'DM Sans', sans-serif;
    color: var(--text);
    min-height: 100vh;
    overflow-x: hidden;
  }

  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background:
      radial-gradient(ellipse 80% 60% at 20% 10%, rgba(44,82,130,0.55) 0%, transparent 60%),
      radial-gradient(ellipse 60% 50% at 80% 80%, rgba(30,58,95,0.6) 0%, transparent 55%),
      radial-gradient(ellipse 50% 40% at 60% 20%, rgba(96,165,250,0.08) 0%, transparent 50%);
    z-index: 0;
    pointer-events: none;
  }

  body::after {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
      linear-gradient(rgba(96,165,250,0.03) 1px, transparent 1px),
      linear-gradient(90deg, rgba(96,165,250,0.03) 1px, transparent 1px);
    background-size: 60px 60px;
    z-index: 0;
    pointer-events: none;
  }

  /* NAVBAR */
  .navbar {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 48px;
    background: rgba(15,23,42,0.7);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(96,165,250,0.1);
  }

  .nav-logo {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: 15px;
    letter-spacing: 4px;
    color: var(--accent);
    text-transform: uppercase;
  }

  .nav-links { display: flex; gap: 6px; }

  .nav-links a {
    text-decoration: none;
    color: var(--muted);
    font-size: 13px;
    font-weight: 500;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 8px 18px;
    border-radius: 100px;
    transition: all 0.25s ease;
    border: 1px solid transparent;
  }

  .nav-links a:hover {
    color: var(--accent);
    border-color: rgba(96,165,250,0.3);
    background: rgba(96,165,250,0.08);
  }

  /* HERO */
  .hero {
    position: relative;
    z-index: 1;
    text-align: center;
    padding: 160px 24px 80px;
  }

  .hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 11px;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--accent);
    font-weight: 500;
    margin-bottom: 24px;
    padding: 6px 18px;
    border: 1px solid rgba(96,165,250,0.3);
    border-radius: 100px;
    background: rgba(96,165,250,0.06);
    animation: fadeDown 0.8s ease both;
  }

  .hero-eyebrow::before, .hero-eyebrow::after {
    content: '';
    width: 20px; height: 1px;
    background: var(--accent);
    opacity: 0.6;
  }

  h1 {
    font-family: 'Syne', sans-serif;
    font-size: clamp(52px, 8vw, 96px);
    font-weight: 800;
    letter-spacing: -1px;
    line-height: 1;
    background: linear-gradient(135deg, #ffffff 0%, #93c5fd 50%, #60a5fa 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 16px;
    animation: fadeDown 0.8s 0.1s ease both;
  }

  h2 {
    font-size: 13px;
    font-weight: 400;
    letter-spacing: 6px;
    text-transform: uppercase;
    color: var(--muted);
    animation: fadeDown 0.8s 0.2s ease both;
  }

  .divider {
    display: flex;
    align-items: center;
    gap: 16px;
    max-width: 200px;
    margin: 32px auto 0;
    animation: fadeDown 0.8s 0.3s ease both;
  }

  .divider span { flex: 1; height: 1px; background: linear-gradient(90deg, transparent, rgba(96,165,250,0.4), transparent); }
  .divider i { width: 6px; height: 6px; border-radius: 50%; background: var(--accent); box-shadow: 0 0 12px var(--accent-glow); }

  /* GRID — 5 cards: 3 top + 2 bottom centered */
  .container {
    position: relative;
    z-index: 1;
    max-width: 1140px;
    margin: 60px auto 100px;
    padding: 0 32px;
  }

  .row-top {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
    margin-bottom: 28px;
  }

  .row-bottom {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 28px;
    max-width: calc((1140px - 64px) * 2/3 + 28px);
    margin: 0 auto;
  }

  /* CARD */
  .card {
    text-decoration: none;
    color: white;
    display: block;
    animation: fadeUp 0.7s ease both;
  }

  .card:nth-child(1) { animation-delay: 0.35s; }
  .card:nth-child(2) { animation-delay: 0.45s; }
  .card:nth-child(3) { animation-delay: 0.55s; }
  .row-bottom .card:nth-child(1) { animation-delay: 0.65s; }
  .row-bottom .card:nth-child(2) { animation-delay: 0.75s; }

  /* PHOTO BOX — portrait 3:4 */
  .box {
    position: relative;
    width: 100%;
    aspect-ratio: 3/4;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,0.07);
    transition: transform 0.4s cubic-bezier(0.23,1,0.32,1), box-shadow 0.4s ease, border-color 0.3s ease;
    box-shadow: 0 8px 32px rgba(0,0,0,0.45), inset 0 1px 0 rgba(255,255,255,0.05);
    background: #111827;
  }

  .box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
    transition: transform 0.6s cubic-bezier(0.23,1,0.32,1);
  }

  /* Gradient overlay — bottom-heavy for text legibility */
  .box::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(
      to top,
      rgba(0,0,0,0.82) 0%,
      rgba(0,0,0,0.45) 35%,
      rgba(0,0,0,0.1)  60%,
      transparent 100%
    );
    z-index: 1;
    transition: opacity 0.4s ease;
  }

  /* Number badge top-left */
  .box-num {
    position: absolute;
    top: 14px; left: 16px;
    font-family: 'Syne', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    z-index: 10;
    opacity: 0.75;
  }

  /* Arrow bottom-right */
  .box-arrow {
    position: absolute;
    bottom: 14px; right: 16px;
    width: 32px; height: 32px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    z-index: 10;
    opacity: 0;
    transform: translateX(-6px);
    transition: all 0.3s ease;
  }

  /* TEXT overlaid on photo — bottom */
  .box-text {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    z-index: 5;
    padding: 0 18px 20px;
  }

  .box-name {
    font-family: 'Syne', sans-serif;
    font-size: clamp(18px, 2.2vw, 26px);
    font-weight: 800;
    letter-spacing: 1px;
    line-height: 1.05;
    text-transform: uppercase;
    color: #ffffff;
    text-shadow: 0 2px 16px rgba(0,0,0,0.6);
    margin-bottom: 5px;
  }

  .box-role {
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 3px;
    text-transform: uppercase;
    opacity: 0.85;
    text-shadow: 0 1px 8px rgba(0,0,0,0.5);
  }

  /* Accent line above name */
  .box-line {
    width: 36px;
    height: 2px;
    border-radius: 2px;
    margin-bottom: 10px;
    transition: width 0.35s ease;
  }

  /* Subtitle below card */
  .subtitle {
    margin-top: 13px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .subtitle-text {
    font-family: 'Syne', sans-serif;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.5px;
    color: var(--text);
    transition: color 0.3s ease;
    white-space: nowrap;
    opacity: 0.7;
  }

  .subtitle-line {
    flex: 1; height: 1px;
    background: rgba(255,255,255,0.06);
    transition: background 0.3s ease;
  }

  /* ── Per-card accent colours ── */

  /* 2 — oro */
  .card-2 .box-num  { color: #f0c050; }
  .card-2 .box-role { color: #f0c050; }
  .card-2 .box-line { background: #f0c050; }
  .card-2 .box-arrow { background: rgba(200,153,42,0.15); border: 1px solid rgba(200,153,42,0.4); }
  .card-2:hover .box { border-color: rgba(200,153,42,0.55); box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 40px rgba(200,153,42,0.14); }
  .card-2:hover .subtitle-text { color: #f0c050; opacity: 1; }
  .card-2:hover .subtitle-line { background: rgba(200,153,42,0.35); }

  /* 3 — blu */
  .card-3 .box-num  { color: #7aabdf; }
  .card-3 .box-role { color: #7aabdf; }
  .card-3 .box-line { background: #7aabdf; }
  .card-3 .box-arrow { background: rgba(74,122,181,0.15); border: 1px solid rgba(74,122,181,0.4); }
  .card-3:hover .box { border-color: rgba(74,122,181,0.55); box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 40px rgba(74,122,181,0.14); }
  .card-3:hover .subtitle-text { color: #7aabdf; opacity: 1; }
  .card-3:hover .subtitle-line { background: rgba(74,122,181,0.35); }

  /* 1 — verde */
  .card-1 .box-num  { color: #00ff88; }
  .card-1 .box-role { color: #00ff88; }
  .card-1 .box-line { background: #00ff88; }
  .card-1 .box-arrow { background: rgba(0,255,136,0.12); border: 1px solid rgba(0,255,136,0.35); }
  .card-1:hover .box { border-color: rgba(0,255,136,0.4); box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 40px rgba(0,255,136,0.1); }
  .card-1:hover .subtitle-text { color: #00ff88; opacity: 1; }
  .card-1:hover .subtitle-line { background: rgba(0,255,136,0.3); }

  /* 5 — arancio */
  .card-5 .box-num  { color: #ff9240; }
  .card-5 .box-role { color: #ff9240; }
  .card-5 .box-line { background: #ff9240; }
  .card-5 .box-arrow { background: rgba(255,107,0,0.12); border: 1px solid rgba(255,107,0,0.35); }
  .card-5:hover .box { border-color: rgba(255,107,0,0.5); box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 40px rgba(255,107,0,0.12); }
  .card-5:hover .subtitle-text { color: #ff9240; opacity: 1; }
  .card-5:hover .subtitle-line { background: rgba(255,107,0,0.35); }

  /* 4 — viola */
  .card-4 .box-num  { color: #d4b8ff; }
  .card-4 .box-role { color: #d4b8ff; }
  .card-4 .box-line { background: #d4b8ff; }
  .card-4 .box-arrow { background: rgba(180,140,255,0.12); border: 1px solid rgba(180,140,255,0.35); }
  .card-4:hover .box { border-color: rgba(180,140,255,0.45); box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 40px rgba(180,140,255,0.12); }
  .card-4:hover .subtitle-text { color: #d4b8ff; opacity: 1; }
  .card-4:hover .subtitle-line { background: rgba(180,140,255,0.35); }

  /* Hover shared */
  .card:hover .box img     { transform: scale(1.04); }
  .card:hover .box-arrow   { opacity: 1; transform: translateX(0); }
  .card:hover .box-line    { width: 56px; }

  @keyframes fadeDown { from{opacity:0;transform:translateY(-20px)} to{opacity:1;transform:translateY(0)} }
  @keyframes fadeUp   { from{opacity:0;transform:translateY(30px)}  to{opacity:1;transform:translateY(0)} }

  @media (max-width: 900px) {
    .row-top    { grid-template-columns: repeat(2,1fr); }
    .row-bottom { grid-template-columns: repeat(2,1fr); max-width: 100%; }
    .navbar     { padding: 16px 24px; }
    .nav-logo   { display: none; }
  }
  @media (max-width: 540px) {
    .row-top    { grid-template-columns: 1fr; }
    .row-bottom { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<nav class="navbar">
  <div class="nav-logo">White FC</div>
  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="Ciurma.php">Ciurma</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<header class="hero">
  <div class="hero-eyebrow"><span></span>White FC<span></span></div>
  <h1>LA CIURMA</h1>
  <div class="divider"><span></span><i></i><span></span></div>
</header>

<main class="container">

  <div class="row-top">

    <!-- PERSONA 1 -->
    <a class="card card-1" href="Tappa3.php">
      <div class="box">
        <img src="img/Alpini.jpg" alt="Alpini Stefano">
        <span class="box-num">01</span>
        <div class="box-text">
          <div class="box-line"></div>
          <div class="box-name">Alpini Stefano</div>
          <div class="box-role">Capitano</div>
        </div>
        <div class="box-arrow">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
            <path d="M5 12h14M12 5l7 7-7 7" stroke="#00ff88"/>
          </svg>
        </div>
      </div>
      <div class="subtitle">
        <span class="subtitle-text">Capitano</span>
        <span class="subtitle-line"></span>
      </div>
    </a>

    <!-- PERSONA 2 -->
    <a class="card card-2" href="Tappa1.php">
      <div class="box">
        <img src="img/Campi.jpg" alt="Campi Alessio">
        <span class="box-num">02</span>
        <div class="box-text">
          <div class="box-line"></div>
          <div class="box-name">Campi Alessio</div>
          <div class="box-role">Carpentiere</div>
        </div>
        <div class="box-arrow">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
            <path d="M5 12h14M12 5l7 7-7 7" stroke="#f0c050"/>
          </svg>
        </div>
      </div>
      <div class="subtitle">
        <span class="subtitle-text">Carpentiere</span>
        <span class="subtitle-line"></span>
      </div>
    </a>

    <!-- PERSONA 3 -->
    <a class="card card-3" href="Tappa6.php">
      <div class="box">
        <img src="img/DeRosa.jpg" alt="De Rosa Mattia">
        <span class="box-num">03</span>
        <div class="box-text">
          <div class="box-line"></div>
          <div class="box-name">De Rosa Mattia</div>
          <div class="box-role">Navigatore</div>
        </div>
        <div class="box-arrow">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
            <path d="M5 12h14M12 5l7 7-7 7" stroke="#7aabdf"/>
          </svg>
        </div>
      </div>
      <div class="subtitle">
        <span class="subtitle-text">Navigatore</span>
        <span class="subtitle-line"></span>
      </div>
    </a>

  </div>

  <div class="row-bottom">

    <!-- PERSONA 4 -->
    <a class="card card-4" href="Tappa5.php">
      <div class="box">
        <img src="img/Velati.jpg" alt="Velati Christian">
        <span class="box-num">04</span>
        <div class="box-text">
          <div class="box-line"></div>
          <div class="box-name">Velati Christian</div>
          <div class="box-role">Cecchino</div>
        </div>
        <div class="box-arrow">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
            <path d="M5 12h14M12 5l7 7-7 7" stroke="#d4b8ff"/>
          </svg>
        </div>
      </div>
      <div class="subtitle">
        <span class="subtitle-text">Cecchino</span>
        <span class="subtitle-line"></span>
      </div>
    </a>

    <!-- PERSONA 5 -->
    <a class="card card-5" href="Tappa4.php">
      <div class="box">
        <img src="img/Zamberletti.jpg" alt="Zamberletti Giacomo">
        <span class="box-num">05</span>
        <div class="box-text">
          <div class="box-line"></div>
          <div class="box-name">Zamberletti Giacomo</div>
          <div class="box-role">Medico</div>
        </div>
        <div class="box-arrow">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
            <path d="M5 12h14M12 5l7 7-7 7" stroke="#ff9240"/>
          </svg>
        </div>
      </div>
      <div class="subtitle">
        <span class="subtitle-text">Medico</span>
        <span class="subtitle-line"></span>
      </div>
    </a>

  </div>

</main>
</body>
</html>