<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Antica</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@400;600&family=IM+Fell+English:ital@0;1&display=swap" rel="stylesheet">
<style>
  :root {
    --oro: #c8992a;
    --oro-chiaro: #f0c050;
    --rosso: #8b1a1a;
    --marmo: #f5f0e8;
    --marmo-scuro: #d4cbb8;
    --bronzo: #8b6914;
    --inchiostro: #1a1208;
    --pietra: #2a2218;
    --pietra-chiara: #3d3426;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background-color: #0e0c08;
    background-image:
      radial-gradient(ellipse at 20% 0%, rgba(139, 105, 20, 0.15) 0%, transparent 60%),
      radial-gradient(ellipse at 80% 100%, rgba(139, 26, 26, 0.12) 0%, transparent 60%),
      url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23c8992a' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    color: var(--marmo);
    font-family: 'Cinzel', serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem 1rem 4rem;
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
    background: rgba(14, 12, 8, 0.85);
    border-bottom: 1px solid rgba(200, 153, 42, 0.2);
    backdrop-filter: blur(10px);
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

  .nav-links {
    display: flex;
    gap: 0.3rem;
  }

  .nav-links a {
    text-decoration: none;
    color: var(--marmo-scuro);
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
    color: var(--oro-chiaro);
    border-color: rgba(200, 153, 42, 0.3);
    background: rgba(200, 153, 42, 0.08);
  }

  .nav-links a.active {
    color: var(--oro-chiaro);
    border-color: rgba(200, 153, 42, 0.4);
    background: rgba(200, 153, 42, 0.12);
  }

  /* ── Header ── */
  header {
    text-align: center;
    margin-top: 7rem;
    margin-bottom: 2.5rem;
    animation: fadeDown 0.8s ease 0.1s both;
  }

  .eagle {
    font-size: 3rem;
    line-height: 1;
    filter: drop-shadow(0 0 12px rgba(200, 153, 42, 0.6));
    margin-bottom: 0.8rem;
    animation: shimmer 3s ease infinite;
  }

  /* ── Breadcrumb ── */
  .breadcrumb {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
    margin-bottom: 1.6rem;
    position: static; /* override any nav positioning */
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
    position: relative;
  }

  .bc-item:hover {
    border-color: rgba(200, 153, 42, 0.3);
    background: rgba(200, 153, 42, 0.07);
  }

  .bc-item.active {
    border-color: rgba(200, 153, 42, 0.45);
    background: rgba(200, 153, 42, 0.13);
  }

  .bc-num {
    font-family: 'Cinzel Decorative', serif;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--oro-chiaro);
    letter-spacing: 0.05em;
    line-height: 1;
  }

  .bc-item:not(.active) .bc-num {
    color: var(--oro);
    opacity: 0.6;
  }

  .bc-item:hover .bc-num {
    opacity: 1;
    color: var(--oro-chiaro);
  }

  .bc-label {
    font-family: 'Cinzel', serif;
    font-size: 0.52rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--marmo-scuro);
    opacity: 0.55;
    transition: opacity 0.25s;
  }

  .bc-item.active .bc-label {
    opacity: 1;
    color: var(--oro-chiaro);
  }

  .bc-item:hover .bc-label {
    opacity: 0.9;
  }

  /* dot separator */
  .bc-sep {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: var(--oro);
    opacity: 0.22;
    margin: 0 0.1rem;
    flex-shrink: 0;
  }

  h1 {
    font-family: 'Cinzel Decorative', serif;
    font-size: clamp(1.6rem, 5vw, 2.8rem);
    font-weight: 900;
    background: linear-gradient(135deg, var(--oro-chiaro) 0%, var(--oro) 50%, #a07010 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 0.08em;
    margin-bottom: 0.4rem;
  }

  .sottotitolo {
    font-family: 'IM Fell English', serif;
    font-style: italic;
    color: var(--marmo-scuro);
    font-size: 1rem;
    letter-spacing: 0.05em;
  }

  .divisore {
    width: 220px;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--oro), transparent);
    margin: 0.9rem auto;
  }

  /* ── Card contenuto ── */
  .card {
    background: linear-gradient(160deg, var(--pietra) 0%, var(--inchiostro) 100%);
    border: 1px solid rgba(200, 153, 42, 0.3);
    border-radius: 4px;
    padding: 2rem 2.2rem;
    width: 100%;
    max-width: 720px;
    box-shadow:
      0 0 0 1px rgba(200, 153, 42, 0.1),
      0 20px 60px rgba(0, 0, 0, 0.6),
      inset 0 1px 0 rgba(200, 153, 42, 0.15);
    animation: fadeUp 0.8s ease 0.3s both;
    position: relative;
    margin-bottom: 1.8rem;
  }

  .card::before {
    content: '';
    position: absolute;
    top: 8px; left: 8px; right: 8px; bottom: 8px;
    border: 1px solid rgba(200, 153, 42, 0.08);
    border-radius: 3px;
    pointer-events: none;
  }

  .sezione-label {
    font-size: 0.65rem;
    letter-spacing: 0.2em;
    color: var(--oro);
    text-transform: uppercase;
    margin-bottom: 0.8rem;
    opacity: 0.85;
  }

  .card h3 {
    font-family: 'Cinzel Decorative', serif;
    font-size: 1rem;
    font-weight: 700;
    color: var(--oro-chiaro);
    letter-spacing: 0.08em;
    margin-bottom: 1rem;
  }

  .card p {
    font-family: 'IM Fell English', serif;
    font-size: 1rem;
    line-height: 1.8;
    color: var(--marmo-scuro);
    margin-bottom: 0.9rem;
  }

  .card p:last-child { margin-bottom: 0; }

  /* ── Sezione metodi storici ── */
  .metodi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-top: 1.2rem;
  }

  .metodo-box {
    background: rgba(0,0,0,0.3);
    border: 1px solid rgba(200, 153, 42, 0.2);
    border-radius: 3px;
    padding: 1rem 1.1rem;
    transition: all 0.25s;
  }

  .metodo-box:hover {
    border-color: rgba(200, 153, 42, 0.5);
    background: rgba(200, 153, 42, 0.07);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.4);
  }

  .metodo-icon {
    font-size: 1.5rem;
    margin-bottom: 0.4rem;
    filter: drop-shadow(0 0 6px rgba(200,153,42,0.4));
  }

  .metodo-nome {
    font-family: 'Cinzel', serif;
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--oro-chiaro);
    letter-spacing: 0.1em;
    margin-bottom: 0.3rem;
    text-transform: uppercase;
  }

  .metodo-desc {
    font-family: 'IM Fell English', serif;
    font-style: italic;
    font-size: 0.85rem;
    color: var(--marmo-scuro);
    line-height: 1.5;
  }

  /* ── Pulsante GIOCA ── */
  .play-container {
    animation: fadeUp 0.8s ease 0.5s both;
    margin-bottom: 0.5rem;
  }

  .play-button {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.9rem 2.5rem;
    font-family: 'Cinzel', serif;
    font-size: 0.9rem;
    font-weight: 600;
    letter-spacing: 0.2em;
    text-decoration: none;
    text-transform: uppercase;
    color: var(--inchiostro);
    background: linear-gradient(135deg, var(--oro-chiaro) 0%, var(--oro) 100%);
    border-radius: 3px;
    border: none;
    box-shadow:
      0 4px 20px rgba(200, 153, 42, 0.4),
      inset 0 1px 0 rgba(255,255,255,0.2);
    transition: all 0.25s;
  }

  .play-button:hover {
    transform: translateY(-3px);
    box-shadow:
      0 8px 30px rgba(200, 153, 42, 0.6),
      inset 0 1px 0 rgba(255,255,255,0.2);
    background: linear-gradient(135deg, #f8d060 0%, var(--oro-chiaro) 100%);
  }

  .play-button:active { transform: translateY(-1px); }

  /* ── Animazioni ── */
  @keyframes fadeDown {
    from { opacity: 0; transform: translateY(-16px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @keyframes shimmer {
    0%   { filter: drop-shadow(0 0 8px rgba(200,153,42,0.4)); }
    50%  { filter: drop-shadow(0 0 20px rgba(200,153,42,0.8)); }
    100% { filter: drop-shadow(0 0 8px rgba(200,153,42,0.4)); }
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
  <div class="nav-logo">CRITTOGRAFIA ANTICA</div>
  <div class="nav-links">
    <a href="index.php" class="active">Home</a>
    <a href="storia.php">Storia</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<!-- HEADER -->
<header>

  <!-- BREADCRUMB TAPPE -->
  <nav class="breadcrumb" aria-label="Tappe">
    <a href="Tappa1.php" class="bc-item active" aria-current="page">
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

  <h1>Crittografia Antica</h1>
  <div class="divisore"></div>
</header>

<!-- CONTENUTO -->
<div class="card">
  <p class="sezione-label">✦ Introduzione</p>
  <h3>L'Arte di Nascondere i Messaggi</h3>
  <p>
    Fin dall'antichità, gli uomini hanno sentito il bisogno di proteggere le proprie comunicazioni
    dagli occhi nemici. La crittografia — l'arte di cifrare i messaggi — nacque proprio da questa
    necessità, tra battaglie, intrighi di palazzo e missioni diplomatiche segrete.
  </p>
  <p>
    Dai generali romani ai faraoni egizi, ogni civiltà sviluppò tecniche proprie per trasmettere
    informazioni riservate. Alcuni metodi erano semplici trasposizioni di lettere, altri richiedevano
    strumenti fisici appositi — ma tutti condividevano lo stesso scopo: che solo il destinatario
    potesse leggere il messaggio.
  </p>
</div>

<div class="card">
  <p class="sezione-label">⚔ Metodi Storici</p>
  <h3>I Grandi Cifrari dell'Antichità</h3>
  <p>
    Ecco alcuni dei più celebri sistemi crittografici usati nel mondo antico:
  </p>
  <div class="metodi-grid">
    <div class="metodo-box">
      <div class="metodo-nome">Cifrario di Cesare</div>
      <div class="metodo-desc">Ogni lettera viene spostata di un numero fisso di posizioni nell'alfabeto. Usato da Giulio Cesare per le comunicazioni militari.</div>
    </div>
    <div class="metodo-box">
      <div class="metodo-nome">Scitala Spartana</div>
      <div class="metodo-desc">Un bastone attorno al quale si avvolgeva una striscia di cuoio. Il messaggio era leggibile solo con un bastone del diametro esatto.</div>
    </div>
    <div class="metodo-box">
      <div class="metodo-nome">Atbash Ebraico</div>
      <div class="metodo-desc">L'alfabeto viene invertito: la prima lettera diventa l'ultima e viceversa. Usato nei testi biblici per nascondere nomi e profezie.</div>
    </div>
    <div class="metodo-box">
      <div class="metodo-nome">Quadrato di Polibio</div>
      <div class="metodo-desc">Le lettere vengono sostituite con coppie di numeri corrispondenti alle coordinate in una griglia 5×5. Inventato dal greco Polibio.</div>
    </div>
  </div>
</div>

<!-- PULSANTE GIOCA -->
<div class="play-container">
  <a href="Cifrario.php" class="play-button">⚔ Gioca al Cifrario</a>
</div>

</body>
</html>