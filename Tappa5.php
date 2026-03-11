<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crittografia Asimmetrica & Hash</title>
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
      radial-gradient(ellipse at 25% 0%,   rgba(100, 60, 200, 0.15) 0%, transparent 55%),
      radial-gradient(ellipse at 80% 100%, rgba(212, 168, 64, 0.07) 0%, transparent 50%),
      radial-gradient(ellipse at 60% 45%,  rgba(64, 216, 232, 0.04) 0%, transparent 45%);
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

  /* ── Blueprint grid ── */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
      linear-gradient(rgba(180,140,255,0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(180,140,255,0.04) 1px, transparent 1px),
      linear-gradient(rgba(180,140,255,0.015) 1px, transparent 1px),
      linear-gradient(90deg, rgba(180,140,255,0.015) 1px, transparent 1px);
    background-size: 80px 80px, 80px 80px, 16px 16px, 16px 16px;
    pointer-events: none;
    z-index: 0;
  }

  /* Cerchi decorativi blueprint */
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
    pointer-events: none;
    z-index: 0;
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
    padding: 0.85rem 2.5rem;
    background: rgba(18, 8, 35, 0.92);
    border-bottom: 1px solid var(--viola-bordo);
    backdrop-filter: blur(16px);
    animation: fadeDown 0.6s ease both;
  }

  .nav-logo {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.2rem;
    font-weight: 600;
    letter-spacing: 0.25em;
    text-transform: uppercase;
    color: var(--oro-chiaro);
  }

  .nav-links { display: flex; gap: 0.3rem; }

  .nav-links a {
    text-decoration: none;
    color: var(--grigio-viola);
    font-size: 0.65rem;
    font-weight: 300;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    padding: 0.4rem 0.85rem;
    border: 1px solid transparent;
    transition: all 0.25s;
  }

  .nav-links a:hover {
    color: var(--lilla-chiaro);
    border-color: var(--viola-bordo);
    background: var(--viola-dim);
  }

  .nav-links a.active {
    color: var(--lilla-chiaro);
    border-color: rgba(180,140,255,0.35);
    background: var(--viola-dim);
  }

  /* ── Breadcrumb ── */
  .tappa-badge {
    margin-top: 6.8rem;
    margin-bottom: 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 0.6rem;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    color: var(--grigio-viola);
    font-weight: 300;
    animation: fadeDown 0.6s ease 0.15s both;
  }

  .tappa-badge span.current {
    color: var(--oro-chiaro);
    font-weight: 600;
  }

  .tappa-linea {
    width: 20px; height: 1px;
    background: var(--viola-bordo);
  }

  /* ── Header ── */
  header {
    text-align: center;
    margin-bottom: 3.2rem;
    animation: fadeDown 0.8s ease 0.2s both;
    position: relative;
  }

  /* Emblema geometrico */
  .emblema {
    width: 80px;
    height: 80px;
    margin: 0 auto 1.2rem;
    position: relative;
  }

  .emblema svg {
    width: 100%;
    height: 100%;
    filter: drop-shadow(0 0 16px rgba(212,168,64,0.35));
    animation: rotate-slow 20s linear infinite;
  }

  h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(1.8rem, 5vw, 3.4rem);
    font-weight: 300;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--bianco-perla);
    line-height: 1.1;
    margin-bottom: 0.3rem;
  }

  h1 em {
    font-style: italic;
    color: var(--oro-chiaro);
    font-weight: 300;
  }

  .sottotitolo {
    font-size: 0.68rem;
    font-weight: 300;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--grigio-viola);
    margin-top: 0.4rem;
  }

  .divisore {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    justify-content: center;
    margin: 1rem auto;
    width: 280px;
  }

  .divisore::before,
  .divisore::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--oro-bordo));
  }

  .divisore::after {
    background: linear-gradient(90deg, var(--oro-bordo), transparent);
  }

  .divisore-rombo {
    width: 6px; height: 6px;
    background: var(--oro);
    transform: rotate(45deg);
    flex-shrink: 0;
    opacity: 0.7;
  }

  /* ── Card ── */
  .card {
    background: var(--viola-card);
    border: 1px solid var(--viola-bordo);
    border-radius: 2px;
    padding: 2.2rem 2.4rem;
    width: 100%;
    max-width: 800px;
    box-shadow:
      0 0 0 1px rgba(180,140,255,0.04),
      0 24px 70px rgba(0, 0, 0, 0.6);
    animation: fadeUp 0.8s ease 0.3s both;
    position: relative;
    margin-bottom: 1.8rem;
    overflow: hidden;
  }

  /* Angoli art-deco */
  .card::before {
    content: '';
    position: absolute;
    top: 12px; left: 12px;
    width: 24px; height: 24px;
    border-top: 1px solid var(--oro-bordo);
    border-left: 1px solid var(--oro-bordo);
  }

  .card-corner-br {
    position: absolute;
    bottom: 12px; right: 12px;
    width: 24px; height: 24px;
    border-bottom: 1px solid var(--oro-bordo);
    border-right: 1px solid var(--oro-bordo);
  }

  /* Linea oro superiore */
  .card-linea-top {
    position: absolute;
    top: 0; left: 10%; right: 10%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--oro), transparent);
    opacity: 0.4;
  }

  .sezione-label {
    font-size: 0.58rem;
    font-weight: 600;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    color: var(--oro-chiaro);
    margin-bottom: 0.7rem;
    opacity: 0.8;
    display: flex;
    align-items: center;
    gap: 0.7rem;
  }

  .sezione-label::before {
    content: '◆';
    font-size: 0.45rem;
    color: var(--oro);
  }

  .card h3 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.55rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    color: var(--bianco-perla);
    margin-bottom: 1rem;
    line-height: 1.25;
  }

  .card h3 em {
    font-style: italic;
    color: var(--lilla-chiaro);
  }

  .card p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    font-weight: 300;
    line-height: 1.9;
    color: #c0b8d8;
    margin-bottom: 0.9rem;
  }

  .card p em { color: var(--lilla-chiaro); font-style: italic; }
  .card p strong { color: var(--bianco-perla); font-weight: 600; }
  .card p:last-child { margin-bottom: 0; }

  .divisore-card {
    width: 100%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--viola-bordo), transparent);
    margin: 1.6rem 0;
  }

  /* ── Schema chiave pubblica/privata ── */
  .schema-asimm {
    display: flex;
    align-items: stretch;
    gap: 0;
    margin: 1.5rem 0;
    border: 1px solid var(--viola-bordo);
    border-radius: 2px;
    overflow: hidden;
  }

  .schema-col {
    flex: 1;
    padding: 1.2rem 1.3rem;
    background: rgba(0,0,0,0.25);
    border-right: 1px solid var(--viola-bordo);
  }

  .schema-col:last-child { border-right: none; }
  .schema-col.pubblica { background: rgba(180,140,255,0.06); }
  .schema-col.privata  { background: rgba(212,168,64,0.06); }
  .schema-col.centro   { background: rgba(0,0,0,0.35); flex: 0.6; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.5rem; }

  .schema-titolo {
    font-size: 0.58rem;
    font-weight: 600;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    margin-bottom: 0.6rem;
  }

  .schema-col.pubblica .schema-titolo { color: var(--lilla); }
  .schema-col.privata  .schema-titolo { color: var(--oro-chiaro); }
  .schema-col.centro   .schema-titolo { color: var(--grigio-viola); font-size: 0.52rem; text-align: center; }

  .schema-val {
    font-family: 'DM Mono', monospace;
    font-size: 0.72rem;
    color: var(--grigio-viola);
    line-height: 1.6;
    word-break: break-all;
  }

  .schema-col.pubblica .schema-val { color: var(--lilla-chiaro); }
  .schema-col.privata  .schema-val { color: var(--oro-chiaro); }

  .schema-freccia {
    font-size: 1.4rem;
    color: var(--grigio-viola);
    opacity: 0.4;
    text-align: center;
    line-height: 1;
  }

  .schema-operazione {
    font-size: 0.58rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--grigio-viola);
    opacity: 0.5;
    text-align: center;
  }

  /* ── Griglia algoritmi ── */
  .algo-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1px;
    background: var(--viola-bordo);
    border: 1px solid var(--viola-bordo);
    border-radius: 2px;
    overflow: hidden;
    margin-top: 1.2rem;
  }

  .algo-box {
    background: var(--viola-card);
    padding: 1.3rem 1.4rem;
    transition: background 0.2s;
    position: relative;
  }

  .algo-box:hover { background: rgba(180,140,255,0.08); }

  .algo-box::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--oro-bordo), transparent);
    opacity: 0;
    transition: opacity 0.2s;
  }

  .algo-box:hover::after { opacity: 1; }

  .algo-icona {
    font-size: 1.3rem;
    margin-bottom: 0.5rem;
    filter: drop-shadow(0 0 8px rgba(180,140,255,0.5));
  }

  .algo-base {
    font-family: 'DM Mono', monospace;
    font-size: 0.55rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--grigio-viola);
    margin-bottom: 0.2rem;
    opacity: 0.7;
  }

  .algo-nome {
    font-family: 'Josefin Sans', sans-serif;
    font-size: 0.88rem;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--lilla-chiaro);
    margin-bottom: 0.4rem;
  }

  .algo-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.3rem;
    margin-bottom: 0.5rem;
  }

  .tag {
    font-family: 'DM Mono', monospace;
    font-size: 0.55rem;
    letter-spacing: 0.07em;
    padding: 0.15rem 0.45rem;
    border-radius: 1px;
    border: 1px solid var(--viola-bordo);
    color: var(--lilla);
    background: rgba(180,140,255,0.06);
  }

  .tag.oro {
    color: var(--oro-chiaro);
    background: var(--oro-dim);
    border-color: var(--oro-bordo);
  }

  .algo-desc {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.92rem;
    font-weight: 300;
    color: #a898c8;
    line-height: 1.6;
  }

  /* ── Schema matematico RSA ── */
  .math-box {
    background: rgba(0,0,0,0.4);
    border: 1px solid var(--oro-bordo);
    border-radius: 2px;
    padding: 1.3rem 1.5rem;
    margin: 1.2rem 0;
    display: flex;
    flex-direction: column;
    gap: 0.7rem;
  }

  .math-titolo {
    font-size: 0.58rem;
    font-weight: 600;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--oro-chiaro);
    opacity: 0.7;
  }

  .math-riga {
    display: flex;
    align-items: baseline;
    gap: 1rem;
    flex-wrap: wrap;
  }

  .math-label {
    font-family: 'DM Mono', monospace;
    font-size: 0.62rem;
    letter-spacing: 0.1em;
    color: var(--grigio-viola);
    min-width: 100px;
    opacity: 0.7;
  }

  .math-formula {
    font-family: 'DM Mono', monospace;
    font-size: 0.82rem;
    letter-spacing: 0.05em;
    color: var(--oro-chiaro);
  }

  .math-sep {
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--oro-bordo), transparent);
  }

  /* ── Hash visual ── */
  .hash-demo {
    background: rgba(0,0,0,0.45);
    border: 1px solid rgba(64,216,232,0.2);
    border-radius: 2px;
    overflow: hidden;
    margin: 1.2rem 0;
  }

  .hash-demo-header {
    background: rgba(64,216,232,0.07);
    border-bottom: 1px solid rgba(64,216,232,0.15);
    padding: 0.5rem 1rem;
    font-family: 'DM Mono', monospace;
    font-size: 0.58rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--ciano-hash);
    opacity: 0.75;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .hash-demo-header::before { content: '∑'; font-size: 0.9rem; opacity: 0.6; }

  .hash-demo-body {
    padding: 1rem 1.2rem;
    display: flex;
    flex-direction: column;
    gap: 0.55rem;
  }

  .hash-riga {
    display: grid;
    grid-template-columns: 100px 1fr;
    gap: 0.8rem;
    align-items: start;
    flex-wrap: wrap;
  }

  .hash-label {
    font-family: 'DM Mono', monospace;
    font-size: 0.62rem;
    letter-spacing: 0.1em;
    color: var(--grigio-viola);
    text-transform: uppercase;
    opacity: 0.65;
    padding-top: 0.05rem;
  }

  .hash-val {
    font-family: 'DM Mono', monospace;
    font-size: 0.73rem;
    letter-spacing: 0.04em;
    word-break: break-all;
    line-height: 1.5;
  }

  .hash-val.input  { color: var(--bianco-perla); }
  .hash-val.output { color: var(--ciano-hash); text-shadow: 0 0 8px rgba(64,216,232,0.25); }
  .hash-val.diff   { color: var(--rosso-no); text-shadow: 0 0 8px rgba(255,85,102,0.2); }

  .hash-sep {
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(64,216,232,0.15), transparent);
  }

  /* ── Griglia hash ── */
  .hash-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1px;
    background: rgba(64,216,232,0.1);
    border: 1px solid rgba(64,216,232,0.15);
    border-radius: 2px;
    overflow: hidden;
    margin-top: 1.2rem;
  }

  .hash-box {
    background: var(--viola-card);
    padding: 1.3rem 1.4rem;
    transition: background 0.2s;
  }

  .hash-box:hover { background: rgba(64,216,232,0.05); }

  .hash-box .algo-base { color: var(--ciano-hash); }
  .hash-box .algo-nome { color: #90e8f0; }
  .hash-box .tag { color: var(--ciano-hash); background: rgba(64,216,232,0.06); border-color: rgba(64,216,232,0.2); }

  .stato-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-family: 'DM Mono', monospace;
    font-size: 0.52rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    margin-bottom: 0.4rem;
    padding: 0.15rem 0.45rem;
    border-radius: 1px;
  }

  .stato-badge::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    flex-shrink: 0;
  }

  .stato-badge.ok   { color: var(--verde-ok); background: rgba(80,224,160,0.08); border: 1px solid rgba(80,224,160,0.2); }
  .stato-badge.ok::before   { background: var(--verde-ok); box-shadow: 0 0 5px rgba(80,224,160,0.5); }
  .stato-badge.warn { color: #f0c050; background: rgba(240,192,80,0.08); border: 1px solid rgba(240,192,80,0.2); }
  .stato-badge.warn::before { background: #f0c050; box-shadow: 0 0 5px rgba(240,192,80,0.5); }
  .stato-badge.ko   { color: var(--rosso-no); background: rgba(255,85,102,0.08); border: 1px solid rgba(255,85,102,0.2); }
  .stato-badge.ko::before   { background: var(--rosso-no); box-shadow: 0 0 5px rgba(255,85,102,0.5); }

  /* ── Proprietà hash ── */
  .props-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
    margin-top: 1.2rem;
  }

  .prop-box {
    border: 1px solid var(--viola-bordo);
    border-radius: 2px;
    padding: 1rem 1.1rem;
    background: rgba(0,0,0,0.25);
    position: relative;
    overflow: hidden;
    transition: all 0.2s;
  }

  .prop-box:hover {
    background: rgba(64,216,232,0.05);
    border-color: rgba(64,216,232,0.25);
    transform: translateY(-2px);
  }

  .prop-num {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2rem;
    font-weight: 300;
    color: var(--viola-bordo);
    line-height: 1;
    position: absolute;
    top: 0.5rem; right: 0.8rem;
    letter-spacing: -0.02em;
  }

  .prop-nome {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--ciano-hash);
    margin-bottom: 0.4rem;
  }

  .prop-desc {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.9rem;
    font-weight: 300;
    color: #a898c8;
    line-height: 1.55;
  }

  /* ── Tabella confronto ── */
  .table-wrap {
    margin-top: 1.2rem;
    border: 1px solid var(--viola-bordo);
    border-radius: 2px;
    overflow: hidden;
  }

  table {
    width: 100%;
    border-collapse: collapse;
  }

  thead tr {
    background: rgba(180,140,255,0.08);
    border-bottom: 1px solid var(--viola-bordo);
  }

  thead th {
    font-size: 0.58rem;
    font-weight: 600;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--lilla);
    padding: 0.65rem 1rem;
    text-align: left;
  }

  tbody tr {
    border-bottom: 1px solid rgba(180,140,255,0.06);
    transition: background 0.15s;
  }

  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: rgba(180,140,255,0.04); }

  tbody td {
    padding: 0.65rem 1rem;
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.95rem;
    font-weight: 300;
    color: #a898c8;
  }

  tbody td:first-child {
    font-family: 'DM Mono', monospace;
    font-size: 0.78rem;
    font-weight: 400;
    color: var(--lilla-chiaro);
    letter-spacing: 0.05em;
  }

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
    padding: 0.8rem 1.8rem;
    font-size: 0.65rem;
    font-weight: 600;
    letter-spacing: 0.22em;
    text-decoration: none;
    text-transform: uppercase;
    border-radius: 2px;
    transition: all 0.25s;
    position: relative;
  }

  .btn-tappa.indietro {
    color: var(--grigio-viola);
    border: 1px solid var(--viola-bordo);
    background: transparent;
  }

  .btn-tappa.indietro:hover {
    color: var(--lilla-chiaro);
    border-color: rgba(180,140,255,0.4);
    background: var(--viola-dim);
    transform: translateX(-2px);
  }

  .btn-tappa.avanti {
    color: var(--viola);
    background: linear-gradient(135deg, var(--oro-chiaro), var(--oro));
    border: 1px solid transparent;
    box-shadow: 0 4px 20px rgba(212,168,64,0.25);
  }

  .btn-tappa.avanti:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(212,168,64,0.4);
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

  @keyframes rotate-slow {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
  }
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
  <span>I</span>
  <div class="tappa-linea"></div>
  <span>II</span>
  <div class="tappa-linea"></div>
  <span>III</span>
  <div class="tappa-linea"></div>
  <span>IV</span>
  <div class="tappa-linea"></div>
  <span class="current">V</span>
  <div class="tappa-linea"></div>
  <span>VI</span>
