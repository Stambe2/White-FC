<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crittografia Classica</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@400;600&family=IM+Fell+English:ital@0;1&family=UnifrakturMaguntia&display=swap" rel="stylesheet">
<style>
  :root {
    --oro: #c8992a;
    --oro-chiaro: #f0c050;
    --marmo: #f5f0e8;
    --marmo-scuro: #d4cbb8;
    --inchiostro: #1a1208;
    --pietra: #2a2218;

    --inchiostro-blu: #0d1520;
    --blu-scuro: #111c2e;
    --blu-medio: #1a2d48;
    --blu-bordo: rgba(90, 130, 180, 0.25);
    --blu-accento: #4a7ab5;
    --blu-chiaro: #7aabdf;
    --pergamena: #e8dfc8;
    --pergamena-scura: #c8b898;
    --rosso-sigillo: #8b2020;
    --rosso-sigillo-chiaro: #c0392b;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background-color: var(--inchiostro-blu);
    background-image:
      radial-gradient(ellipse at 15% 10%, rgba(74, 122, 181, 0.1) 0%, transparent 55%),
      radial-gradient(ellipse at 85% 90%, rgba(139, 32, 32, 0.08) 0%, transparent 50%),
      url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%234a7ab5' fill-opacity='0.03'%3E%3Cpath d='M40 0 L42 38 L80 40 L42 42 L40 80 L38 42 L0 40 L38 38 Z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"),
      url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%234a7ab5' fill-opacity='0.025'%3E%3Ccircle cx='20' cy='20' r='1'/%3E%3C/g%3E%3C/svg%3E");
    color: var(--pergamena);
    font-family: 'Cinzel', serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem 1rem 5rem;
  }

  /* ── Navbar ── */
  nav.topnav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.9rem 2.5rem;
    background: rgba(10, 14, 22, 0.9);
    border-bottom: 1px solid var(--blu-bordo);
    backdrop-filter: blur(12px);
    animation: fadeDown 0.6s ease both;
  }

  .nav-logo {
    font-family: 'Cinzel Decorative', serif;
    font-size: 0.95rem;
    font-weight: 700;
    background: linear-gradient(135deg, var(--oro-chiaro), var(--oro));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 0.1em;
  }

  .nav-links { display: flex; gap: 0.3rem; }

  .nav-links a {
    text-decoration: none;
    color: var(--pergamena-scura);
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    padding: 0.45rem 0.9rem;
    border-radius: 3px;
    border: 1px solid transparent;
    transition: all 0.25s;
  }

  .nav-links a:hover {
    color: var(--blu-chiaro);
    border-color: var(--blu-bordo);
    background: rgba(74, 122, 181, 0.1);
  }

  .nav-links a.active {
    color: var(--blu-chiaro);
    border-color: rgba(74, 122, 181, 0.4);
    background: rgba(74, 122, 181, 0.12);
  }

  /* ── Header ── */
  header {
    text-align: center;
    margin-top: 7rem;
    margin-bottom: 3rem;
    animation: fadeDown 0.8s ease 0.2s both;
  }

  .icona-header {
    font-size: 2.8rem;
    line-height: 1;
    margin-bottom: 0.8rem;
    filter: drop-shadow(0 0 16px rgba(74, 122, 181, 0.5));
    animation: shimmer-blu 4s ease infinite;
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
    padding: 0.45rem 0.7rem;
    border-radius: 3px;
    border: 1px solid transparent;
    transition: all 0.25s ease;
  }

  .bc-item:hover {
    border-color: var(--blu-bordo);
    background: rgba(74, 122, 181, 0.08);
  }

  .bc-item.active {
    border-color: rgba(74, 122, 181, 0.5);
    background: rgba(74, 122, 181, 0.14);
  }

  .bc-num {
    font-family: 'Cinzel Decorative', serif;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    line-height: 1;
    color: var(--blu-chiaro);
    opacity: 0.5;
    transition: opacity 0.25s, color 0.25s;
  }

  .bc-item.active .bc-num {
    opacity: 1;
    color: #a8d0f8;
  }

  .bc-item:hover .bc-num {
    opacity: 1;
    color: var(--blu-chiaro);
  }

  .bc-label {
    font-family: 'Cinzel', serif;
    font-size: 0.52rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--pergamena-scura);
    opacity: 0.45;
    transition: opacity 0.25s;
  }

  .bc-item.active .bc-label {
    opacity: 1;
    color: #a8d0f8;
  }

  .bc-item:hover .bc-label {
    opacity: 0.85;
  }

  /* dot separator */
  .bc-sep {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: var(--blu-accento);
    opacity: 0.2;
    margin: 0 0.1rem;
    flex-shrink: 0;
  }

  h1 {
    font-family: 'Cinzel Decorative', serif;
    font-size: clamp(1.4rem, 4.5vw, 2.6rem);
    font-weight: 900;
    background: linear-gradient(135deg, #a8d0f8 0%, var(--blu-chiaro) 40%, var(--blu-accento) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 0.08em;
    margin-bottom: 0.4rem;
  }

  .sottotitolo {
    font-family: 'IM Fell English', serif;
    font-style: italic;
    color: var(--pergamena-scura);
    font-size: 1rem;
    letter-spacing: 0.05em;
    opacity: 0.8;
  }

  .divisore {
    width: 220px;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--blu-accento), transparent);
    margin: 1rem auto;
    opacity: 0.6;
  }

  .ornamento {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.8rem;
    margin: 0.4rem 0;
  }

  .ornamento::before,
  .ornamento::after {
    content: '';
    width: 60px;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(74,122,181,0.5));
  }
  .ornamento::after {
    background: linear-gradient(90deg, rgba(74,122,181,0.5), transparent);
  }

  .ornamento-punto {
    width: 5px; height: 5px;
    border-radius: 50%;
    background: var(--blu-accento);
    opacity: 0.7;
  }

  /* ── Card ── */
  .card {
    background: linear-gradient(160deg, var(--blu-medio) 0%, var(--blu-scuro) 100%);
    border: 1px solid var(--blu-bordo);
    border-radius: 4px;
    padding: 2rem 2.2rem;
    width: 100%;
    max-width: 760px;
    box-shadow:
      0 0 0 1px rgba(74, 122, 181, 0.07),
      0 20px 60px rgba(0, 0, 0, 0.7),
      inset 0 1px 0 rgba(74, 122, 181, 0.1);
    animation: fadeUp 0.8s ease 0.3s both;
    position: relative;
    margin-bottom: 1.8rem;
  }

  .card::before {
    content: '';
    position: absolute;
    top: 8px; left: 8px; right: 8px; bottom: 8px;
    border: 1px solid rgba(74, 122, 181, 0.06);
    border-radius: 3px;
    pointer-events: none;
  }

  .card::after {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 18px; height: 18px;
    border-top: 2px solid rgba(74,122,181,0.35);
    border-left: 2px solid rgba(74,122,181,0.35);
    border-radius: 4px 0 0 0;
  }

  .card-corner-br {
    position: absolute;
    bottom: 0; right: 0;
    width: 18px; height: 18px;
    border-bottom: 2px solid rgba(74,122,181,0.35);
    border-right: 2px solid rgba(74,122,181,0.35);
    border-radius: 0 0 4px 0;
  }

  .sezione-label {
    font-size: 0.63rem;
    letter-spacing: 0.22em;
    color: var(--blu-chiaro);
    text-transform: uppercase;
    margin-bottom: 0.8rem;
    opacity: 0.8;
  }

  .card h3 {
    font-family: 'Cinzel Decorative', serif;
    font-size: 1rem;
    font-weight: 700;
    color: #a8d0f8;
    letter-spacing: 0.07em;
    margin-bottom: 1rem;
  }

  .card p {
    font-family: 'IM Fell English', serif;
    font-size: 1rem;
    line-height: 1.85;
    color: var(--pergamena-scura);
    margin-bottom: 0.9rem;
  }

  .card p:last-child { margin-bottom: 0; }

  .divisore-card {
    width: 100%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--blu-bordo), transparent);
    margin: 1.5rem 0;
  }

  /* ── Griglia cifrari ── */
  .cifrari-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 1rem;
    margin-top: 1.2rem;
  }

  .cifrario-box {
    background: rgba(0, 0, 0, 0.3);
    border: 1px solid var(--blu-bordo);
    border-radius: 3px;
    padding: 1.1rem 1.2rem;
    transition: all 0.25s;
    position: relative;
    overflow: hidden;
  }

  .cifrario-box::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--blu-accento), transparent);
    opacity: 0;
    transition: opacity 0.25s;
  }

  .cifrario-box:hover {
    border-color: rgba(74, 122, 181, 0.5);
    background: rgba(74, 122, 181, 0.07);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.5);
  }

  .cifrario-box:hover::before { opacity: 1; }

  .cifrario-icon {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
    filter: drop-shadow(0 0 6px rgba(74,122,181,0.5));
  }

  .cifrario-tipo {
    font-size: 0.55rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--blu-chiaro);
    margin-bottom: 0.25rem;
    opacity: 0.75;
  }

  .cifrario-nome {
    font-family: 'Cinzel', serif;
    font-size: 0.8rem;
    font-weight: 600;
    color: #a8d0f8;
    letter-spacing: 0.08em;
    margin-bottom: 0.4rem;
    text-transform: uppercase;
  }

  .cifrario-desc {
    font-family: 'IM Fell English', serif;
    font-style: italic;
    font-size: 0.85rem;
    color: var(--pergamena-scura);
    line-height: 1.55;
    opacity: 0.9;
  }

  /* ── Confronto ── */
  .confronto {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-top: 1.2rem;
  }

  @media (max-width: 520px) {
    .confronto { grid-template-columns: 1fr; }
  }

  .confronto-col {
    background: rgba(0,0,0,0.25);
    border: 1px solid var(--blu-bordo);
    border-radius: 3px;
    padding: 1.1rem;
  }

  .confronto-col.mono { border-top: 2px solid rgba(200,153,42,0.5); }
  .confronto-col.poli { border-top: 2px solid rgba(74,122,181,0.6); }

  .confronto-titolo {
    font-family: 'Cinzel', serif;
    font-size: 0.72rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    margin-bottom: 0.8rem;
  }

  .confronto-col.mono .confronto-titolo { color: var(--oro-chiaro); }
  .confronto-col.poli .confronto-titolo { color: var(--blu-chiaro); }

  .confronto-lista {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
  }

  .confronto-lista li {
    font-family: 'IM Fell English', serif;
    font-size: 0.85rem;
    color: var(--pergamena-scura);
    line-height: 1.4;
    padding-left: 1rem;
    position: relative;
  }

  .confronto-lista li::before {
    content: '—';
    position: absolute;
    left: 0;
    opacity: 0.4;
  }

  /* ── Esempio cifrato ── */
  .esempio-box {
    background: rgba(0,0,0,0.4);
    border: 1px solid var(--blu-bordo);
    border-radius: 3px;
    padding: 1rem 1.2rem;
    margin-top: 1.2rem;
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
  }

  .esempio-riga {
    display: flex;
    align-items: baseline;
    gap: 1rem;
    flex-wrap: wrap;
  }

  .esempio-etichetta {
    font-size: 0.6rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--blu-chiaro);
    opacity: 0.7;
    min-width: 80px;
  }

  .esempio-testo {
    font-family: 'Cinzel Decorative', serif;
    font-size: 0.95rem;
    letter-spacing: 0.2em;
  }

  .esempio-testo.chiaro   { color: var(--pergamena); }
  .esempio-testo.cifrato  { color: var(--blu-chiaro); text-shadow: 0 0 10px rgba(74,122,181,0.4); }
  .esempio-testo.vigenere { color: var(--oro-chiaro); text-shadow: 0 0 10px rgba(200,153,42,0.3); }

  .esempio-sep {
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--blu-bordo), transparent);
  }

  /* ── Navigazione ── */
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
    font-family: 'Cinzel', serif;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-decoration: none;
    text-transform: uppercase;
    border-radius: 3px;
    transition: all 0.25s;
  }

  .btn-tappa.indietro {
    color: var(--pergamena-scura);
    border: 1px solid var(--blu-bordo);
    background: transparent;
  }

  .btn-tappa.indietro:hover {
    color: var(--blu-chiaro);
    border-color: rgba(74,122,181,0.5);
    background: rgba(74,122,181,0.08);
    transform: translateX(-2px);
  }

  .btn-tappa.avanti {
    color: var(--inchiostro-blu);
    background: linear-gradient(135deg, #a8d0f8 0%, var(--blu-chiaro) 100%);
    border: 1px solid transparent;
    box-shadow: 0 4px 18px rgba(74, 122, 181, 0.35);
  }

  .btn-tappa.avanti:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(74, 122, 181, 0.5);
    background: linear-gradient(135deg, #c0e0ff 0%, #a8d0f8 100%);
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

  @keyframes shimmer-blu {
    0%   { filter: drop-shadow(0 0 8px rgba(74,122,181,0.4)); }
    50%  { filter: drop-shadow(0 0 22px rgba(74,122,181,0.75)); }
    100% { filter: drop-shadow(0 0 8px rgba(74,122,181,0.4)); }
  }

  /* ── Responsive ── */
  @media (max-width: 520px) {
    .bc-label { display: none; }
    .bc-item  { padding: 0.45rem 0.5rem; }
    .bc-num   { font-size: 0.7rem; }
  }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="topnav">
  <div class="nav-logo">CRITTOGRAFIA CLASSICA</div>
  <div class="nav-links">
    <a href="index.php" class="active">Home</a>
    <a href="Ciurma.php">Ciurma</a>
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
    <a href="Tappa2.php" class="bc-item active" aria-current="page">
      <span class="bc-num">II</span>
      <span class="bc-label">Classica</span>
    </a>
    <span class="bc-sep"></span>
    <a href="Tappa3.php" class="bc-item">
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

  <h1>Crittografia Classica</h1>
  <div class="divisore"></div>
</header>

<!-- CARD 1 — Introduzione -->
<div class="card">
  <div class="card-corner-br"></div>
  <p class="sezione-label">✦ Introduzione</p>
  <h3>Oltre i Cifrari Antichi</h3>
  <p>
    Con il Medioevo e il Rinascimento, la crittografia smise di essere un'arte militare riservata
    ai generali e divenne una disciplina raffinata, studiata da filosofi, diplomatici e matematici.
    I cifrari si fecero più sofisticati, capaci di resistere alle prime forme di analisi sistematica.
  </p>
  <p>
    Due grandi famiglie dominano questa era: i <em>cifrari monoalfabetici</em>, che sostituiscono
    ogni lettera con un'altra sempre uguale, e i <em>cifrari polialfabetici</em>, che usano
    alfabeti multipli per rendere il messaggio molto più difficile da decifrare.
  </p>
</div>

<!-- CARD 2 — Monoalfabetici -->
<div class="card">
  <div class="card-corner-br"></div>
  <p class="sezione-label">① Cifrari Monoalfabetici</p>
  <h3>Un Solo Alfabeto di Sostituzione</h3>
  <p>
    In un cifrario monoalfabetico ogni lettera del testo in chiaro viene sostituita da
    un'unica lettera fissa nel testo cifrato. La chiave è una permutazione dell'alfabeto:
    semplice da usare, ma vulnerabile all'<em>analisi delle frequenze</em>, tecnica
    sviluppata dal matematico arabo Al-Kindi nel IX secolo.
  </p>

  <div class="esempio-box">
    <div class="esempio-riga">
      <span class="esempio-etichetta">Chiaro</span>
      <span class="esempio-testo chiaro">MESSAGGIO SEGRETO</span>
    </div>
    <div class="esempio-sep"></div>
    <div class="esempio-riga">
      <span class="esempio-etichetta">Cifrato</span>
      <span class="esempio-testo cifrato">PBTTXZZNT TBZYBAT</span>
    </div>
    <div class="esempio-riga" style="margin-top:0.2rem">
      <span class="esempio-etichetta" style="opacity:0.5">Chiave</span>
      <span style="font-family:'IM Fell English',serif;font-style:italic;font-size:0.8rem;color:var(--pergamena-scura);opacity:0.6">sostituzione fissa: A→X, B→Y, C→Z …</span>
    </div>
  </div>

  <div class="divisore-card"></div>

  <p class="sezione-label" style="margin-bottom:0.6rem">Esempi storici</p>
  <div class="cifrari-grid">
    <div class="cifrario-box">
      <div class="cifrario-tipo">Monoalfabetico</div>
      <div class="cifrario-nome">Cifrario di Sostituzione</div>
      <div class="cifrario-desc">Ogni lettera è rimpiazzata da un'altra secondo una tabella fissa. La variante più semplice e diffusa nel Medioevo europeo.</div>
    </div>
    <div class="cifrario-box">
      <div class="cifrario-tipo">Monoalfabetico</div>
      <div class="cifrario-nome">ROT13</div>
      <div class="cifrario-desc">Variante del cifrario di Cesare con rotazione fissa di 13 posizioni. Cifra e decifra con la stessa operazione: applicarlo due volte restituisce il testo originale.</div>
    </div>
    <div class="cifrario-box">
      <div class="cifrario-tipo">Monoalfabetico</div>
      <div class="cifrario-nome">Cifrario Pigpen</div>
      <div class="cifrario-desc">Sostituisce le lettere con simboli geometrici ricavati da una griglia. Usato dalle logge massoniche nel XVIII secolo per proteggere i propri documenti.</div>
    </div>
    <div class="cifrario-box">
      <div class="cifrario-tipo">Monoalfabetico</div>
      <div class="cifrario-nome">Cifrario di Playfair</div>
      <div class="cifrario-desc">Cifra coppie di lettere anziché singole, usando una griglia 5×5 costruita attorno a una parola chiave. Adottato dall'esercito britannico nella Prima Guerra Mondiale.</div>
    </div>
  </div>
</div>

<!-- CARD 3 — Polialfabetici -->
<div class="card">
  <div class="card-corner-br"></div>
  <p class="sezione-label">② Cifrari Polialfabetici</p>
  <h3>Molti Alfabeti, Una Sola Chiave</h3>
  <p>
    I cifrari polialfabetici superano il punto debole dei monoalfabetici usando alfabeti di
    sostituzione <em>diversi</em> per ciascuna lettera del messaggio, determinati da una parola
    chiave che si ripete. Questo distrugge la distribuzione delle frequenze, rendendo l'analisi
    statistica molto più complessa.
  </p>

  <div class="esempio-box">
    <div class="esempio-riga">
      <span class="esempio-etichetta">Chiaro</span>
      <span class="esempio-testo chiaro">SEGRETO</span>
    </div>
    <div class="esempio-riga">
      <span class="esempio-etichetta">Chiave</span>
      <span class="esempio-testo" style="color:var(--pergamena-scura);opacity:0.7">CHIAVE</span>
    </div>
    <div class="esempio-sep"></div>
    <div class="esempio-riga">
      <span class="esempio-etichetta">Cifrato</span>
      <span class="esempio-testo vigenere">UPMRIVO</span>
    </div>
    <div class="esempio-riga" style="margin-top:0.2rem">
      <span class="esempio-etichetta" style="opacity:0.5">Metodo</span>
      <span style="font-family:'IM Fell English',serif;font-style:italic;font-size:0.8rem;color:var(--pergamena-scura);opacity:0.6">S+C=U, E+H=P, G+I=O … (mod 26)</span>
    </div>
  </div>

  <div class="divisore-card"></div>

  <p class="sezione-label" style="margin-bottom:0.6rem">Esempi storici</p>
  <div class="cifrari-grid">
    <div class="cifrario-box">
      <div class="cifrario-icon">������</div>
      <div class="cifrario-tipo">Polialfabetico</div>
      <div class="cifrario-nome">Cifrario di Vigenère</div>
      <div class="cifrario-desc">Il più celebre cifrario polialfabetico. Usa una tabella 26×26 di alfabeti spostati. Chiamato "le chiffre indéchiffrable" per quasi tre secoli.</div>
    </div>
    <div class="cifrario-box">
      <div class="cifrario-icon">⚓</div>
      <div class="cifrario-tipo">Polialfabetico</div>
      <div class="cifrario-nome">Cifrario di Beaufort</div>
      <div class="cifrario-desc">Variante del Vigenère in cui la chiave "sottrae" invece di sommare. Prende il nome dall'ammiraglio britannico Sir Francis Beaufort.</div>
    </div>
    <div class="cifrario-box">
      <div class="cifrario-icon">������️</div>
      <div class="cifrario-tipo">Polialfabetico</div>
      <div class="cifrario-nome">Cifrario di Porta</div>
      <div class="cifrario-desc">Inventato dal napoletano Giovanni Battista della Porta nel 1563. Usa 11 alfabeti distinti abbinati a coppie di lettere della chiave.</div>
    </div>
    <div class="cifrario-box">
      <div class="cifrario-icon">♾️</div>
      <div class="cifrario-tipo">Polialfabetico</div>
      <div class="cifrario-nome">One-Time Pad</div>
      <div class="cifrario-desc">Se la chiave è lunga quanto il messaggio, casuale e usata una sola volta, il cifrario è matematicamente inviolabile. Teorizzato da Vernam nel 1917.</div>
    </div>
  </div>
</div>

<!-- CARD 4 — Confronto -->
<div class="card">
  <div class="card-corner-br"></div>
  <p class="sezione-label">⚖ Confronto</p>
  <h3>Mono vs Polialfabetico</h3>
  <p>Le due famiglie differiscono profondamente in complessità, sicurezza e facilità d'uso:</p>

  <div class="confronto">
    <div class="confronto-col mono">
      <div class="confronto-titolo">Monoalfabetico</div>
      <ul class="confronto-lista">
        <li>Un solo alfabeto di sostituzione</li>
        <li>Facile da usare a mano</li>
        <li>Vulnerabile all'analisi delle frequenze</li>
        <li>26! possibili chiavi (~4×10²⁶)</li>
        <li>Sicuro solo per messaggi brevissimi</li>
        <li>Esempi: Cesare, Pigpen, Playfair</li>
      </ul>
    </div>
    <div class="confronto-col poli">
      <div class="confronto-titolo">Polialfabetico</div>
      <ul class="confronto-lista">
        <li>Alfabeto diverso per ogni lettera</li>
        <li>Richiede tabella o strumento</li>
        <li>Resiste all'analisi delle frequenze</li>
        <li>Sicurezza dipende dalla lunghezza della chiave</li>
        <li>Violato con il test di Kasiski (1863)</li>
        <li>Esempi: Vigenère, Beaufort, OTP</li>
      </ul>
    </div>
  </div>
</div>

<!-- NAVIGAZIONE -->
<div class="nav-tappo">
  <a href="Cifrario2.php" class="btn-tappa avanti">Gioca</a>
</div>

</body>
</html>