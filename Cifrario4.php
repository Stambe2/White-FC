<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Antica — Cifra e Decifra il Blocco</title>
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
    position: fixed; inset: 0;
    background-image:
      linear-gradient(rgba(255,107,0,0.03) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,107,0,0.03) 1px, transparent 1px);
    background-size: 48px 48px;
    pointer-events: none; z-index: 0;
  }

  body > * { position: relative; z-index: 1; }

  /* ── Navbar ── */
  nav {
    position: fixed; top:0; left:0; right:0; z-index:100;
    display: flex; justify-content: space-between; align-items: center;
    padding: 0.85rem 2.5rem;
    background: rgba(10,9,7,0.93);
    border-bottom: 1px solid var(--arancio-bordo);
    backdrop-filter: blur(14px);
    animation: fadeDown .6s ease both;
  }
  .nav-logo {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 1.1rem; font-weight: 800;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--arancio);
  }
  .nav-links { display: flex; gap: .3rem; }
  .nav-links a {
    text-decoration: none; color: var(--grigio-chiaro);
    font-size: .68rem; font-weight: 600;
    letter-spacing: .15em; text-transform: uppercase;
    padding: .4rem .85rem; border-radius: 2px;
    border: 1px solid transparent; transition: all .2s;
    font-family: 'Space Mono', monospace;
  }
  .nav-links a:hover  { color: var(--arancio-chiaro); border-color: var(--arancio-bordo); background: var(--arancio-dim); }
  .nav-links a.active { color: var(--arancio-chiaro); border-color: rgba(255,107,0,.4); background: var(--arancio-dim); }

  /* ── Breadcrumb ── */
  .tappa-badge {
    margin-top: 6.5rem; margin-bottom: 1.4rem;
    display: flex; align-items: center; gap: .5rem;
    font-family: 'Space Mono', monospace;
    font-size: .6rem; letter-spacing: .2em; text-transform: uppercase;
    color: var(--grigio-chiaro); opacity: .6;
    animation: fadeDown .6s ease .15s both;
  }
  .tappa-badge span.current { color: var(--arancio); opacity: 1; font-weight: 700; }
  .tappa-linea { width: 24px; height: 1px; background: var(--arancio-bordo); }

  /* ── Header ── */
  header {
    text-align: center; margin-bottom: 2.5rem;
    animation: fadeDown .8s ease .2s both;
  }
  .numero-tappa {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: clamp(5rem,15vw,9rem); font-weight: 800;
    line-height: .85; letter-spacing: -.02em;
    color: transparent; -webkit-text-stroke: 1px rgba(255,107,0,.2);
    user-select: none; margin-bottom: -0.8rem;
  }
  h1 {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: clamp(1.6rem,4.5vw,2.8rem); font-weight: 800;
    text-transform: uppercase; letter-spacing: .06em; line-height: 1.1;
    color: var(--bianco); margin-bottom: .5rem;
  }
  h1 span { color: var(--arancio); }
  .sottotitolo {
    font-family: 'Space Mono', monospace; color: var(--grigio-chiaro);
    font-size: .72rem; letter-spacing: .1em; text-transform: uppercase; opacity: .7;
  }
  .divisore { width: 60px; height: 3px; background: var(--arancio); margin: 1rem auto; border-radius: 2px; }

  /* ── Card generica ── */
  .card {
    background: var(--nero-card);
    border: 1px solid rgba(255,107,0,.15);
    border-left: 3px solid var(--arancio);
    border-radius: 2px; padding: 2rem 2.2rem;
    width: 100%; max-width: 820px;
    box-shadow: 0 20px 60px rgba(0,0,0,.7);
    position: relative; margin-bottom: 1.6rem;
    animation: fadeUp .8s ease .3s both;
  }
  .card-num {
    position: absolute; top: 1.2rem; right: 1.6rem;
    font-family: 'Barlow Condensed', sans-serif; font-size: 3rem; font-weight: 800;
    color: rgba(255,107,0,.06); line-height: 1; user-select: none;
  }
  .sezione-label {
    font-family: 'Space Mono', monospace; font-size: .6rem;
    letter-spacing: .22em; color: var(--arancio); text-transform: uppercase;
    margin-bottom: .7rem; opacity: .8;
    display: flex; align-items: center; gap: .5rem;
  }
  .sezione-label::after {
    content:''; flex:1; height:1px; background: var(--arancio-bordo); max-width: 80px;
  }
  .card h3 {
    font-family: 'Barlow Condensed', sans-serif; font-size: 1.4rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .05em; color: var(--bianco); margin-bottom: .8rem;
  }
  .card p {
    font-size: .9rem; font-weight: 400; line-height: 1.85;
    color: var(--grigio-chiaro); margin-bottom: .7rem;
  }
  .card p em { color: var(--arancio-chiaro); font-style: normal; font-weight: 500; }

  /* ── INPUT AREA ── */
  .input-row {
    display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
    margin-bottom: 1.2rem;
  }
  @media(max-width:520px) { .input-row { grid-template-columns: 1fr; } }

  .field { display: flex; flex-direction: column; gap: .4rem; }
  .field label {
    font-family: 'Space Mono', monospace; font-size: .56rem;
    letter-spacing: .18em; text-transform: uppercase;
    color: var(--arancio); opacity: .75;
  }
  .field input {
    background: rgba(0,0,0,.45); border: 1px solid var(--arancio-bordo);
    border-radius: 2px; padding: .65rem .9rem;
    font-family: 'Space Mono', monospace; font-size: .9rem;
    letter-spacing: .1em; color: var(--bianco); outline: none;
    transition: border-color .2s, box-shadow .2s; text-transform: uppercase;
  }
  .field input::placeholder { color: var(--grigio-chiaro); opacity: .3; text-transform: uppercase; }
  .field input:focus {
    border-color: rgba(255,107,0,.55);
    box-shadow: 0 0 0 3px rgba(255,107,0,.08);
  }
  .field .hint {
    font-family: 'Space Mono', monospace; font-size: .5rem;
    letter-spacing: .1em; color: var(--grigio-chiaro); opacity: .35;
  }

  /* ── CONTROLLI ── */
  .btn-row { display: flex; gap: .8rem; flex-wrap: wrap; margin-bottom: 1.4rem; }

  .btn-cifra, .btn-decifra, .btn-reset {
    display: inline-flex; align-items: center; gap: .45rem;
    padding: .62rem 1.4rem;
    font-family: 'Space Mono', monospace; font-size: .65rem;
    font-weight: 700; letter-spacing: .14em; text-transform: uppercase;
    border-radius: 2px; cursor: pointer; transition: all .2s; border: none;
  }
  .btn-cifra {
    color: var(--nero); background: var(--arancio);
    box-shadow: 0 4px 18px rgba(255,107,0,.3);
  }
  .btn-cifra:hover { background: var(--arancio-chiaro); transform: translateY(-2px); box-shadow: 0 8px 28px rgba(255,107,0,.45); }
  .btn-decifra {
    color: var(--arancio-chiaro); background: var(--arancio-dim);
    border: 1px solid var(--arancio-bordo);
  }
  .btn-decifra:hover { background: rgba(255,107,0,.2); border-color: rgba(255,107,0,.5); }
  .btn-decifra:disabled { opacity: .3; cursor: not-allowed; transform: none !important; }
  .btn-reset {
    color: var(--grigio-chiaro); background: rgba(0,0,0,.35);
    border: 1px solid rgba(255,107,0,.15);
  }
  .btn-reset:hover { color: var(--bianco); background: rgba(255,255,255,.05); }

  /* ── VISUALIZZAZIONE BLOCCHI ── */
  .blocchi-wrap {
    display: flex; flex-direction: column; gap: 1rem;
  }

  .blocco-row {
    display: flex; align-items: center; gap: .6rem;
    flex-wrap: wrap;
    opacity: 0; transform: translateY(10px);
    transition: opacity .35s ease, transform .35s ease;
  }
  .blocco-row.visible { opacity: 1; transform: translateY(0); }

  .blocco-idx {
    font-family: 'Space Mono', monospace; font-size: .52rem;
    letter-spacing: .12em; color: var(--grigio-chiaro); opacity: .35;
    min-width: 36px; text-align: right; text-transform: uppercase;
  }

  .blocco-cell {
    border-radius: 2px; overflow: hidden;
    border: 1px solid rgba(255,107,0,.2);
    min-width: 80px; flex-shrink: 0;
  }
  .blocco-cell .cell-head {
    background: rgba(255,107,0,.07); border-bottom: 1px solid rgba(255,107,0,.15);
    padding: .22rem .5rem;
    font-family: 'Space Mono', monospace; font-size: .46rem;
    letter-spacing: .14em; text-transform: uppercase;
    color: var(--arancio); opacity: .7;
  }
  .blocco-cell .cell-val {
    padding: .45rem .5rem;
    font-family: 'Space Mono', monospace; font-size: .95rem;
    letter-spacing: .15em; color: var(--bianco);
    text-align: center; font-weight: 700;
    transition: color .3s;
  }
  .blocco-cell.cifrato  { border-color: rgba(255,107,0,.45); }
  .blocco-cell.cifrato .cell-head  { color: var(--arancio-chiaro); opacity: 1; background: var(--arancio-dim); }
  .blocco-cell.cifrato .cell-val   { color: var(--arancio-chiaro); text-shadow: 0 0 12px rgba(255,107,0,.4); }
  .blocco-cell.decifrato { border-color: rgba(68,255,136,.35); }
  .blocco-cell.decifrato .cell-head { color: var(--verde-bit); opacity: 1; background: rgba(68,255,136,.07); border-color: rgba(68,255,136,.15); }
  .blocco-cell.decifrato .cell-val  { color: var(--verde-bit); text-shadow: 0 0 10px rgba(68,255,136,.4); }

  .freccia-blocco {
    font-size: .9rem; color: var(--arancio); opacity: .4; flex-shrink: 0;
    transition: opacity .3s;
  }
  .blocco-row.visible .freccia-blocco { opacity: .6; }

  .key-badge {
    display: inline-flex; align-items: center; gap: .3rem;
    padding: .3rem .6rem;
    background: rgba(255,208,96,.08); border: 1px solid rgba(255,208,96,.25);
    border-radius: 2px; flex-shrink: 0;
  }
  .key-badge-label {
    font-family: 'Space Mono', monospace; font-size: .46rem;
    letter-spacing: .1em; text-transform: uppercase;
    color: var(--giallo); opacity: .6;
  }
  .key-badge-val {
    font-family: 'Space Mono', monospace; font-size: .72rem;
    letter-spacing: .08em; color: var(--giallo); font-weight: 700;
  }

  /* ── RISULTATO FINALE ── */
  .risultato-box {
    margin-top: 1.4rem;
    padding: 1rem 1.3rem;
    border-radius: 2px;
    display: none;
    animation: fadeUp .3s ease;
  }
  .risultato-box.show { display: block; }
  .risultato-box.cifrato-box  { background: var(--arancio-dim); border: 1px solid rgba(255,107,0,.35); }
  .risultato-box.decifrato-box{ background: rgba(68,255,136,.07); border: 1px solid rgba(68,255,136,.3); }

  .risultato-label {
    font-family: 'Space Mono', monospace; font-size: .56rem;
    letter-spacing: .2em; text-transform: uppercase; margin-bottom: .45rem;
  }
  .cifrato-box  .risultato-label { color: var(--arancio-chiaro); }
  .decifrato-box .risultato-label{ color: var(--verde-bit); }

  .risultato-val {
    font-family: 'Space Mono', monospace; font-size: 1.6rem;
    font-weight: 700; letter-spacing: .3em; word-break: break-all;
    transition: all .4s;
  }
  .cifrato-box  .risultato-val { color: var(--arancio-chiaro); text-shadow: 0 0 20px rgba(255,107,0,.35); }
  .decifrato-box .risultato-val{ color: var(--verde-bit); text-shadow: 0 0 18px rgba(68,255,136,.35); }

  .risultato-nota {
    font-family: 'Space Mono', monospace; font-size: .55rem;
    letter-spacing: .08em; margin-top: .5rem; opacity: .55;
    color: var(--grigio-chiaro);
  }

  /* ── ERRORE chiave sbagliata ── */
  .errore-box {
    margin-top: 1rem; padding: .8rem 1rem;
    background: rgba(255,58,58,.08); border: 1px solid rgba(255,58,58,.3);
    border-radius: 2px; display: none; animation: shake .4s ease;
  }
  .errore-box.show { display: block; }
  .errore-box p {
    font-family: 'Space Mono', monospace; font-size: .62rem;
    letter-spacing: .08em; color: var(--rosso-bit); margin: 0;
  }

  /* ── SPIEGAZIONE inline ── */
  .spieg-grid {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(190px,1fr));
    gap: 1px; background: rgba(255,107,0,.08);
    border: 1px solid rgba(255,107,0,.1); border-radius: 2px;
    overflow: hidden; margin-top: 1.2rem;
  }
  .spieg-cell {
    background: var(--nero-card); padding: 1.1rem 1.2rem;
    transition: background .2s;
  }
  .spieg-cell:hover { background: rgba(255,107,0,.05); }
  .spieg-num {
    font-family: 'Barlow Condensed', sans-serif; font-size: 1.8rem;
    font-weight: 800; color: var(--arancio); opacity: .4; line-height: 1;
    margin-bottom: .3rem;
  }
  .spieg-titolo {
    font-family: 'Barlow Condensed', sans-serif; font-size: .95rem;
    font-weight: 700; text-transform: uppercase; letter-spacing: .04em;
    color: var(--bianco); margin-bottom: .35rem;
  }
  .spieg-testo { font-size: .8rem; color: var(--grigio-chiaro); line-height: 1.55; }

  /* ── Nav tappo ── */
  .nav-tappo {
    display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;
    animation: fadeUp .8s ease .5s both; margin-bottom: .5rem;
  }
  .btn-tappa {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .75rem 1.6rem;
    font-family: 'Space Mono', monospace; font-size: .68rem; font-weight: 700;
    letter-spacing: .12em; text-decoration: none; text-transform: uppercase;
    border-radius: 2px; transition: all .2s;
  }
  .btn-tappa.indietro {
    color: var(--grigio-chiaro); border: 1px solid rgba(255,107,0,.2); background: transparent;
  }
  .btn-tappa.indietro:hover {
    color: var(--arancio-chiaro); border-color: var(--arancio-bordo); background: var(--arancio-dim);
    transform: translateX(-2px);
  }
  .btn-tappa.avanti {
    color: var(--nero); background: var(--arancio);
    border: 1px solid transparent; box-shadow: 0 4px 20px rgba(255,107,0,.3);
  }
  .btn-tappa.avanti:hover {
    background: var(--arancio-chiaro); transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(255,107,0,.5);
  }

  /* ── Animazioni ── */
  @keyframes fadeDown { from{opacity:0;transform:translateY(-16px);}to{opacity:1;transform:translateY(0);} }
  @keyframes fadeUp   { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);} }
  @keyframes shake    {
    0%,100%{transform:translateX(0);}
    20%{transform:translateX(-6px);}
    40%{transform:translateX(6px);}
    60%{transform:translateX(-4px);}
    80%{transform:translateX(4px);}
  }
  @keyframes pop {
    0%{transform:scale(1);}50%{transform:scale(1.08);}100%{transform:scale(1);}
  }
  .pop { animation: pop .3s ease; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <div class="nav-logo">CRITTOGRAFIA MODERNA</div>
  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="storia.php" class="active">Storia</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<!-- BREADCRUMB -->
<div class="tappa-badge">
  <span>01</span><div class="tappa-linea"></div>
  <span>02</span><div class="tappa-linea"></div>
  <span>03</span><div class="tappa-linea"></div>
  <span class="current">04 · GIOCO</span>
</div>

<!-- HEADER -->
<header>
  <div class="numero-tappa">04</div>
  <h1>Cifra e Decifra <span>il Blocco</span></h1>
  <div class="divisore"></div>
  <p class="sottotitolo">Block Cipher · Chiave Simmetrica · Esperienza Pratica</p>
</header>

<!-- CARD GIOCO -->
<div class="card" id="card-gioco">
  <div class="card-num">01</div>
  <p class="sezione-label">Laboratorio interattivo</p>
  <h3>Come funziona un cifrario a blocchi?</h3>
  <p>
    Inserisci un <em>messaggio</em> e una <em>chiave segreta</em>. Il testo verrà suddiviso in
    <em>blocchi da 3 lettere</em> e ogni blocco sarà cifrato separatamente — esattamente come
    AES elabora blocchi da 128 bit. Usa la stessa chiave per decifrare e recuperare il messaggio originale.
  </p>

  <!-- Input -->
  <div class="input-row">
    <div class="field">
      <label>Messaggio</label>
      <input type="text" id="inp-msg" placeholder="ES: CIAO MONDO" maxlength="24" autocomplete="off" spellcheck="false">
      <span class="hint">// max 24 caratteri · solo lettere</span>
    </div>
    <div class="field">
      <label>Chiave segreta</label>
      <input type="text" id="inp-key" placeholder="ES: KEY o 1234" maxlength="12" autocomplete="off" spellcheck="false">
      <span class="hint">// lettere o numeri · ricordala per decifrare</span>
    </div>
  </div>

  <!-- Bottoni -->
  <div class="btn-row">
    <button class="btn-cifra" onclick="cifra()">▶ Cifra</button>
    <button class="btn-decifra" id="btn-decifra" onclick="decifra()" disabled>◀ Decifra</button>
    <button class="btn-reset" onclick="reset()">↺ Reset</button>
  </div>

  <!-- Blocchi visualizzati -->
  <div id="blocchi-area" class="blocchi-wrap"></div>

  <!-- Risultato finale cifrato -->
  <div class="risultato-box cifrato-box" id="box-cifrato">
    <div class="risultato-label">&gt; Testo cifrato completo</div>
    <div class="risultato-val" id="val-cifrato"></div>
    <div class="risultato-nota">// inserisci la stessa chiave e premi "Decifra" per recuperare il messaggio</div>
  </div>

  <!-- Risultato finale decifrato -->
  <div class="risultato-box decifrato-box" id="box-decifrato">
    <div class="risultato-label">&gt; Messaggio decifrato</div>
    <div class="risultato-val" id="val-decifrato"></div>
    <div class="risultato-nota" id="nota-decifrato"></div>
  </div>

  <!-- Errore chiave sbagliata -->
  <div class="errore-box" id="errore-box">
    <p>⚠ Chiave errata — il testo decifrato non corrisponde al messaggio originale.<br>
    &nbsp;&nbsp;Con una chiave sbagliata, il risultato è incomprensibile. Questo è esattamente il punto.</p>
  </div>
</div>

<!-- CARD SPIEGAZIONE -->
<div class="card" style="animation-delay:.45s">
  <div class="card-num">02</div>
  <p class="sezione-label">Come funziona</p>
  <h3>Il Principio dei Blocchi</h3>
  <p>
    Questo simulatore usa una sostituzione poligrafica basata sulla chiave: ogni lettera del blocco
    viene shiftata di un valore derivato dalla chiave tramite un hash semplice.
    In <em>AES reale</em>, ogni round applica SubBytes, ShiftRows, MixColumns e AddRoundKey —
    ma il principio di fondo è identico: <em>stessa chiave, operazione invertibile</em>.
  </p>

  <div class="spieg-grid">
    <div class="spieg-cell">
      <div class="spieg-num">01</div>
      <div class="spieg-titolo">Divisione</div>
      <div class="spieg-testo">Il messaggio viene spezzato in blocchi di 3 lettere. Se l'ultimo blocco è corto, viene completato con padding.</div>
    </div>
    <div class="spieg-cell">
      <div class="spieg-num">02</div>
      <div class="spieg-titolo">Derivazione chiave</div>
      <div class="spieg-testo">Dalla chiave testuale si ricava una sequenza numerica per ogni posizione del blocco — simulando il key schedule di AES.</div>
    </div>
    <div class="spieg-cell">
      <div class="spieg-num">03</div>
      <div class="spieg-titolo">Cifratura blocco</div>
      <div class="spieg-testo">Ogni lettera viene sostituita applicando lo shift derivato dalla chiave. Lettere diverse, stessa chiave → trasformazione deterministica.</div>
    </div>
    <div class="spieg-cell">
      <div class="spieg-num">04</div>
      <div class="spieg-titolo">Simmetria</div>
      <div class="spieg-testo">La stessa chiave annulla lo shift in senso inverso. Chiave sbagliata = output incomprensibile, non errore — proprio come AES.</div>
    </div>
  </div>
</div>

<!-- NAVIGAZIONE -->
<div class="nav-tappo">
  <a href="Tappa4.php" class="btn-tappa indietro">← Torna alla Teoria</a>
  <a href="Tappa5.php" class="btn-tappa avanti">Tappa Successiva →</a>
</div>

<script>
const ABC = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
const DIM_BLOCCO = 3;
let messaggioOriginale = '';
let testoCifrato = '';
let chiaveUsata = '';

// ── Deriva una sequenza di shift dalla chiave (uno per posizione nel blocco) ──
function derivaShift(chiave, numBlocco) {
  // Semplice hash deterministico per ogni posizione del blocco
  const k = chiave.toUpperCase().replace(/[^A-Z0-9]/g,'');
  const shifts = [];
  for (let pos = 0; pos < DIM_BLOCCO; pos++) {
    let v = 0;
    for (let i = 0; i < k.length; i++) {
      v += k.charCodeAt(i) * (i + 1) * (pos + 2) * (numBlocco + 3);
    }
    // mix aggiuntivo per rendere ogni blocco diverso
    v += numBlocco * 97 + pos * 31;
    shifts.push(((v % 26) + 26) % 26);
  }
  return shifts;
}

// ── Cifra un singolo blocco ──
function cifrablocco(blocco, chiave, numBlocco) {
  const shifts = derivaShift(chiave, numBlocco);
  return blocco.split('').map((c, i) => {
    if (!ABC.includes(c)) return c;
    return ABC[(ABC.indexOf(c) + shifts[i]) % 26];
  }).join('');
}

// ── Decifra un singolo blocco ──
function decifrablocco(blocco, chiave, numBlocco) {
  const shifts = derivaShift(chiave, numBlocco);
  return blocco.split('').map((c, i) => {
    if (!ABC.includes(c)) return c;
    return ABC[((ABC.indexOf(c) - shifts[i]) + 26) % 26];
  }).join('');
}

// ── Suddividi in blocchi da DIM_BLOCCO, padding con 'X' ──
function suddividi(testo) {
  const pulito = testo.toUpperCase().replace(/[^A-Z]/g,'');
  const blocchi = [];
  for (let i = 0; i < pulito.length; i += DIM_BLOCCO) {
    let b = pulito.slice(i, i + DIM_BLOCCO);
    while (b.length < DIM_BLOCCO) b += 'X'; // padding
    blocchi.push(b);
  }
  return blocchi;
}

// ── Rimuovi padding X alla fine ──
function rimuoviPadding(testo, originale) {
  // riporta esattamente la lunghezza del messaggio originale (senza spazi)
  const len = originale.toUpperCase().replace(/[^A-Z]/g,'').length;
  return testo.slice(0, len);
}

// ── Render blocchi nell'area visiva ──
function renderBlocchi(blocchiInput, blocchiOutput, chiave, modalita) {
  const area = document.getElementById('blocchi-area');
  area.innerHTML = '';

  blocchiInput.forEach((bIn, idx) => {
    const bOut = blocchiOutput[idx];
    const row = document.createElement('div');
    row.className = 'blocco-row';

    const labelCifr = modalita === 'cifra' ? 'cifrato' : 'decifrato';
    const classOut  = modalita === 'cifra' ? 'cifrato' : 'decifrato';

    // Calcola shift per mostrare nell'intestazione (solo valore hash sintetico)
    const shifts = derivaShift(chiave, idx);
    const shiftStr = shifts.map(s=>'+'+s).join(' ');

    row.innerHTML = `
      <span class="blocco-idx">B${String(idx+1).padStart(2,'0')}</span>
      <div class="blocco-cell">
        <div class="cell-head">input</div>
        <div class="cell-val">${bIn}</div>
      </div>
      <span class="freccia-blocco">→</span>
      <div class="key-badge">
        <span class="key-badge-label">key</span>
        <span class="key-badge-val">${chiave.slice(0,6).toUpperCase()}</span>
      </div>
      <span class="freccia-blocco" style="font-size:.7rem;opacity:.25;">[${shiftStr}]</span>
      <span class="freccia-blocco">→</span>
      <div class="blocco-cell ${classOut}">
        <div class="cell-head">${labelCifr}</div>
        <div class="cell-val">${bOut}</div>
      </div>
    `;

    area.appendChild(row);

    // Stagger reveal
    setTimeout(() => row.classList.add('visible'), idx * 90 + 60);
  });
}

// ── CIFRA ──
function cifra() {
  const msg = document.getElementById('inp-msg').value.trim();
  const key = document.getElementById('inp-key').value.trim();

  if (!msg || !key) {
    // Shake dei campi vuoti
    if (!msg) document.getElementById('inp-msg').style.borderColor='rgba(255,58,58,.6)';
    if (!key) document.getElementById('inp-key').style.borderColor='rgba(255,58,58,.6)';
    setTimeout(() => {
      document.getElementById('inp-msg').style.borderColor='';
      document.getElementById('inp-key').style.borderColor='';
    }, 800);
    return;
  }

  messaggioOriginale = msg.toUpperCase().replace(/[^A-Z]/g,'');
  chiaveUsata = key;

  const blocchiIn  = suddividi(messaggioOriginale);
  const blocchiOut = blocchiIn.map((b, i) => cifrablocco(b, chiaveUsata, i));

  testoCifrato = blocchiOut.join('');

  renderBlocchi(blocchiIn, blocchiOut, chiaveUsata, 'cifra');

  // Risultato finale
  const boxC = document.getElementById('box-cifrato');
  const valC = document.getElementById('val-cifrato');
  valC.textContent = testoCifrato;
  boxC.classList.add('show');
  valC.classList.add('pop');
  setTimeout(() => valC.classList.remove('pop'), 350);

  // Nascondi decifrato e errore
  document.getElementById('box-decifrato').classList.remove('show');
  document.getElementById('errore-box').classList.remove('show');

  // Abilita bottone decifra
  document.getElementById('btn-decifra').disabled = false;
}

// ── DECIFRA ──
function decifra() {
  const keyTentativo = document.getElementById('inp-key').value.trim();
  if (!keyTentativo || !testoCifrato) return;

  const blocchiIn  = [];
  for (let i = 0; i < testoCifrato.length; i += DIM_BLOCCO) {
    blocchiIn.push(testoCifrato.slice(i, i + DIM_BLOCCO));
  }
  const blocchiOut = blocchiIn.map((b, i) => decifrablocco(b, keyTentativo, i));

  renderBlocchi(blocchiIn, blocchiOut, keyTentativo, 'decifra');

  const testoDec = rimuoviPadding(blocchiOut.join(''), messaggioOriginale);
  const corretto  = testoDec === messaggioOriginale;

  const boxD  = document.getElementById('box-decifrato');
  const valD  = document.getElementById('val-decifrato');
  const notaD = document.getElementById('nota-decifrato');
  const errB  = document.getElementById('errore-box');

  valD.textContent = testoDec;
  boxD.classList.add('show');
  valD.classList.add('pop');
  setTimeout(() => valD.classList.remove('pop'), 350);

  if (corretto) {
    notaD.textContent = '✓ Chiave corretta — messaggio recuperato perfettamente.';
    errB.classList.remove('show');
  } else {
    notaD.textContent = '✗ Chiave errata — il risultato è un testo incomprensibile.';
    errB.classList.add('show');
    // shake
    errB.style.animation = 'none';
    void errB.offsetWidth;
    errB.style.animation = 'shake .4s ease';
  }
}

// ── RESET ──
function reset() {
  document.getElementById('inp-msg').value = '';
  document.getElementById('inp-key').value = '';
  document.getElementById('blocchi-area').innerHTML = '';
  document.getElementById('box-cifrato').classList.remove('show');
  document.getElementById('box-decifrato').classList.remove('show');
  document.getElementById('errore-box').classList.remove('show');
  document.getElementById('btn-decifra').disabled = true;
  messaggioOriginale = ''; testoCifrato = ''; chiaveUsata = '';
}

// Enter su input → cifra
document.getElementById('inp-msg').addEventListener('keydown', e => { if(e.key==='Enter') cifra(); });
document.getElementById('inp-key').addEventListener('keydown', e => { if(e.key==='Enter') { if(testoCifrato) decifra(); else cifra(); } });
</script>
</body>
</html>