</div>

<!-- HEADER -->
<header>
  <div class="emblema">
    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
      <!-- Esagono esterno -->
      <polygon points="40,4 72,22 72,58 40,76 8,58 8,22"
               stroke="rgba(212,168,64,0.5)" stroke-width="1" fill="none"/>
      <!-- Esagono interno -->
      <polygon points="40,16 62,28 62,52 40,64 18,52 18,28"
               stroke="rgba(180,140,255,0.35)" stroke-width="0.5" fill="none"/>
      <!-- Cerchio centrale -->
      <circle cx="40" cy="40" r="12"
              stroke="rgba(212,168,64,0.6)" stroke-width="1" fill="none"/>
      <circle cx="40" cy="40" r="4"
              fill="rgba(212,168,64,0.5)"/>
      <!-- Linee -->
      <line x1="40" y1="4"  x2="40" y2="28" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
      <line x1="40" y1="52" x2="40" y2="76" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
      <line x1="8"  y1="22" x2="28" y2="34" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
      <line x1="52" y1="46" x2="72" y2="58" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
      <line x1="72" y1="22" x2="52" y2="34" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
      <line x1="28" y1="46" x2="8"  y2="58" stroke="rgba(212,168,64,0.25)" stroke-width="0.5"/>
    </svg>
  </div>
  <h1>Crittografia <em>Asimmetrica</em><br>& Funzioni Hash</h1>
  <div class="divisore"><div class="divisore-rombo"></div></div>
  <p class="sottotitolo">Chiave Pubblica · Chiave Privata · Integrità · Firme Digitali</p>
