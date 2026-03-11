<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>CRITTOGRAFIA</title>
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

  /* GRID */
  .container {
    position: relative;
    z-index: 1;
    max-width: 1100px;
    margin: 60px auto 80px;
    padding: 0 32px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
  }

  /* CARD */
  .card {
    text-decoration: none;
    color: white;
    animation: fadeUp 0.7s ease both;
  }

  .card:nth-child(1) { animation-delay: 0.35s; }
  .card:nth-child(2) { animation-delay: 0.45s; }
  .card:nth-child(3) { animation-delay: 0.55s; }
  .card:nth-child(4) { animation-delay: 0.65s; }
  .card:nth-child(5) { animation-delay: 0.75s; }
  .card:nth-child(6) { animation-delay: 0.85s; }

  .box {
    position: relative;
    width: 100%;
    aspect-ratio: 16/9;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,0.07);
    transition: transform 0.4s cubic-bezier(0.23,1,0.32,1), box-shadow 0.4s ease, border-color 0.3s ease;
    box-shadow: 0 8px 32px rgba(0,0,0,0.45), inset 0 1px 0 rgba(255,255,255,0.05);
  }

  .box svg { width: 100%; height: 100%; display: block; }

  .box-num {
    position: absolute;
    top: 12px; left: 14px;
    font-family: 'Syne', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    z-index: 10;
    opacity: 0.75;
  }

  .box-arrow {
    position: absolute;
    bottom: 12px; right: 14px;
    width: 30px; height: 30px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    z-index: 10;
    opacity: 0;
    transform: translateX(-6px);
    transition: all 0.3s ease;
  }

  .subtitle {
    margin-top: 13px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .subtitle-text {
    font-family: 'Syne', sans-serif;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.5px;
    color: var(--text);
    transition: color 0.3s ease;
    white-space: nowrap;
  }

  .subtitle-line {
    flex: 1; height: 1px;
    background: rgba(255,255,255,0.08);
    transition: background 0.3s ease;
  }

  /* ── Hover per tappa ── */
  .card:hover .box { transform: translateY(-8px); }
  .card:hover .box-arrow { opacity: 1; transform: translateX(0); }

  /* T1 oro */
  .card-t1:hover .box { border-color:rgba(200,153,42,0.55); box-shadow:0 20px 60px rgba(0,0,0,0.5),0 0 40px rgba(200,153,42,0.14); }
  .card-t1 .box-num   { color:#f0c050; }
  .card-t1 .box-arrow { background:rgba(200,153,42,0.15); border:1px solid rgba(200,153,42,0.4); }
  .card-t1:hover .subtitle-text { color:#f0c050; }
  .card-t1:hover .subtitle-line { background:rgba(200,153,42,0.35); }

  /* T2 blu */
  .card-t2:hover .box { border-color:rgba(74,122,181,0.55); box-shadow:0 20px 60px rgba(0,0,0,0.5),0 0 40px rgba(74,122,181,0.14); }
  .card-t2 .box-num   { color:#7aabdf; }
  .card-t2 .box-arrow { background:rgba(74,122,181,0.15); border:1px solid rgba(74,122,181,0.4); }
  .card-t2:hover .subtitle-text { color:#7aabdf; }
  .card-t2:hover .subtitle-line { background:rgba(74,122,181,0.35); }

  /* T3 verde */
  .card-t3:hover .box { border-color:rgba(0,255,136,0.4); box-shadow:0 20px 60px rgba(0,0,0,0.5),0 0 40px rgba(0,255,136,0.1); }
  .card-t3 .box-num   { color:#00ff88; }
  .card-t3 .box-arrow { background:rgba(0,255,136,0.12); border:1px solid rgba(0,255,136,0.35); }
  .card-t3:hover .subtitle-text { color:#00ff88; }
  .card-t3:hover .subtitle-line { background:rgba(0,255,136,0.3); }

  /* T4 arancio */
  .card-t4:hover .box { border-color:rgba(255,107,0,0.5); box-shadow:0 20px 60px rgba(0,0,0,0.5),0 0 40px rgba(255,107,0,0.12); }
  .card-t4 .box-num   { color:#ff9240; }
  .card-t4 .box-arrow { background:rgba(255,107,0,0.12); border:1px solid rgba(255,107,0,0.35); }
  .card-t4:hover .subtitle-text { color:#ff9240; }
  .card-t4:hover .subtitle-line { background:rgba(255,107,0,0.35); }

  /* T5 viola */
  .card-t5:hover .box { border-color:rgba(180,140,255,0.45); box-shadow:0 20px 60px rgba(0,0,0,0.5),0 0 40px rgba(180,140,255,0.12); }
  .card-t5 .box-num   { color:#d4b8ff; }
  .card-t5 .box-arrow { background:rgba(180,140,255,0.12); border:1px solid rgba(180,140,255,0.35); }
  .card-t5:hover .subtitle-text { color:#d4b8ff; }
  .card-t5:hover .subtitle-line { background:rgba(180,140,255,0.35); }

  /* T6 electric */
  .card-t6:hover .box { border-color:rgba(0,255,204,0.45); box-shadow:0 20px 60px rgba(0,0,0,0.5),0 0 40px rgba(0,255,204,0.12); }
  .card-t6 .box-num   { color:#00ffcc; }
  .card-t6 .box-arrow { background:rgba(0,255,204,0.1); border:1px solid rgba(0,255,204,0.35); }
  .card-t6:hover .subtitle-text { color:#00ffcc; }
  .card-t6:hover .subtitle-line { background:rgba(0,255,204,0.3); }

  /* SVG animations */
  .spin  { animation: spin  14s linear infinite; transform-origin: 160px 90px; }
  .spin2 { animation: spin  20s linear infinite reverse; transform-origin: 160px 90px; }
  .spin3 { animation: spin  34s linear infinite; transform-origin: 160px 90px; }
  .pulse { animation: pulse 3s ease-in-out infinite; }
  .blink { animation: blink 1.1s step-end infinite; }
  .drift { animation: drift 5s ease-in-out infinite alternate; }

  @keyframes spin  { to { transform: rotate(360deg); } }
  @keyframes pulse { 0%,100%{opacity:.35} 50%{opacity:1} }
  @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0} }
  @keyframes drift { from{transform:translateY(-3px)} to{transform:translateY(3px)} }
  @keyframes ticker { from{transform:translateX(0)} to{transform:translateX(-50%)} }

  @keyframes fadeDown { from{opacity:0;transform:translateY(-20px)} to{opacity:1;transform:translateY(0)} }
  @keyframes fadeUp   { from{opacity:0;transform:translateY(30px)}  to{opacity:1;transform:translateY(0)} }

  @media (max-width: 768px) {
    .container { grid-template-columns: repeat(2,1fr); gap: 18px; }
    .navbar { padding: 16px 24px; }
    .nav-logo { display: none; }
  }
  @media (max-width: 480px) {
    .container { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<nav class="navbar">
  <div class="nav-logo">Crittografia</div>
  <div class="nav-links">
    <a href="Pagina iniziale.php">Home</a>
    <a href="Ciurma.php">Ciurma</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<header class="hero">
  <div class="hero-eyebrow"><span></span>White FC<span></span></div>
  <h1>CRITTOGRAFIA</h1>
  <h2>Storia & Evoluzione</h2>
  <div class="divider"><span></span><i></i><span></span></div>
</header>

<main class="container">

  <!-- ══════════════════════════════════════════
       TAPPA 1 — Antica · oro romano su bruciato
       ══════════════════════════════════════════ -->
  <a class="card card-t1" href="Tappa1.php">
    <div class="box">
      <svg viewBox="0 0 320 180" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <radialGradient id="bg1" cx="50%" cy="50%" r="70%">
            <stop offset="0%"   stop-color="#2a2218"/>
            <stop offset="100%" stop-color="#0e0c08"/>
          </radialGradient>
          <pattern id="p1" width="20" height="20" patternUnits="userSpaceOnUse">
            <path d="M20 0L0 0 0 20" fill="none" stroke="rgba(200,153,42,0.055)" stroke-width="0.5"/>
          </pattern>
        </defs>
        <rect width="320" height="180" fill="url(#bg1)"/>
        <rect width="320" height="180" fill="url(#p1)"/>

        <!-- Glow -->
        <ellipse cx="160" cy="90" rx="110" ry="65" fill="rgba(200,153,42,0.04)"/>

        <!-- Colonne sx -->
        <rect x="28" y="55" width="7" height="95" fill="none" stroke="rgba(200,153,42,0.18)" stroke-width="1"/>
        <rect x="25" y="51" width="13" height="6"  fill="none" stroke="rgba(200,153,42,0.28)" stroke-width="1"/>
        <rect x="23" y="148" width="17" height="4" fill="none" stroke="rgba(200,153,42,0.28)" stroke-width="1"/>
        <!-- Colonne dx -->
        <rect x="285" y="55" width="7" height="95" fill="none" stroke="rgba(200,153,42,0.18)" stroke-width="1"/>
        <rect x="282" y="51" width="13" height="6"  fill="none" stroke="rgba(200,153,42,0.28)" stroke-width="1"/>
        <rect x="280" y="148" width="17" height="4" fill="none" stroke="rgba(200,153,42,0.28)" stroke-width="1"/>

        <!-- Disco esterno -->
        <circle cx="160" cy="90" r="54" fill="none" stroke="rgba(200,153,42,0.3)" stroke-width="1" class="spin3"/>
        <g class="spin3">
          <circle cx="160" cy="36" r="2.2" fill="rgba(200,153,42,0.55)"/>
          <circle cx="187" cy="41" r="1.6" fill="rgba(200,153,42,0.38)"/>
          <circle cx="209" cy="57" r="1.6" fill="rgba(200,153,42,0.38)"/>
          <circle cx="214" cy="83" r="1.6" fill="rgba(200,153,42,0.38)"/>
          <circle cx="202" cy="109" r="1.6" fill="rgba(200,153,42,0.38)"/>
          <circle cx="181" cy="128" r="1.6" fill="rgba(200,153,42,0.38)"/>
          <circle cx="160" cy="144" r="2.2" fill="rgba(200,153,42,0.55)"/>
          <circle cx="139" cy="128" r="1.6" fill="rgba(200,153,42,0.38)"/>
          <circle cx="118" cy="109" r="1.6" fill="rgba(200,153,42,0.38)"/>
          <circle cx="106" cy="83"  r="1.6" fill="rgba(200,153,42,0.38)"/>
          <circle cx="111" cy="57"  r="1.6" fill="rgba(200,153,42,0.38)"/>
          <circle cx="133" cy="41"  r="1.6" fill="rgba(200,153,42,0.38)"/>
        </g>

        <!-- Disco interno -->
        <circle cx="160" cy="90" r="36" fill="none" stroke="rgba(200,153,42,0.2)" stroke-width="1" class="spin2"/>
        <g class="spin2">
          <circle cx="160" cy="54" r="1.5" fill="rgba(200,153,42,0.45)"/>
          <circle cx="179" cy="59" r="1.1" fill="rgba(200,153,42,0.32)"/>
          <circle cx="192" cy="73" r="1.1" fill="rgba(200,153,42,0.32)"/>
          <circle cx="196" cy="90" r="1.5" fill="rgba(200,153,42,0.45)"/>
          <circle cx="192" cy="107" r="1.1" fill="rgba(200,153,42,0.32)"/>
          <circle cx="179" cy="121" r="1.1" fill="rgba(200,153,42,0.32)"/>
          <circle cx="160" cy="126" r="1.5" fill="rgba(200,153,42,0.45)"/>
          <circle cx="141" cy="121" r="1.1" fill="rgba(200,153,42,0.32)"/>
          <circle cx="128" cy="107" r="1.1" fill="rgba(200,153,42,0.32)"/>
          <circle cx="124" cy="90"  r="1.5" fill="rgba(200,153,42,0.45)"/>
          <circle cx="128" cy="73"  r="1.1" fill="rgba(200,153,42,0.32)"/>
          <circle cx="141" cy="59"  r="1.1" fill="rgba(200,153,42,0.32)"/>
        </g>

        <!-- Nucleo -->
        <circle cx="160" cy="90" r="18" fill="rgba(200,153,42,0.07)" stroke="rgba(200,153,42,0.45)" stroke-width="1"/>
        <text x="160" y="95" text-anchor="middle" font-size="14" fill="rgba(200,153,42,0.85)" class="pulse">������</text>

        <!-- Raggi -->
        <line x1="160" y1="72" x2="160" y2="36"  stroke="rgba(200,153,42,0.12)" stroke-width="0.5"/>
        <line x1="160" y1="108" x2="160" y2="144" stroke="rgba(200,153,42,0.12)" stroke-width="0.5"/>
        <line x1="177" y1="80" x2="209" y2="57"   stroke="rgba(200,153,42,0.08)" stroke-width="0.5"/>
        <line x1="143" y1="100" x2="111" y2="123" stroke="rgba(200,153,42,0.08)" stroke-width="0.5"/>

        <!-- Testo fluttuante -->
        <text x="66"  y="73"  font-size="8" fill="rgba(200,153,42,0.38)" font-family="serif" class="drift">AVE</text>
        <text x="242" y="112" font-size="8" fill="rgba(200,153,42,0.38)" font-family="serif" class="drift" style="animation-delay:.9s">XII</text>

        <!-- Divisore -->
        <line x1="60" y1="165" x2="260" y2="165" stroke="rgba(200,153,42,0.18)" stroke-width="0.5"/>
        <circle cx="160" cy="165" r="2" fill="rgba(200,153,42,0.4)"/>
      </svg>
      <span class="box-num">01</span>
      <div class="box-arrow">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
          <path d="M5 12h14M12 5l7 7-7 7" stroke="#f0c050"/>
        </svg>
      </div>
    </div>
    <div class="subtitle">
      <span class="subtitle-text">Antica</span>
      <span class="subtitle-line"></span>
    </div>
  </a>

  <!-- ══════════════════════════════════════════
       TAPPA 2 — Classica · blueprint inchiostro
       ══════════════════════════════════════════ -->
  <a class="card card-t2" href="Tappa2.php">
    <div class="box">
      <svg viewBox="0 0 320 180" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <radialGradient id="bg2" cx="30%" cy="40%" r="80%">
            <stop offset="0%"   stop-color="#1a2d48"/>
            <stop offset="100%" stop-color="#0d1520"/>
          </radialGradient>
          <pattern id="p2a" width="16" height="16" patternUnits="userSpaceOnUse">
            <path d="M16 0L0 0 0 16" fill="none" stroke="rgba(74,122,181,0.06)" stroke-width="0.5"/>
          </pattern>
          <pattern id="p2b" width="80" height="80" patternUnits="userSpaceOnUse">
            <path d="M80 0L0 0 0 80" fill="none" stroke="rgba(74,122,181,0.1)" stroke-width="0.5"/>
          </pattern>
        </defs>
        <rect width="320" height="180" fill="url(#bg2)"/>
        <rect width="320" height="180" fill="url(#p2a)"/>
        <rect width="320" height="180" fill="url(#p2b)"/>

        <!-- Griglia Vigenère stilizzata -->
        <g transform="translate(58,28)">
          <rect x="0" y="0" width="204" height="18" fill="rgba(74,122,181,0.13)" stroke="rgba(74,122,181,0.22)" stroke-width="0.5"/>
          <rect x="0" y="0" width="18"  height="112" fill="rgba(74,122,181,0.13)" stroke="rgba(74,122,181,0.22)" stroke-width="0.5"/>
          <rect x="18" y="18" width="186" height="94" fill="none" stroke="rgba(74,122,181,0.1)" stroke-width="0.5"/>
          <line x1="50"  y1="18" x2="50"  y2="112" stroke="rgba(74,122,181,0.1)" stroke-width="0.5"/>
          <line x1="82"  y1="18" x2="82"  y2="112" stroke="rgba(74,122,181,0.1)" stroke-width="0.5"/>
          <line x1="114" y1="18" x2="114" y2="112" stroke="rgba(74,122,181,0.1)" stroke-width="0.5"/>
          <line x1="146" y1="18" x2="146" y2="112" stroke="rgba(74,122,181,0.1)" stroke-width="0.5"/>
          <line x1="178" y1="18" x2="178" y2="112" stroke="rgba(74,122,181,0.1)" stroke-width="0.5"/>
          <line x1="0"   y1="50" x2="204" y2="50"  stroke="rgba(74,122,181,0.1)" stroke-width="0.5"/>
          <line x1="0"   y1="80" x2="204" y2="80"  stroke="rgba(74,122,181,0.1)" stroke-width="0.5"/>
          <!-- Header labels -->
          <text x="9"  y="13" text-anchor="middle" font-size="7" fill="rgba(122,171,223,0.75)" font-family="monospace">K</text>
          <text x="34" y="13" text-anchor="middle" font-size="7" fill="rgba(122,171,223,0.5)"  font-family="monospace">A</text>
          <text x="66" y="13" text-anchor="middle" font-size="7" fill="rgba(122,171,223,0.5)"  font-family="monospace">B</text>
          <text x="98" y="13" text-anchor="middle" font-size="7" fill="rgba(122,171,223,0.5)"  font-family="monospace">C</text>
          <text x="130" y="13" text-anchor="middle" font-size="7" fill="rgba(122,171,223,0.5)" font-family="monospace">D</text>
          <text x="162" y="13" text-anchor="middle" font-size="7" fill="rgba(122,171,223,0.5)" font-family="monospace">E</text>
          <text x="194" y="13" text-anchor="middle" font-size="7" fill="rgba(122,171,223,0.5)" font-family="monospace">F</text>
          <!-- Col labels -->
          <text x="9" y="38" text-anchor="middle" font-size="7" fill="rgba(122,171,223,0.5)" font-family="monospace">A</text>
          <text x="9" y="68" text-anchor="middle" font-size="7" fill="rgba(122,171,223,0.5)" font-family="monospace">B</text>
          <text x="9" y="98" text-anchor="middle" font-size="7" fill="rgba(122,171,223,0.5)" font-family="monospace">C</text>
          <!-- Celle attive animate -->
          <rect x="18" y="18" width="32" height="32" fill="rgba(74,122,181,0.22)" class="pulse"/>
          <text x="34" y="39" text-anchor="middle" font-size="11" fill="rgba(122,171,223,0.95)" font-family="monospace" class="pulse">B</text>
          <rect x="114" y="50" width="32" height="30" fill="rgba(74,122,181,0.16)" class="pulse" style="animation-delay:.6s"/>
          <text x="130" y="70" text-anchor="middle" font-size="11" fill="rgba(122,171,223,0.75)" font-family="monospace">G</text>
          <rect x="50" y="80" width="32" height="32" fill="rgba(74,122,181,0.12)" class="pulse" style="animation-delay:1.1s"/>
          <text x="66" y="101" text-anchor="middle" font-size="11" fill="rgba(122,171,223,0.6)" font-family="monospace">D</text>
        </g>

        <!-- Angoli deco oro -->
        <line x1="10" y1="20" x2="28" y2="20" stroke="rgba(212,168,64,0.28)" stroke-width="0.5"/>
        <line x1="10" y1="20" x2="10" y2="38" stroke="rgba(212,168,64,0.28)" stroke-width="0.5"/>
        <line x1="310" y1="20" x2="292" y2="20" stroke="rgba(212,168,64,0.28)" stroke-width="0.5"/>
        <line x1="310" y1="20" x2="310" y2="38" stroke="rgba(212,168,64,0.28)" stroke-width="0.5"/>
        <line x1="10" y1="160" x2="28" y2="160" stroke="rgba(212,168,64,0.28)" stroke-width="0.5"/>
        <line x1="10" y1="160" x2="10" y2="142" stroke="rgba(212,168,64,0.28)" stroke-width="0.5"/>
        <line x1="310" y1="160" x2="292" y2="160" stroke="rgba(212,168,64,0.28)" stroke-width="0.5"/>
        <line x1="310" y1="160" x2="310" y2="142" stroke="rgba(212,168,64,0.28)" stroke-width="0.5"/>

        <text x="160" y="160" text-anchor="middle" font-size="7" fill="rgba(122,171,223,0.35)" font-family="monospace" letter-spacing="5">VIGENÈRE · POLIALFABETICO</text>
      </svg>
      <span class="box-num">02</span>
      <div class="box-arrow">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
          <path d="M5 12h14M12 5l7 7-7 7" stroke="#7aabdf"/>
        </svg>
      </div>
    </div>
    <div class="subtitle">
      <span class="subtitle-text">Classica</span>
      <span class="subtitle-line"></span>
    </div>
  </a>

  <!-- ══════════════════════════════════════════
       TAPPA 3 — Moderna · terminale verde CRT
       ══════════════════════════════════════════ -->
  <a class="card card-t3" href="Tappa3.php">
    <div class="box">
      <svg viewBox="0 0 320 180" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <radialGradient id="bg3" cx="20%" cy="20%" r="85%">
            <stop offset="0%"   stop-color="#0a120a"/>
            <stop offset="100%" stop-color="#050a05"/>
          </radialGradient>
          <pattern id="scan3" width="1" height="4" patternUnits="userSpaceOnUse">
            <rect width="320" height="2" fill="rgba(0,0,0,0.07)"/>
          </pattern>
        </defs>
        <rect width="320" height="180" fill="url(#bg3)"/>
        <rect width="320" height="180" fill="url(#scan3)" opacity="0.5"/>

        <!-- Barra terminale -->
        <rect x="10" y="10" width="300" height="22" rx="2" fill="rgba(0,255,136,0.07)" stroke="rgba(0,255,136,0.18)" stroke-width="0.5"/>
        <circle cx="25" cy="21" r="4" fill="rgba(255,95,87,0.65)"/>
        <circle cx="40" cy="21" r="4" fill="rgba(255,189,46,0.65)"/>
        <circle cx="55" cy="21" r="4" fill="rgba(40,200,64,0.65)"/>
        <text x="162" y="25" text-anchor="middle" font-size="7" fill="rgba(0,255,136,0.38)" font-family="monospace" letter-spacing="1">enigma_breaker.py</text>

        <!-- Righe terminale -->
        <text x="20" y="48"  font-size="7.5" fill="rgba(0,255,136,0.82)" font-family="monospace">$ ./decode --key=3 FHVDUH</text>
        <text x="20" y="62"  font-size="7.5" fill="rgba(0,255,136,0.48)" font-family="monospace">&gt; Initializing cipher...</text>
        <text x="20" y="76"  font-size="7.5" fill="rgba(0,255,136,0.48)" font-family="monospace">&gt; Loading rotors [■■■■■■□□] 75%</text>
        <text x="20" y="90"  font-size="7.5" fill="rgba(0,255,136,0.75)" font-family="monospace">&gt; <tspan fill="#00ff88" font-weight="bold">CESARE</tspan>  ← decoded ✓</text>
        <text x="20" y="106" font-size="7.5" fill="rgba(0,255,136,0.35)" font-family="monospace">$ sha256sum "Turing"</text>
        <text x="20" y="119" font-size="6.5" fill="rgba(0,255,136,0.48)" font-family="monospace">  a3f8c2d1e9b04765012abc345...</text>
        <text x="20" y="133" font-size="7.5" fill="rgba(0,255,136,0.35)" font-family="monospace">$ rsa-keygen --bits=2048</text>
        <text x="20" y="147" font-size="7.5" fill="rgba(0,255,136,0.48)" font-family="monospace">&gt; Generating primes p, q...</text>

        <!-- Cursore -->
        <rect x="20" y="154" width="7" height="11" fill="rgba(0,255,136,0.85)" class="blink"/>

        <!-- Bordo -->
        <rect x="10" y="10" width="300" height="162" fill="none" stroke="rgba(0,255,136,0.13)" stroke-width="0.5" rx="2"/>
      </svg>
      <span class="box-num">03</span>
      <div class="box-arrow">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
          <path d="M5 12h14M12 5l7 7-7 7" stroke="#00ff88"/>
        </svg>
      </div>
    </div>
    <div class="subtitle">
      <span class="subtitle-text">Moderna</span>
      <span class="subtitle-line"></span>
    </div>
  </a>

  <!-- ══════════════════════════════════════════
       TAPPA 4 — Simmetrica · industriale arancio
       ══════════════════════════════════════════ -->
  <a class="card card-t4" href="Tappa4.php">
    <div class="box">
      <svg viewBox="0 0 320 180" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <radialGradient id="bg4" cx="0%" cy="50%" r="100%">
            <stop offset="0%"   stop-color="#1a1008"/>
            <stop offset="100%" stop-color="#111009"/>
          </radialGradient>
          <pattern id="p4" width="48" height="48" patternUnits="userSpaceOnUse">
            <path d="M48 0L0 0 0 48" fill="none" stroke="rgba(255,107,0,0.055)" stroke-width="0.5"/>
          </pattern>
        </defs>
        <rect width="320" height="180" fill="url(#bg4)"/>
        <rect width="320" height="180" fill="url(#p4)"/>

        <!-- INPUT block -->
        <rect x="12" y="74" width="52" height="32" rx="1" fill="rgba(255,255,255,0.03)" stroke="rgba(255,107,0,0.22)" stroke-width="0.5"/>
        <text x="38" y="86"  text-anchor="middle" font-size="5"   fill="rgba(255,150,64,0.58)" font-family="monospace" letter-spacing="1">PLAIN</text>
        <text x="38" y="98"  text-anchor="middle" font-size="6.5" fill="rgba(255,200,180,0.7)"  font-family="monospace">48 65 6C</text>
        <line x1="64" y1="90" x2="82" y2="90" stroke="rgba(255,107,0,0.38)" stroke-width="1"/>
        <polygon points="82,86 90,90 82,94" fill="rgba(255,107,0,0.48)"/>

        <!-- KEY block (dall'alto) -->
        <rect x="118" y="12" width="44" height="24" rx="1" fill="rgba(255,208,96,0.07)" stroke="rgba(255,208,96,0.28)" stroke-width="0.5"/>
        <text x="140" y="21"  text-anchor="middle" font-size="5"   fill="rgba(255,208,96,0.6)"  font-family="monospace" letter-spacing="1">KEY</text>
        <text x="140" y="31"  text-anchor="middle" font-size="5.5" fill="rgba(255,208,96,0.82)" font-family="monospace">256-bit</text>
        <line x1="140" y1="36" x2="140" y2="58" stroke="rgba(255,208,96,0.3)" stroke-width="1" stroke-dasharray="3,2"/>
        <polygon points="136,58 140,66 144,58" fill="rgba(255,208,96,0.38)"/>

        <!-- AES ENGINE -->
        <rect x="90" y="58" width="100" height="64" rx="2" fill="rgba(255,107,0,0.13)" stroke="rgba(255,107,0,0.65)" stroke-width="1.5"/>
        <text x="140" y="82" text-anchor="middle" font-size="14" fill="rgba(255,107,0,1)" font-family="sans-serif" font-weight="700" letter-spacing="3">AES</text>
        <text x="140" y="95" text-anchor="middle" font-size="5.5" fill="rgba(255,150,64,0.55)" font-family="monospace" letter-spacing="1">14 ROUNDS</text>
        <!-- S-box mini -->
        <rect x="99"  y="103" width="11" height="8" fill="rgba(255,107,0,0.32)" rx="1"/>
        <rect x="113" y="103" width="11" height="8" fill="rgba(255,107,0,0.24)" rx="1"/>
        <rect x="127" y="103" width="11" height="8" fill="rgba(255,107,0,0.18)" rx="1"/>
        <rect x="141" y="103" width="11" height="8" fill="rgba(255,107,0,0.13)" rx="1"/>
        <rect x="155" y="103" width="11" height="8" fill="rgba(255,107,0,0.09)" rx="1"/>
        <rect x="169" y="103" width="11" height="8" fill="rgba(255,107,0,0.05)" rx="1"/>

        <!-- OUTPUT -->
        <line x1="190" y1="90" x2="208" y2="90" stroke="rgba(255,107,0,0.38)" stroke-width="1"/>
        <polygon points="208,86 216,90 208,94" fill="rgba(255,107,0,0.48)"/>
        <rect x="216" y="74" width="52" height="32" rx="1" fill="rgba(255,107,0,0.1)" stroke="rgba(255,107,0,0.5)" stroke-width="1"/>
        <text x="242" y="86"  text-anchor="middle" font-size="5"   fill="rgba(255,150,64,0.68)" font-family="monospace" letter-spacing="1">CIPHER</text>
        <text x="242" y="98"  text-anchor="middle" font-size="6.5" fill="rgba(255,150,64,0.92)" font-family="monospace">8F 3A C2</text>

        <!-- Barre round -->
        <text x="14" y="148" font-size="5.5" fill="rgba(255,80,80,0.55)"  font-family="monospace">DES</text>
        <rect x="30" y="141" width="56" height="5" rx="1" fill="rgba(255,58,58,0.35)"/>
        <text x="14" y="162" font-size="5.5" fill="rgba(255,150,64,0.55)" font-family="monospace">AES</text>
        <rect x="30" y="155" width="90" height="5" rx="1" fill="rgba(255,107,0,0.75)" class="pulse"/>

        <!-- Badge -->
        <rect x="244" y="138" width="62" height="18" rx="2" fill="rgba(68,255,136,0.08)" stroke="rgba(68,255,136,0.28)" stroke-width="0.5"/>
        <text x="275" y="151" text-anchor="middle" font-size="7" fill="rgba(68,255,136,0.82)" font-family="monospace">✓ SECURE</text>
      </svg>
      <span class="box-num">04</span>
      <div class="box-arrow">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
          <path d="M5 12h14M12 5l7 7-7 7" stroke="#ff9240"/>
        </svg>
      </div>
    </div>
    <div class="subtitle">
      <span class="subtitle-text">Simmetrica Moderna</span>
      <span class="subtitle-line"></span>
    </div>
  </a>

  <!-- ══════════════════════════════════════════
       TAPPA 5 — Asimmetrica · viola oro art deco
       ══════════════════════════════════════════ -->
  <a class="card card-t5" href="Tappa5.php">
    <div class="box">
      <svg viewBox="0 0 320 180" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <radialGradient id="bg5" cx="50%" cy="50%" r="70%">
            <stop offset="0%"   stop-color="#251540"/>
            <stop offset="100%" stop-color="#1a0a2e"/>
          </radialGradient>
          <pattern id="p5a" width="80" height="80" patternUnits="userSpaceOnUse">
            <path d="M80 0L0 0 0 80" fill="none" stroke="rgba(180,140,255,0.05)" stroke-width="0.5"/>
          </pattern>
          <pattern id="p5b" width="16" height="16" patternUnits="userSpaceOnUse">
            <path d="M16 0L0 0 0 16" fill="none" stroke="rgba(180,140,255,0.022)" stroke-width="0.5"/>
          </pattern>
        </defs>
        <rect width="320" height="180" fill="url(#bg5)"/>
        <rect width="320" height="180" fill="url(#p5a)"/>
        <rect width="320" height="180" fill="url(#p5b)"/>

        <!-- Esagono esterno -->
        <polygon points="160,36 204,58 204,102 160,124 116,102 116,58"
                 fill="none" stroke="rgba(212,168,64,0.38)" stroke-width="1" class="spin3"/>
        <!-- Esagono interno -->
        <polygon points="160,52 193,70 193,106 160,124 127,106 127,70"
                 fill="none" stroke="rgba(180,140,255,0.25)" stroke-width="0.5" class="spin2"/>

        <!-- Raggi -->
        <line x1="160" y1="36" x2="160" y2="72"  stroke="rgba(212,168,64,0.18)" stroke-width="0.5"/>
        <line x1="160" y1="108" x2="160" y2="144" stroke="rgba(212,168,64,0.18)" stroke-width="0.5"/>
        <line x1="116" y1="58" x2="146" y2="76"   stroke="rgba(212,168,64,0.12)" stroke-width="0.5"/>
        <line x1="174" y1="104" x2="204" y2="122" stroke="rgba(212,168,64,0.12)" stroke-width="0.5"/>
        <line x1="204" y1="58" x2="174" y2="76"   stroke="rgba(212,168,64,0.12)" stroke-width="0.5"/>
        <line x1="146" y1="104" x2="116" y2="122" stroke="rgba(212,168,64,0.12)" stroke-width="0.5"/>

        <!-- Cerchio centrale -->
        <circle cx="160" cy="90" r="16" fill="rgba(212,168,64,0.07)" stroke="rgba(212,168,64,0.48)" stroke-width="1"/>
        <circle cx="160" cy="90" r="4"  fill="rgba(212,168,64,0.65)" class="pulse"/>

        <!-- Chiave pubblica sx -->
        <rect x="10" y="72" width="68" height="36" rx="1" fill="rgba(180,140,255,0.08)" stroke="rgba(180,140,255,0.24)" stroke-width="0.5"/>
        <text x="44" y="84" text-anchor="middle" font-size="5.5" fill="rgba(180,140,255,0.6)"  font-family="monospace" letter-spacing="1">PUBLIC</text>
        <text x="44" y="98" text-anchor="middle" font-size="5.5" fill="rgba(180,140,255,0.42)" font-family="monospace">������ RSA-2048</text>
        <!-- Freccia pub→centro -->
        <path d="M78 88 Q106 76 146 86" fill="none" stroke="rgba(180,140,255,0.28)" stroke-width="0.8" stroke-dasharray="3,2"/>
        <polygon points="143,83 150,88 144,92" fill="rgba(180,140,255,0.42)"/>

        <!-- Chiave privata dx -->
        <rect x="242" y="72" width="68" height="36" rx="1" fill="rgba(212,168,64,0.08)" stroke="rgba(212,168,64,0.28)" stroke-width="0.5"/>
        <text x="276" y="84" text-anchor="middle" font-size="5.5" fill="rgba(212,168,64,0.7)"  font-family="monospace" letter-spacing="1">PRIVATE</text>
        <text x="276" y="98" text-anchor="middle" font-size="5.5" fill="rgba(212,168,64,0.52)" font-family="monospace">������ SECRET</text>
        <!-- Freccia centro→priv -->
        <path d="M174 94 Q208 108 242 98" fill="none" stroke="rgba(212,168,64,0.28)" stroke-width="0.8" stroke-dasharray="3,2"/>
        <polygon points="239,94 246,99 240,103" fill="rgba(212,168,64,0.42)"/>

        <!-- Hash footer -->
        <text x="160" y="152" text-anchor="middle" font-size="5.5" fill="rgba(64,216,232,0.48)" font-family="monospace">SHA-256: 7f3a9c2b1e8d4f06...</text>
        <text x="160" y="165" text-anchor="middle" font-size="5"   fill="rgba(64,216,232,0.28)" font-family="monospace" letter-spacing="2">HASH · FIRMA · INTEGRITÀ</text>

        <!-- Angoli art deco -->
        <line x1="10" y1="18" x2="28" y2="18" stroke="rgba(212,168,64,0.24)" stroke-width="0.5"/>
        <line x1="10" y1="18" x2="10" y2="36" stroke="rgba(212,168,64,0.24)" stroke-width="0.5"/>
        <line x1="310" y1="18" x2="292" y2="18" stroke="rgba(212,168,64,0.24)" stroke-width="0.5"/>
        <line x1="310" y1="18" x2="310" y2="36" stroke="rgba(212,168,64,0.24)" stroke-width="0.5"/>
        <line x1="10" y1="162" x2="28" y2="162" stroke="rgba(212,168,64,0.24)" stroke-width="0.5"/>
        <line x1="10" y1="162" x2="10" y2="144" stroke="rgba(212,168,64,0.24)" stroke-width="0.5"/>
        <line x1="310" y1="162" x2="292" y2="162" stroke="rgba(212,168,64,0.24)" stroke-width="0.5"/>
        <line x1="310" y1="162" x2="310" y2="144" stroke="rgba(212,168,64,0.24)" stroke-width="0.5"/>
      </svg>
      <span class="box-num">05</span>
      <div class="box-arrow">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
          <path d="M5 12h14M12 5l7 7-7 7" stroke="#d4b8ff"/>
        </svg>
      </div>
    </div>
    <div class="subtitle">
      <span class="subtitle-text">Asimmetrica e Hash</span>
      <span class="subtitle-line"></span>
    </div>
  </a>

  <!-- ══════════════════════════════════════════
       TAPPA 6 — Oggi · magazine electric b/w
       ══════════════════════════════════════════ -->
  <a class="card card-t6" href="Tappa6.php">
    <div class="box">
      <svg viewBox="0 0 320 180" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <radialGradient id="bg6" cx="50%" cy="0%" r="100%">
            <stop offset="0%"   stop-color="#161616"/>
            <stop offset="100%" stop-color="#080808"/>
          </radialGradient>
        </defs>
        <rect width="320" height="180" fill="url(#bg6)"/>

        <!-- Titolo outline enorme -->
        <text x="160" y="105" text-anchor="middle" font-size="80" fill="none"
              stroke="rgba(255,255,255,0.055)" stroke-width="1"
              font-family="'Barlow Condensed','Arial Narrow',sans-serif" font-weight="900" letter-spacing="4">OGGI</text>

        <!-- Barra electric in cima -->
        <rect x="0" y="0" width="320" height="2" fill="#00ffcc" opacity="0.75"/>

        <!-- Ticker animato -->
        <rect x="0" y="10" width="320" height="17" fill="rgba(0,255,204,0.055)"/>
        <clipPath id="clip6"><rect x="0" y="10" width="320" height="17"/></clipPath>
        <text clip-path="url(#clip6)" y="22" font-size="6.5" fill="rgba(0,255,204,0.72)" font-family="monospace" letter-spacing="2.5">
          <animate attributeName="x" from="320" to="-700" dur="9s" repeatCount="indefinite"/>
          TLS 1.3  ·  AES-256  ·  SIGNAL  ·  BLOCKCHAIN  ·  POST-QUANTUM  ·  ZERO-KNOWLEDGE  ·  WIREGUARD
        </text>

        <line x1="0" y1="34" x2="320" y2="34" stroke="rgba(255,255,255,0.07)" stroke-width="0.5"/>

        <!-- Colonna stat sx -->
        <rect x="10" y="42" width="88" height="96" fill="rgba(255,255,255,0.02)" stroke="rgba(255,255,255,0.06)" stroke-width="0.5"/>
        <text x="54" y="72"  text-anchor="middle" font-size="24" fill="#00ffcc" font-family="'Barlow Condensed','Arial Narrow',sans-serif" font-weight="800" letter-spacing="1">6B+</text>
        <text x="54" y="85"  text-anchor="middle" font-size="5.5" fill="rgba(255,255,255,0.3)" font-family="monospace" letter-spacing="1">TLS/GIORNO</text>
        <line x1="20" y1="92" x2="88" y2="92" stroke="rgba(0,255,204,0.14)" stroke-width="0.5"/>
        <text x="54" y="111" text-anchor="middle" font-size="20" fill="rgba(255,255,255,0.72)" font-family="'Barlow Condensed','Arial Narrow',sans-serif" font-weight="800">256</text>
        <text x="54" y="124" text-anchor="middle" font-size="5.5" fill="rgba(255,255,255,0.24)" font-family="monospace" letter-spacing="1">BIT AES KEY</text>

        <!-- Colonna Q-day centrale -->
        <rect x="110" y="42" width="100" height="96" fill="rgba(245,230,66,0.04)" stroke="rgba(245,230,66,0.22)" stroke-width="0.5"/>
        <text x="160" y="68"  text-anchor="middle" font-size="9"   fill="rgba(245,230,66,0.82)" font-family="monospace" letter-spacing="1">⚠ Q-DAY</text>
        <text x="160" y="82"  text-anchor="middle" font-size="6"   fill="rgba(245,230,66,0.5)"  font-family="monospace">RSA → rischio</text>
        <text x="160" y="94"  text-anchor="middle" font-size="6"   fill="rgba(245,230,66,0.5)"  font-family="monospace">ECC → rischio</text>
        <line x1="120" y1="102" x2="200" y2="102" stroke="rgba(245,230,66,0.14)" stroke-width="0.5"/>
        <text x="160" y="116" text-anchor="middle" font-size="5.5" fill="rgba(245,230,66,0.34)" font-family="monospace">ML-KEM / Kyber</text>
        <text x="160" y="128" text-anchor="middle" font-size="5.5" fill="rgba(0,255,204,0.52)"  font-family="monospace">NIST 2024 ✓</text>

        <!-- Colonna protocolli dx -->
        <rect x="222" y="42" width="88" height="96" fill="rgba(255,255,255,0.02)" stroke="rgba(255,255,255,0.06)" stroke-width="0.5"/>
        <text x="266" y="58"  text-anchor="middle" font-size="5.5" fill="rgba(0,255,204,0.58)"  font-family="monospace" letter-spacing="1">LIVE NOW</text>
        <text x="232" y="72"  font-size="6.5" fill="rgba(0,255,204,0.85)" font-family="monospace">● HTTPS</text>
        <text x="232" y="85"  font-size="6.5" fill="rgba(0,255,204,0.72)" font-family="monospace">● Signal</text>
        <text x="232" y="98"  font-size="6.5" fill="rgba(0,255,204,0.6)"  font-family="monospace">● WireGuard</text>
        <text x="232" y="111" font-size="6.5" fill="rgba(255,255,255,0.28)" font-family="monospace">○ TLS 1.2</text>
        <text x="232" y="124" font-size="6.5" fill="rgba(255,45,85,0.55)"  font-family="monospace">✕ SSL</text>

        <!-- Separatori verticali -->
        <line x1="108" y1="42" x2="108" y2="138" stroke="rgba(255,255,255,0.06)" stroke-width="0.5"/>
        <line x1="220" y1="42" x2="220" y2="138" stroke="rgba(255,255,255,0.06)" stroke-width="0.5"/>

        <!-- Footer -->
        <line x1="0" y1="148" x2="320" y2="148" stroke="rgba(255,255,255,0.06)" stroke-width="0.5"/>
        <rect x="0" y="158" width="320" height="22" fill="rgba(0,255,204,0.03)"/>
        <text x="160" y="172" text-anchor="middle" font-size="6" fill="rgba(0,255,204,0.38)" font-family="monospace" letter-spacing="4">POST-QUANTUM ERA · 2024</text>
      </svg>
      <span class="box-num">06</span>
      <div class="box-arrow">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
          <path d="M5 12h14M12 5l7 7-7 7" stroke="#00ffcc"/>
        </svg>
      </div>
    </div>
    <div class="subtitle">
      <span class="subtitle-text">Oggi</span>
      <span class="subtitle-line"></span>
    </div>
  </a>

</main>
</body>
</html>