</header>

<!-- CARD 1 — Intro -->
<div class="card">
  <div class="card-linea-top"></div>
  <div class="card-corner-br"></div>
  <p class="sezione-label">Introduzione</p>
  <h3>Il Problema dello Scambio di Chiavi</h3>
  <p>
    Per millenni la crittografia ha sofferto di un paradosso fondamentale: per comunicare in
    modo sicuro occorre condividere una chiave segreta, ma per farlo in modo sicuro serve già
    un canale protetto. Nel 1976 Diffie e Hellman spezzano questo circolo vizioso introducendo
    la <em>crittografia a chiave pubblica</em> — un'idea tanto semplice quanto rivoluzionaria.
  </p>
  <p>
    Ogni utente genera una <em>coppia di chiavi matematicamente correlate</em>: la chiave
    pubblica, liberamente distribuibile, serve a cifrare; la chiave privata, custodita
    gelosamente, serve a decifrare. Chiunque può scrivere, solo il destinatario può leggere.
  </p>

  <div class="schema-asimm">
    <div class="schema-col pubblica">
      <div class="schema-titolo">������ Chiave Pubblica</div>
      <div class="schema-val">-----BEGIN PUBLIC KEY-----<br>MIIBIjANBgkqhkiG9w0B<br>AQEFAAOCAQ8AMIIBC<br>gKCAQEA2a8vSp3...<br>-----END PUBLIC KEY-----</div>
    </div>
    <div class="schema-col centro">
      <div class="schema-freccia">↓</div>
      <div class="schema-titolo">Cifratura</div>
      <div class="schema-freccia">↓</div>
      <div style="width:30px;height:1px;background:var(--viola-bordo)"></div>
      <div class="schema-freccia">↓</div>
      <div class="schema-titolo">Decifratura</div>
      <div class="schema-freccia">↓</div>
    </div>
    <div class="schema-col privata">
      <div class="schema-titolo">������ Chiave Privata</div>
      <div class="schema-val">-----BEGIN PRIVATE KEY-----<br>MIIEvQIBADANBgkqhki<br>G9w0BAQEFAASCBKcw<br>[SEGRETO ASSOLUTO]<br>-----END PRIVATE KEY-----</div>
    </div>
  </div>
</div>

<!-- CARD 2 — RSA -->
<div class="card">
  <div class="card-linea-top"></div>
  <div class="card-corner-br"></div>
  <p class="sezione-label">Il Fondamento Matematico</p>
  <h3>RSA — La <em>Fattorizzazione</em> come Sicurezza</h3>
  <p>
    RSA (Rivest, Shamir, Adleman — 1977) è il primo algoritmo asimmetrico pratico.
    La sua sicurezza si basa su un problema matematico semplice da eseguire in un senso
    ma <em>computazionalmente intrattabile</em> nell'altro: moltiplicare due numeri primi
    enormi è banale; fattorizzare il loro prodotto richiede tempo astronomico.
  </p>

  <div class="math-box">
    <div class="math-titolo">◆ Schema di generazione chiavi RSA</div>
    <div class="math-riga">
      <span class="math-label">Scegli p, q</span>
      <span class="math-formula">p = 61,  q = 53  (numeri primi grandi)</span>
    </div>
    <div class="math-riga">
      <span class="math-label">Calcola n</span>
      <span class="math-formula">n = p × q = 3233  (modulo pubblico)</span>
    </div>
    <div class="math-riga">
      <span class="math-label">Funzione φ(n)</span>
      <span class="math-formula">φ(n) = (p−1)(q−1) = 3120</span>
    </div>
    <div class="math-sep"></div>
    <div class="math-riga">
      <span class="math-label">Chiave pubblica</span>
      <span class="math-formula">e = 17  →  (n, e) = (3233, 17)</span>
    </div>
    <div class="math-riga">
      <span class="math-label">Chiave privata</span>
      <span class="math-formula">d = 2753  →  e × d ≡ 1 (mod φ(n))</span>
    </div>
    <div class="math-sep"></div>
    <div class="math-riga">
      <span class="math-label">Cifratura</span>
      <span class="math-formula">c = mᵉ mod n</span>
    </div>
    <div class="math-riga">
      <span class="math-label">Decifratura</span>
      <span class="math-formula">m = cᵈ mod n</span>
    </div>
  </div>
</div>

<!-- CARD 3 — Algoritmi asimmetrici -->
<div class="card">
  <div class="card-linea-top"></div>
  <div class="card-corner-br"></div>
  <p class="sezione-label">Algoritmi Principali</p>
  <h3>Il Pantheon della Crittografia <em>Asimmetrica</em></h3>

  <div class="algo-grid">
    <div class="algo-box">
      <div class="stato-badge ok">Sicuro</div>
      <div class="algo-icona">������</div>
      <div class="algo-base">Fattorizzazione intera</div>
      <div class="algo-nome">RSA</div>
      <div class="algo-tags">
        <span class="tag">2048–4096 bit</span>
        <span class="tag oro">1977</span>
      </div>
      <div class="algo-desc">Pietra angolare della PKI. Usato in TLS, SSH, firma digitale e certificati X.509. Sicuro con chiavi ≥2048 bit; 4096 bit consigliato per dati a lungo termine.</div>
    </div>
    <div class="algo-box">
      <div class="stato-badge ok">Sicuro</div>
      <div class="algo-icona">〰️</div>
      <div class="algo-base">Logaritmo discreto su curve ellittiche</div>
      <div class="algo-nome">ECC / ECDSA</div>
      <div class="algo-tags">
        <span class="tag">256–521 bit</span>
        <span class="tag oro">1985</span>
      </div>
      <div class="algo-desc">Stessa sicurezza di RSA con chiavi 10× più corte. Ideale per dispositivi mobili ed embedded. Usato in Bitcoin, TLS moderno e passaporti elettronici.</div>
    </div>
    <div class="algo-box">
      <div class="stato-badge ok">Sicuro</div>
      <div class="algo-icona">������</div>
      <div class="algo-base">Problema Diffie-Hellman</div>
      <div class="algo-nome">ECDH</div>
      <div class="algo-tags">
        <span class="tag">256 bit</span>
        <span class="tag oro">Scambio chiavi</span>
      </div>
      <div class="algo-desc">Diffie-Hellman su curve ellittiche. Permette a due parti di derivare un segreto condiviso su canale pubblico. Base di TLS 1.3, Signal Protocol e WireGuard.</div>
    </div>
    <div class="algo-box">
      <div class="stato-badge ok">Sicuro</div>
      <div class="algo-icona">✍️</div>
      <div class="algo-base">Curva Edwards25519</div>
      <div class="algo-nome">Ed25519</div>
      <div class="algo-tags">
        <span class="tag">255 bit</span>
        <span class="tag oro">Firme</span>
      </div>
      <div class="algo-desc">Algoritmo di firma digitale ultra-veloce e resistente agli attacchi timing. Progettato da Bernstein. Adottato da SSH, GPG, TLS 1.3 e sistemi blockchain moderni.</div>
    </div>
  </div>
</div>

<!-- CARD 4 — Funzioni Hash -->
<div class="card">
  <div class="card-linea-top"></div>
  <div class="card-corner-br"></div>
  <p class="sezione-label">Funzioni Hash Crittografiche</p>
  <h3>Un'Impronta Digitale <em>Inimitabile</em></h3>
  <p>
    Una funzione hash crittografica trasforma un input di lunghezza arbitraria in un output
    di lunghezza fissa — il <em>digest</em>. L'operazione è a senso unico: impossibile risalire
    all'input dato l'output. Qualsiasi modifica al messaggio, anche di un solo bit, produce
    un digest completamente diverso: il cosiddetto <em>effetto valanga</em>.
  </p>

  <!-- Demo effetto valanga -->
  <div class="hash-demo">
    <div class="hash-demo-header">SHA-256 — effetto valanga</div>
    <div class="hash-demo-body">
      <div class="hash-riga">
        <span class="hash-label">Input A</span>
        <span class="hash-val input">Crittografia</span>
      </div>
      <div class="hash-riga">
        <span class="hash-label">Hash A</span>
        <span class="hash-val output">7f3a9c2b1e8d4f06a5b7c4d3e2f1a0b9<br>c8d7e6f5a4b3c2d1e0f9a8b7c6d5e4f3</span>
      </div>
      <div class="hash-sep"></div>
      <div class="hash-riga">
        <span class="hash-label">Input B</span>
        <span class="hash-val input">crittografia <span style="color:var(--rosso-no)">(c minuscola)</span></span>
      </div>
      <div class="hash-riga">
        <span class="hash-label">Hash B</span>
        <span class="hash-val diff">a1f8b3c9d2e7f04506a6b8c5d4e3f2a1<br>b9c8d7e6f5a4b3c2d1e0f9a8b7c6d5e4</span>
      </div>
      <div class="hash-sep"></div>
      <div class="hash-riga">
        <span class="hash-label">Bit diversi</span>
        <span class="hash-val" style="color:var(--grigio-viola);font-size:0.65rem">≈ 128 bit su 256 (50%) — completamente imprevedibile</span>
      </div>
    </div>
  </div>

  <!-- Proprietà fondamentali -->
  <div class="divisore-card"></div>
  <p class="sezione-label">Proprietà Fondamentali</p>

  <div class="props-grid">
    <div class="prop-box">
      <div class="prop-num">I</div>
      <div class="prop-nome">Pre-image Resistance</div>
      <div class="prop-desc">Dato un hash h, è computazionalmente impossibile trovare un messaggio m tale che H(m) = h.</div>
    </div>
    <div class="prop-box">
      <div class="prop-num">II</div>
      <div class="prop-nome">Second Pre-image</div>
      <div class="prop-desc">Dato m₁, è impossibile trovare m₂ ≠ m₁ tale che H(m₁) = H(m₂). Garantisce integrità.</div>
    </div>
    <div class="prop-box">
      <div class="prop-num">III</div>
      <div class="prop-nome">Collision Resistance</div>
      <div class="prop-desc">Impossibile trovare qualsiasi coppia (m₁, m₂) con m₁ ≠ m₂ e H(m₁) = H(m₂).</div>
    </div>
    <div class="prop-box">
      <div class="prop-num">IV</div>
      <div class="prop-nome">Effetto Valanga</div>
      <div class="prop-desc">Modificare anche un solo bit dell'input produce un output completamente diverso e imprevedibile.</div>
    </div>
  </div>

  <!-- Algoritmi hash -->
  <div class="divisore-card"></div>
  <p class="sezione-label">Algoritmi Hash</p>

  <div class="hash-grid">
    <div class="hash-box">
      <div class="stato-badge ko">Compromesso</div>
      <div class="algo-base">Hash · 128-bit</div>
      <div class="algo-nome">MD5</div>
      <div class="algo-tags">
        <span class="tag">128 bit</span>
        <span class="tag">1992</span>
      </div>
      <div class="algo-desc">Collisioni trovate nel 2004. Non usare per sicurezza — ancora utile come checksum non crittografico.</div>
    </div>
    <div class="hash-box">
      <div class="stato-badge ko">Compromesso</div>
      <div class="algo-base">Hash · 160-bit</div>
      <div class="algo-nome">SHA-1</div>
      <div class="algo-tags">
        <span class="tag">160 bit</span>
        <span class="tag">1995</span>
      </div>
      <div class="algo-desc">Collisione pratica dimostrata da Google nel 2017 (SHAttered). Proibito in TLS e certificati dal 2017.</div>
    </div>
    <div class="hash-box">
      <div class="stato-badge ok">Sicuro</div>
      <div class="algo-base">Hash · 256-bit</div>
      <div class="algo-nome">SHA-256</div>
      <div class="algo-tags">
        <span class="tag">256 bit</span>
        <span class="tag">2001</span>
      </div>
      <div class="algo-desc">Standard mondiale. Usato in Bitcoin, TLS, firma digitale e certificati. Parte della famiglia SHA-2.</div>
    </div>
    <div class="hash-box">
      <div class="stato-badge ok">Sicuro</div>
      <div class="algo-base">Hash · Nuova architettura</div>
      <div class="algo-nome">SHA-3</div>
      <div class="algo-tags">
        <span class="tag">224–512 bit</span>
        <span class="tag">2015</span>
      </div>
      <div class="algo-desc">Basato su Keccak, architettura sponge completamente diversa da SHA-2. Resistente ad attacchi di estensione di lunghezza.</div>
    </div>
    <div class="hash-box">
      <div class="stato-badge ok">Sicuro</div>
      <div class="algo-base">Password Hashing</div>
      <div class="algo-nome">bcrypt</div>
      <div class="algo-tags">
        <span class="tag">cost factor</span>
        <span class="tag">1999</span>
      </div>
      <div class="algo-desc">Progettato lento per resistere al brute-force. Il cost factor è regolabile per adattarsi alla potenza hardware. Ancora ampiamente usato per password.</div>
    </div>
    <div class="hash-box">
      <div class="stato-badge ok">Sicuro</div>
      <div class="algo-base">Password Hashing</div>
      <div class="algo-nome">Argon2</div>
      <div class="algo-tags">
        <span class="tag">memory-hard</span>
        <span class="tag">2015</span>
      </div>
      <div class="algo-desc">Vincitore del Password Hashing Competition 2015. Memory-hard: resiste agli attacchi GPU e ASIC. Scelta raccomandata per hashing password nel 2024.</div>
    </div>
  </div>
</div>

<!-- CARD 5 — Firme digitali -->
<div class="card">
  <div class="card-linea-top"></div>
  <div class="card-corner-br"></div>
  <p class="sezione-label">Mettere tutto insieme</p>
  <h3>Firme Digitali: Hash + <em>Chiave Privata</em></h3>
  <p>
    Una firma digitale combina hash e crittografia asimmetrica per garantire
    <em>autenticità</em> (il messaggio viene davvero da chi dice), <em>integrità</em>
    (non è stato alterato) e <em>non ripudio</em> (il mittente non può negare di averlo inviato).
  </p>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Algoritmo</th>
          <th>Base matematica</th>
          <th>Output</th>
          <th>Uso principale</th>
          <th>Stato</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>RSA-PKCS1</td>
          <td>Fattorizzazione</td>
          <td>2048+ bit</td>
          <td>TLS, S/MIME</td>
          <td><span class="stato-badge warn" style="font-size:0.5rem">Legacy</span></td>
        </tr>
        <tr>
          <td>RSA-PSS</td>
          <td>Fattorizzazione</td>
          <td>2048+ bit</td>
          <td>TLS 1.3, firma</td>
          <td><span class="stato-badge ok" style="font-size:0.5rem">Sicuro</span></td>
        </tr>
        <tr>
          <td>ECDSA</td>
          <td>Curva ellittica</td>
          <td>512 bit</td>
          <td>TLS, Bitcoin</td>
          <td><span class="stato-badge ok" style="font-size:0.5rem">Sicuro</span></td>
        </tr>
        <tr>
          <td>Ed25519</td>
          <td>Edwards25519</td>
          <td>512 bit</td>
          <td>SSH, GPG, Signal</td>
          <td><span class="stato-badge ok" style="font-size:0.5rem">Best practice</span></td>
        </tr>
        <tr>
          <td>CRYSTALS-Dilithium</td>
          <td>Reticoli modulari</td>
          <td>2420+ bit</td>
          <td>Post-quantum</td>
          <td><span class="stato-badge ok" style="font-size:0.5rem">Standard NIST 2024</span></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- NAVIGAZIONE -->
<div class="nav-tappo">
  <a href="Cifrario50.php" class="btn-tappa avanti">Gioca</a>
  <a href="Cifrario51.php" class="btn-tappa avanti">HASH</a>
</div>

</body>
</html>