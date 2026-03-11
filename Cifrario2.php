<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Antica — Il Decifratore di Vigenère</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@400;600&family=IM+Fell+English:ital@0;1&family=DM+Mono:ital,wght@0,300;0,400;1,300&display=swap" rel="stylesheet">
<style>
:root {
  --oro: #c8992a;
  --oro-chiaro: #f0c050;
  --inchiostro-blu: #0d1520;
  --blu-scuro: #111c2e;
  --blu-medio: #1a2d48;
  --blu-bordo: rgba(90,130,180,0.25);
  --blu-accento: #4a7ab5;
  --blu-chiaro: #7aabdf;
  --pergamena: #e8dfc8;
  --pergamena-scura: #c8b898;
  --verde: #4fc98a;
  --rosso: #c0392b;
  --rosso-chiaro: #e05050;
  --ambra: #e09830;
}

*{box-sizing:border-box;margin:0;padding:0;}

body {
  background-color: var(--inchiostro-blu);
  background-image:
    radial-gradient(ellipse at 15% 10%, rgba(74,122,181,0.1) 0%, transparent 55%),
    radial-gradient(ellipse at 85% 90%, rgba(139,32,32,0.08) 0%, transparent 50%),
    url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%234a7ab5' fill-opacity='0.03'%3E%3Cpath d='M40 0 L42 38 L80 40 L42 42 L40 80 L38 42 L0 40 L38 38 Z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"),
    url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%234a7ab5' fill-opacity='0.025'%3E%3Ccircle cx='20' cy='20' r='1'/%3E%3C/g%3E%3C/svg%3E");
  color: var(--pergamena);
  font-family: 'Cinzel', serif;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 2rem 1rem 5rem;
}

/* ── NAVBAR ── */
nav {
  position: fixed;
  top:0;left:0;right:0;z-index:200;
  display:flex;justify-content:space-between;align-items:center;
  padding:0.9rem 2.5rem;
  background:rgba(10,14,22,0.92);
  border-bottom:1px solid var(--blu-bordo);
  backdrop-filter:blur(12px);
  animation:fadeDown 0.6s ease both;
}
.nav-logo {
  font-family:'Cinzel Decorative',serif;
  font-size:0.95rem;font-weight:700;
  background:linear-gradient(135deg,var(--oro-chiaro),var(--oro));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;
  background-clip:text;letter-spacing:0.1em;
}
.nav-links{display:flex;gap:0.3rem;}
.nav-links a {
  text-decoration:none;color:var(--pergamena-scura);
  font-size:0.7rem;font-weight:600;
  letter-spacing:0.18em;text-transform:uppercase;
  padding:0.45rem 0.9rem;border-radius:3px;
  border:1px solid transparent;transition:all 0.25s;
}
.nav-links a:hover{color:var(--blu-chiaro);border-color:var(--blu-bordo);background:rgba(74,122,181,0.1);}
.nav-links a.active{color:var(--blu-chiaro);border-color:rgba(74,122,181,0.4);background:rgba(74,122,181,0.12);}

/* ── BREADCRUMB ── */
.tappa-badge {
  margin-top:6.5rem;margin-bottom:1.2rem;
  display:flex;align-items:center;justify-content:center;gap:0.5rem;
  font-size:0.65rem;letter-spacing:0.25em;text-transform:uppercase;
  color:var(--pergamena-scura);opacity:0.7;
  animation:fadeDown 0.6s ease 0.15s both;
}
.tappa-badge .current{color:var(--blu-chiaro);opacity:1;font-weight:700;}
.tappa-linea{width:30px;height:1px;background:var(--blu-bordo);}

/* ── HEADER ── */
header {
  text-align:center;margin-bottom:2.5rem;
  animation:fadeDown 0.8s ease 0.2s both;
}
.icona-header {
  font-size:2.5rem;line-height:1;margin-bottom:0.6rem;
  filter:drop-shadow(0 0 14px rgba(74,122,181,0.5));
  animation:shimmer-blu 4s ease infinite;
}
h1 {
  font-family:'Cinzel Decorative',serif;
  font-size:clamp(1.2rem,3.8vw,2.2rem);font-weight:900;
  background:linear-gradient(135deg,#a8d0f8 0%,var(--blu-chiaro) 40%,var(--blu-accento) 100%);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  letter-spacing:0.08em;margin-bottom:0.3rem;
}
.sottotitolo {
  font-family:'IM Fell English',serif;font-style:italic;
  color:var(--pergamena-scura);font-size:0.95rem;opacity:0.8;
}
.divisore {
  width:220px;height:1px;
  background:linear-gradient(90deg,transparent,var(--blu-accento),transparent);
  margin:0.9rem auto;opacity:0.5;
}
.ornamento{display:flex;align-items:center;justify-content:center;gap:0.8rem;margin:0.3rem 0;}
.ornamento::before,.ornamento::after{content:'';width:60px;height:1px;background:linear-gradient(90deg,transparent,rgba(74,122,181,0.5));}
.ornamento::after{background:linear-gradient(90deg,rgba(74,122,181,0.5),transparent);}
.ornamento-punto{width:5px;height:5px;border-radius:50%;background:var(--blu-accento);opacity:0.7;}

/* ── CARD BASE ── */
.card {
  background:linear-gradient(160deg,var(--blu-medio) 0%,var(--blu-scuro) 100%);
  border:1px solid var(--blu-bordo);border-radius:4px;
  padding:2rem 2.2rem;
  width:100%;max-width:820px;
  box-shadow:0 0 0 1px rgba(74,122,181,0.07),0 20px 60px rgba(0,0,0,0.7),inset 0 1px 0 rgba(74,122,181,0.1);
  animation:fadeUp 0.8s ease 0.3s both;
  position:relative;margin-bottom:1.5rem;
}
.card::before {
  content:'';position:absolute;
  top:8px;left:8px;right:8px;bottom:8px;
  border:1px solid rgba(74,122,181,0.06);border-radius:3px;pointer-events:none;
}
.card::after {
  content:'';position:absolute;top:0;left:0;
  width:18px;height:18px;
  border-top:2px solid rgba(74,122,181,0.35);
  border-left:2px solid rgba(74,122,181,0.35);border-radius:4px 0 0 0;
}
.card-corner-br {
  position:absolute;bottom:0;right:0;
  width:18px;height:18px;
  border-bottom:2px solid rgba(74,122,181,0.35);
  border-right:2px solid rgba(74,122,181,0.35);border-radius:0 0 4px 0;
}
.sezione-label {
  font-size:0.63rem;letter-spacing:0.22em;
  color:var(--blu-chiaro);text-transform:uppercase;
  margin-bottom:0.8rem;opacity:0.8;
}
.card h3 {
  font-family:'Cinzel Decorative',serif;font-size:1rem;font-weight:700;
  color:#a8d0f8;letter-spacing:0.07em;margin-bottom:0.9rem;
}
.divisore-card {
  width:100%;height:1px;
  background:linear-gradient(90deg,transparent,var(--blu-bordo),transparent);
  margin:1.4rem 0;
}

/* ── MESSAGGIO CIFRATO ── */
.msg-cifrato-wrap {
  background:rgba(0,0,0,0.45);
  border:1px solid var(--blu-bordo);
  border-radius:3px;overflow:hidden;
  margin-bottom:1.2rem;
}
.mcw-header {
  background:rgba(74,122,181,0.08);
  border-bottom:1px solid var(--blu-bordo);
  padding:0.5rem 1rem;
  display:flex;justify-content:space-between;align-items:center;
}
.mcw-label {
  font-family:'DM Mono',monospace;
  font-size:0.52rem;letter-spacing:0.2em;text-transform:uppercase;
  color:var(--blu-chiaro);opacity:0.7;
}
.mcw-lunghezza {
  font-family:'DM Mono',monospace;
  font-size:0.52rem;letter-spacing:0.1em;
  color:var(--pergamena-scura);opacity:0.4;
}
.msg-griglia {
  padding:1.2rem 1rem;
  display:flex;flex-wrap:wrap;gap:3px;
  font-family:'DM Mono',monospace;
}
.lettera-cell {
  display:flex;flex-direction:column;align-items:center;
  min-width:22px;
}
.lc-chiaro {
  font-size:0.6rem;color:var(--verde);opacity:0;
  line-height:1;margin-bottom:1px;
  transition:opacity 0.3s;letter-spacing:0;
  font-family:'DM Mono',monospace;
}
.lc-chiaro.visibile{opacity:0.7;}
.lc-key {
  font-size:0.55rem;
  line-height:1;margin-bottom:2px;
  letter-spacing:0;font-family:'DM Mono',monospace;
  transition:color 0.3s;
}
.lc-cifrato {
  font-size:0.85rem;font-weight:400;
  color:var(--blu-chiaro);
  text-shadow:0 0 8px rgba(74,122,181,0.35);
  line-height:1;letter-spacing:0;
  background:rgba(74,122,181,0.07);
  padding:2px 4px;border-radius:2px;
  font-family:'DM Mono',monospace;
}
.lc-cifrato.match {
  color:var(--verde);
  background:rgba(79,201,138,0.1);
  text-shadow:0 0 8px rgba(79,201,138,0.3);
}
.lc-sep {
  font-size:0.6rem;color:rgba(255,255,255,0.1);
  align-self:flex-end;padding-bottom:4px;
  font-family:'DM Mono',monospace;
}

/* Key input zone */
.chiave-zone { margin-bottom:1.2rem; }
.chiave-label {
  font-size:0.6rem;letter-spacing:0.2em;text-transform:uppercase;
  color:var(--blu-chiaro);opacity:0.7;margin-bottom:0.6rem;
  display:flex;align-items:center;gap:0.6rem;
}
.chiave-label::before{content:'✦';font-size:0.5rem;color:var(--oro);}
.chiave-input-wrap { display:flex;gap:0.5rem;align-items:stretch; }
.chiave-input {
  flex:1;
  background:rgba(0,0,0,0.4);
  border:1px solid var(--blu-bordo);
  border-radius:3px;
  padding:0.75rem 1.1rem;
  font-family:'Cinzel',serif;
  font-size:1.1rem;font-weight:600;
  letter-spacing:0.35em;text-transform:uppercase;
  color:var(--oro-chiaro);
  outline:none;transition:all 0.25s;
  caret-color:var(--blu-chiaro);
}
.chiave-input::placeholder{color:var(--pergamena-scura);opacity:0.2;letter-spacing:0.1em;font-weight:400;font-size:0.85rem;}
.chiave-input:focus{border-color:rgba(74,122,181,0.6);box-shadow:0 0 0 3px rgba(74,122,181,0.1);}
.chiave-input.corretta{border-color:var(--verde);box-shadow:0 0 0 3px rgba(79,201,138,0.15);color:var(--verde);}
.chiave-input.sbagliata{border-color:var(--rosso-chiaro);box-shadow:0 0 0 3px rgba(192,57,43,0.12);animation:shake 0.4s ease;}
.btn-verifica {
  padding:0.75rem 1.6rem;
  font-family:'Cinzel',serif;
  font-size:0.72rem;font-weight:600;
  letter-spacing:0.18em;text-transform:uppercase;
  background:linear-gradient(135deg,#a8d0f8,var(--blu-chiaro));
  color:var(--inchiostro-blu);
  border:none;border-radius:3px;
  cursor:pointer;transition:all 0.25s;
  box-shadow:0 4px 16px rgba(74,122,181,0.3);
  white-space:nowrap;
}
.btn-verifica:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(74,122,181,0.45);}
.btn-verifica:active{transform:translateY(0);}
.btn-verifica:disabled{opacity:0.35;cursor:not-allowed;transform:none;}

/* Dots lunghezza chiave */
.chiave-len-hint { display:flex;gap:0.3rem;align-items:center;margin-top:0.5rem; }
.len-dot {
  width:8px;height:8px;border-radius:50%;
  border:1px solid var(--blu-bordo);background:transparent;
  transition:all 0.2s;
}
.len-dot.pieno{background:var(--oro);border-color:var(--oro);box-shadow:0 0 4px rgba(240,192,80,0.4);}
.len-dot.corretto{background:var(--verde);border-color:var(--verde);box-shadow:0 0 4px rgba(79,201,138,0.4);}
.len-hint-label {
  font-family:'IM Fell English',serif;font-style:italic;
  font-size:0.78rem;color:var(--pergamena-scura);opacity:0.5;
  margin-left:0.3rem;
}

/* Frequenze */
.freq-section{margin-bottom:1.2rem;}
.freq-titolo {
  font-size:0.6rem;letter-spacing:0.2em;text-transform:uppercase;
  color:var(--blu-chiaro);opacity:0.7;margin-bottom:0.7rem;
  display:flex;align-items:center;gap:0.6rem;
}
.freq-titolo::before{content:'✦';font-size:0.5rem;color:var(--oro);}
.freq-bars {
  display:flex;flex-wrap:wrap;gap:2px;align-items:flex-end;
  padding:0.6rem 0.8rem;
  background:rgba(0,0,0,0.35);
  border:1px solid var(--blu-bordo);
  border-radius:3px;min-height:80px;
}
.freq-bar-wrap {
  display:flex;flex-direction:column;align-items:center;gap:2px;
  flex:1;min-width:16px;max-width:28px;
}
.freq-bar {
  width:100%;border-radius:1px 1px 0 0;
  background:var(--blu-accento);opacity:0.6;
  transition:height 0.4s ease,background 0.3s;min-height:2px;
}
.freq-bar.alta{background:var(--oro-chiaro);opacity:0.8;}
.freq-bar.media{background:var(--blu-chiaro);}
.freq-letter{font-family:'DM Mono',monospace;font-size:0.5rem;color:var(--pergamena-scura);opacity:0.45;line-height:1;}
.freq-num{font-family:'DM Mono',monospace;font-size:0.42rem;color:var(--blu-chiaro);opacity:0.5;line-height:1;}

/* Indizi */
.indizi-section{margin-bottom:1.2rem;}
.indizi-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:0.6rem;}
.indizio-box{
  padding:0.7rem 0.9rem;
  background:rgba(0,0,0,0.3);border:1px solid var(--blu-bordo);border-radius:3px;
  transition:all 0.3s;
}
.indizio-box.locked{filter:blur(4px);opacity:0.2;pointer-events:none;user-select:none;}
.indizio-box.unlocked{animation:fadeUp 0.4s ease;}
.indizio-num{font-size:0.5rem;letter-spacing:0.18em;text-transform:uppercase;color:var(--oro);opacity:0.7;margin-bottom:0.25rem;}
.indizio-testo{font-family:'IM Fell English',serif;font-style:italic;font-size:0.9rem;color:var(--pergamena-scura);line-height:1.55;}
.indizio-testo strong{color:var(--blu-chiaro);font-style:normal;}
.btn-indizio {
  display:inline-flex;align-items:center;gap:0.4rem;
  padding:0.5rem 1rem;font-family:'Cinzel',serif;
  font-size:0.6rem;font-weight:600;letter-spacing:0.15em;text-transform:uppercase;
  color:var(--oro);background:transparent;
  border:1px solid rgba(200,153,42,0.3);border-radius:3px;
  cursor:pointer;transition:all 0.2s;margin-top:0.6rem;
}
.btn-indizio:hover:not(:disabled){color:var(--oro-chiaro);border-color:rgba(240,192,80,0.5);background:rgba(200,153,42,0.06);}
.btn-indizio:disabled{opacity:0.3;cursor:not-allowed;}

/* Feedback */
.feedback-panel {
  padding:1rem 1.2rem;border-radius:3px;
  font-family:'IM Fell English',serif;
  font-size:1rem;font-weight:300;line-height:1.8;
  display:none;animation:fadeUp 0.4s ease;margin-bottom:1rem;
}
.feedback-panel.show{display:block;}
.feedback-panel.ok{color:var(--verde);background:rgba(79,201,138,0.07);border:1px solid rgba(79,201,138,0.2);}
.feedback-panel.no{color:var(--rosso-chiaro);background:rgba(192,57,43,0.07);border:1px solid rgba(192,57,43,0.2);}
.feedback-panel strong{font-family:'Cinzel',serif;font-weight:600;font-style:normal;}

/* Tentativi */
.tentativi-wrap{display:flex;gap:0.3rem;align-items:center;margin-bottom:0.8rem;}
.tent-cuore{font-size:0.85rem;transition:all 0.3s;filter:drop-shadow(0 0 4px rgba(192,57,43,0.4));}
.tent-cuore.perso{filter:none;opacity:0.2;}
.tent-label{font-size:0.5rem;letter-spacing:0.15em;text-transform:uppercase;color:var(--pergamena-scura);opacity:0.4;margin-left:0.3rem;font-family:'DM Mono',monospace;}

/* Decifratura live */
.decifrato-live {
  margin-top:0.9rem;padding:0.8rem 1rem;
  background:rgba(0,0,0,0.35);
  border:1px solid rgba(79,201,138,0.15);border-radius:3px;
  font-family:'Cinzel',serif;font-size:0.82rem;
  letter-spacing:0.12em;color:var(--verde);
  line-height:1.7;min-height:2.5rem;word-break:break-all;
  text-shadow:0 0 10px rgba(79,201,138,0.2);
  display:none;transition:all 0.3s;
}
.decifrato-live.show{display:block;}
.decifrato-live.completo{
  color:var(--pergamena);border-color:rgba(79,201,138,0.4);
  box-shadow:0 0 20px rgba(79,201,138,0.1);
  animation:glow-ok 1.5s ease;
}

/* Bottone nuova parola */
.btn-nuova {
  display:none;align-items:center;gap:0.5rem;
  padding:0.8rem 1.8rem;font-family:'Cinzel',serif;
  font-size:0.75rem;font-weight:600;
  letter-spacing:0.18em;text-transform:uppercase;
  background:linear-gradient(135deg,#a8d0f8,var(--blu-chiaro));
  color:var(--inchiostro-blu);
  border:none;border-radius:3px;cursor:pointer;
  box-shadow:0 4px 18px rgba(74,122,181,0.3);
  transition:all 0.25s;margin-top:0.8rem;
}
.btn-nuova:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(74,122,181,0.45);}
.btn-nuova.show{display:inline-flex;}

/* Nav */
.nav-tappo{display:flex;gap:1rem;flex-wrap:wrap;justify-content:center;margin-top:0.5rem;}
.btn-tappa {
  display:inline-flex;align-items:center;gap:0.5rem;
  padding:0.75rem 1.6rem;font-family:'Cinzel',serif;
  font-size:0.75rem;font-weight:600;letter-spacing:0.18em;
  text-decoration:none;text-transform:uppercase;border-radius:3px;
  transition:all 0.25s;border:none;cursor:pointer;
}
.btn-tappa.indietro{color:var(--pergamena-scura);border:1px solid var(--blu-bordo);background:transparent;}
.btn-tappa.indietro:hover{color:var(--blu-chiaro);border-color:rgba(74,122,181,0.5);background:rgba(74,122,181,0.08);}

/* Animazioni */
@keyframes fadeDown{from{opacity:0;transform:translateY(-16px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeUp{from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);}}
@keyframes shimmer-blu{0%{filter:drop-shadow(0 0 8px rgba(74,122,181,0.4));}50%{filter:drop-shadow(0 0 22px rgba(74,122,181,0.75));}100%{filter:drop-shadow(0 0 8px rgba(74,122,181,0.4));}}
@keyframes shake{0%,100%{transform:translateX(0);}20%{transform:translateX(-6px);}40%{transform:translateX(6px);}60%{transform:translateX(-4px);}80%{transform:translateX(4px);}}
@keyframes glow-ok{0%{box-shadow:0 0 0 rgba(79,201,138,0);}50%{box-shadow:0 0 24px rgba(79,201,138,0.25);}100%{box-shadow:0 0 8px rgba(79,201,138,0.1);}}
</style>
</head>
<body>

<nav>
  <div class="nav-logo">CRITTOGRAFIA CLASSICA</div>
  <div class="nav-links">
    <a href="index.php" class="active">Home</a>
    <a href="Ciurma.php" >Ciurma</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<div class="tappa-badge">
  <span>Tappa 1</span>
  <div class="tappa-linea"></div>
  <span class="current">Tappa 2</span>
  <div class="tappa-linea"></div>
  <span>Tappa 3</span>
  <div class="tappa-linea"></div>
  <span>Tappa 4</span>
  <div class="tappa-linea"></div>
  <span>Tappa 5</span>
  <div class="tappa-linea"></div>
  <span>Tappa 6</span>
</div>

<header>
  <div class="icona-header">🔐</div>
  <h1>Il Decifratore</h1>
  <div class="ornamento">
    <div class="ornamento-punto"></div>
    <div class="ornamento-punto"></div>
    <div class="ornamento-punto"></div>
  </div>
  <p class="sottotitolo">Trova la chiave segreta del Cifrario di Vigenère</p>
  <div class="divisore"></div>
</header>

<div id="area-gioco" style="width:100%;max-width:820px;"></div>


<script>
// ── VIGENÈRE ─────────────────────────────────────────
function vigCifra(testo, chiave) {
  const t=testo.toUpperCase().replace(/[^A-Z]/g,'');
  const k=chiave.toUpperCase().replace(/[^A-Z]/g,'');
  let out='',ki=0;
  for(let c of t){
    out+=String.fromCharCode(((c.charCodeAt(0)-65+k.charCodeAt(ki%k.length)-65)%26)+65);
    ki++;
  }
  return out;
}
function vigDecifra(cifrato,chiave){
  const c=cifrato.toUpperCase().replace(/[^A-Z]/g,'');
  const k=chiave.toUpperCase().replace(/[^A-Z]/g,'');
  let out='',ki=0;
  for(let ch of c){
    out+=String.fromCharCode(((ch.charCodeAt(0)-65-(k.charCodeAt(ki%k.length)-65)+26)%26)+65);
    ki++;
  }
  return out;
}
function calcolaFreq(testo){
  const freq={},t=testo.toUpperCase().replace(/[^A-Z]/g,'');
  for(let c of t) freq[c]=(freq[c]||0)+1;
  return freq;
}

// ── POOL ─────────────────────────────────────────────
const pool = [
  { nome:'Il Messaggero',   chiave:'SOL',     testo:'VENIAMO IN PACE',
    indizi:['La chiave è una parola di <strong>3 lettere</strong>.','La chiave è un corpo celeste visibile di giorno.','La chiave inizia con <strong>S</strong>.'],
    spiegazione:'La chiave era SOL. Ogni lettera scorre di S=18, O=14, L=11 posizioni in modo ciclico.' },
  { nome:'Il Console',      chiave:'ROMA',    testo:'MARCIA VERSO NORD',
    indizi:['La chiave è una parola di <strong>4 lettere</strong>.','È il nome della città eterna, capitale di un grande impero.','Inizia con <strong>R</strong> e finisce con <strong>A</strong>.'],
    spiegazione:'La chiave era ROMA. Si ripete sul messaggio: ROMARO MAROM ARC. Ogni lettera viene spostata dalla posizione della lettera chiave.' },
  { nome:'Il Diplomatico',  chiave:'CHIAVE',  testo:'ALLEANZA SEGRETA',
    indizi:['La chiave è una parola di <strong>6 lettere</strong>.','In crittografia indica lo strumento usato per cifrare e decifrare.','È la parola italiana per "key" in inglese.'],
    spiegazione:'La chiave era CHIAVE — la parola stessa! Un gioco ironico tipico degli umanisti rinascimentali.' },
  { nome:'Il Cospiratore',  chiave:'MARCO',   testo:'ATTACCARE DOMANI',
    indizi:['La chiave è un nome proprio di <strong>5 lettere</strong>.','Nome maschile latino diffusissimo, portato da un famoso esploratore veneziano.','Inizia con <strong>M</strong>.'],
    spiegazione:'La chiave era MARCO. Nei messaggi segreti rinascimentali si usavano spesso nomi propri come chiave.' },
  { nome:'Il Filosofo',     chiave:'LUCE',    testo:'IL SAPERE E POTERE',
    indizi:['La chiave è una parola di <strong>4 lettere</strong>.','Simbolo dell\'illuminismo e della conoscenza.','È ciò che emerge dall\'oscurità, opposto alle tenebre.'],
    spiegazione:'La chiave era LUCE. Francis Bacon usava metafore di luce nei suoi scritti sulla conoscenza.' },
  { nome:'Il Gran Maestro', chiave:'VERITAS', testo:'OMNIA VINCIT AMOR',
    indizi:['La chiave è una parola latina di <strong>7 lettere</strong>.','È il motto di molte università storiche, tra cui Harvard.','Significa "verità" in latino. Inizia con <strong>V</strong>.'],
    spiegazione:'La chiave era VERITAS — "verità" in latino. Nascondere un segreto sotto una chiave che significa "verità": puro umorismo umanistico.' },
  { nome:'Il Navigatore',   chiave:'MARE',    testo:'ROTTA VERSO LEVANTE',
    indizi:['La chiave è una parola di <strong>4 lettere</strong>.','È la grande distesa d\'acqua salata che circonda le terre.','Inizia con <strong>M</strong> e finisce con <strong>E</strong>.'],
    spiegazione:'La chiave era MARE. I navigatori veneziani usavano spesso parole legate al mare per cifrare le rotte commerciali segrete.' },
  { nome:'Il Doge',         chiave:'VENEZIA', testo:'COMMERCIO CON ORIENTE',
    indizi:['La chiave è una città di <strong>7 lettere</strong>.','È la città dei canali, regina del commercio medievale.','Inizia con <strong>V</strong> e contiene una <strong>Z</strong>.'],
    spiegazione:'La chiave era VENEZIA. La Serenissima Repubblica usava cifrari sofisticati per proteggere i propri segreti diplomatici e commerciali.' },
  { nome:'Il Cardinale',    chiave:'FEDE',    testo:'CONCLAVE IN SEGRETO',
    indizi:['La chiave è una parola di <strong>4 lettere</strong>.','È una delle tre virtù teologali cristiane.','Viene dopo la <strong>speranza</strong> e prima della <strong>carità</strong>.'],
    spiegazione:'La chiave era FEDE. I dispacci vaticani erano cifrati con parole dal significato spirituale, più facili da ricordare senza scriverle.' },
  { nome:'L\'Alchimista',   chiave:'PIETRA',  testo:'FORMULA DELL ORO VIVO',
    indizi:['La chiave è una parola di <strong>6 lettere</strong>.','È il materiale solido naturale su cui si costruisce e su cui si scrive.','Inizia con <strong>P</strong>.'],
    spiegazione:'La chiave era PIETRA. Gli alchimisti cifravano le loro formule con parole degli elementi naturali — un codice nella tradizione ermetica.' },
];

// ── STATO ────────────────────────────────────────────
let lv=null, indizioCorrente=0, tentativi=3, risposto=false;
let usatiIds=[];

function scegliCasuale(){
  // evita di ripetere finché non li abbiamo visti tutti
  if(usatiIds.length>=pool.length) usatiIds=[];
  const disponibili=pool.filter((_,i)=>!usatiIds.includes(i));
  const idx=pool.indexOf(disponibili[Math.floor(Math.random()*disponibili.length)]);
  usatiIds.push(idx);
  return pool[idx];
}

// ── RENDER ───────────────────────────────────────────
function renderLivello(){
  lv=scegliCasuale();
  indizioCorrente=0; tentativi=3; risposto=false;

  const cifrato=vigCifra(lv.testo,lv.chiave);
  const freq=calcolaFreq(cifrato);
  const maxF=Math.max(...Object.values(freq));

  // Griglia lettere
  let celle=[];
  let ki=0;
  for(let ch of lv.testo.toUpperCase()){
    if(ch===' '){celle.push({tipo:'spazio'});continue;}
    const kl=lv.chiave[ki%lv.chiave.length];
    const cf=vigCifra(ch,kl);
    celle.push({tipo:'lettera',chiaro:ch,chiave:kl,cifrato:cf,idx:ki});
    ki++;
  }
  const grigliaHTML=celle.map((c,i)=>{
    if(c.tipo==='spazio') return `<div class="lc-sep" style="width:10px"> </div>`;
    return `<div class="lettera-cell" id="lc-${i}">
      <div class="lc-chiaro" id="lcc-${i}"> </div>
      <div class="lc-key"    id="lck-${i}" style="color:rgba(200,184,152,0.15);"> </div>
      <div class="lc-cifrato" id="lcf-${i}">${c.cifrato}</div>
    </div>`;
  }).join('');

  // Frequenze
  const barsHTML='ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('').map(l=>{
    const n=freq[l]||0;
    const h=maxF>0?Math.round((n/maxF)*52):2;
    const cls=n>=maxF*0.75?'alta':n>=maxF*0.4?'media':'';
    return `<div class="freq-bar-wrap">
      <div class="freq-num">${n||''}</div>
      <div class="freq-bar ${cls}" style="height:${Math.max(2,h)}px"></div>
      <div class="freq-letter">${l}</div>
    </div>`;
  }).join('');

  // Dots
  const dotsHTML=Array(lv.chiave.length).fill(0).map((_,i)=>
    `<div class="len-dot" id="ldot-${i}"></div>`).join('');

  // Indizi (primo subito visibile)
  const indiziHTML=lv.indizi.map((ind,i)=>`
    <div class="indizio-box ${i===0?'unlocked':'locked'}" id="ind-${i}">
      <div class="indizio-num">Indizio ${i+1}</div>
      <div class="indizio-testo">${ind}</div>
    </div>`).join('');

  document.getElementById('area-gioco').innerHTML=`
    <div class="card" style="animation-delay:0.1s">
      <div class="card-corner-br"></div>
      <p class="sezione-label">${lv.nome}</p>
      <h3>Decifra il Messaggio</h3>

      <div class="msg-cifrato-wrap">
        <div class="mcw-header">
          <span class="mcw-label">Testo Cifrato — Vigenère</span>
          <span class="mcw-lunghezza">${cifrato.length} caratteri</span>
        </div>
        <div class="msg-griglia">${grigliaHTML}</div>
      </div>

      <div class="decifrato-live" id="decifrato-live"></div>

      <div class="divisore-card"></div>

      <div class="freq-section">
        <div class="freq-titolo">Analisi delle Frequenze</div>
        <div class="freq-bars">${barsHTML}</div>
      </div>

      <div class="divisore-card"></div>

      <div class="indizi-section">
        <div class="freq-titolo">Indizi</div>
        <div class="indizi-grid">${indiziHTML}</div>
        <button class="btn-indizio" id="btn-ind" onclick="sbloccaIndizio()">
          ✦ Rivela prossimo indizio
        </button>
      </div>

      <div class="divisore-card"></div>

      <div class="chiave-zone">
        <div class="chiave-label">Inserisci la Chiave</div>
        <div class="chiave-input-wrap">
          <input type="text" class="chiave-input" id="chiave-input"
            maxlength="12" placeholder="digita la chiave…"
            autocomplete="off"
            oninput="aggiornaDots();aggiornaPrev()"
            onkeydown="if(event.key==='Enter') verificaChiave()"
          />
          <button class="btn-verifica" id="btn-verifica" onclick="verificaChiave()">Verifica</button>
        </div>
        <div class="chiave-len-hint">
          ${dotsHTML}
          <span class="len-hint-label">lunghezza: ${lv.chiave.length} lettere</span>
        </div>
      </div>

      <div class="tentativi-wrap">
        ${[0,1,2].map(i=>`<span class="tent-cuore" id="cuore-${i}">♥</span>`).join('')}
        <span class="tent-label">tentativi rimasti</span>
      </div>

      <div class="feedback-panel" id="feedback"></div>
      <button class="btn-nuova" id="btn-nuova" onclick="nuovaParola()">
        ↺ Nuova Parola
      </button>
    </div>
  `;

  // Primo indizio già aperto
  indizioCorrente=1;
}

// ── INPUT ────────────────────────────────────────────
function aggiornaDots(){
  const val=document.getElementById('chiave-input').value.replace(/[^A-Za-z]/g,'').toUpperCase();
  for(let i=0;i<lv.chiave.length;i++){
    const d=document.getElementById('ldot-'+i);
    if(!d) continue;
    if(val.length>i) d.classList.add('pieno');
    else d.classList.remove('pieno','corretto');
  }
}

function aggiornaPrev(){
  if(risposto) return;
  const val=document.getElementById('chiave-input').value.replace(/[^A-Za-z]/g,'').toUpperCase();
  const dl=document.getElementById('decifrato-live');
  if(!val){dl.classList.remove('show');aggiornaGriglia('',false);return;}
  const cifrato=vigCifra(lv.testo,lv.chiave);
  const tentativo=vigDecifra(cifrato,val);
  const corretto=val===lv.chiave;
  aggiornaGriglia(val,corretto);
  dl.classList.add('show');
  dl.classList.toggle('completo',corretto);
  dl.textContent=tentativo;
}

function aggiornaGriglia(chiaveInput,corretto){
  let ki=0;
  for(let i=0;i<lv.testo.length;i++){
    const ch=lv.testo[i].toUpperCase();
    if(ch===' ') continue;
    const kl=chiaveInput.length>0?chiaveInput[ki%chiaveInput.length]:null;
    const lck=document.getElementById('lck-'+i);
    const lcf=document.getElementById('lcf-'+i);
    const lcc=document.getElementById('lcc-'+i);
    if(lck&&kl){ lck.textContent=kl; lck.style.color=corretto?'rgba(79,201,138,0.6)':'rgba(200,184,152,0.35)'; }
    else if(lck){ lck.textContent=' '; lck.style.color='rgba(200,184,152,0.15)'; }
    if(corretto&&lcc&&lcf){ lcc.textContent=ch; lcc.classList.add('visibile'); lcf.classList.add('match'); }
    else if(lcc&&lcf){ lcc.classList.remove('visibile'); lcf.classList.remove('match'); }
    ki++;
  }
}

// ── VERIFICA ─────────────────────────────────────────
function verificaChiave(){
  if(risposto||tentativi<=0) return;
  const input=document.getElementById('chiave-input');
  const val=input.value.replace(/[^A-Za-z]/g,'').toUpperCase();
  if(!val) return;

  if(val===lv.chiave){
    risposto=true;
    input.classList.add('corretta');
    aggiornaGriglia(val,true);aggiornaPrev();
    for(let i=0;i<lv.chiave.length;i++){
      const d=document.getElementById('ldot-'+i);
      if(d){d.classList.remove('pieno');d.classList.add('corretto');}
    }
    mostraFeedback('ok',`<strong>✓ Chiave trovata: ${lv.chiave}</strong><br>${lv.spiegazione}`);
    document.getElementById('btn-verifica').disabled=true;
    document.getElementById('btn-ind').disabled=true;
    document.getElementById('btn-nuova').classList.add('show');
  } else {
    tentativi--;
    input.classList.add('sbagliata');
    setTimeout(()=>input.classList.remove('sbagliata'),500);
    const cuore=document.getElementById('cuore-'+(2-tentativi));
    if(cuore) cuore.classList.add('perso');

    if(tentativi<=0){
      risposto=true;
      mostraFeedback('no',`<strong>✗ Tentativi esauriti.</strong> La chiave era <strong style="color:var(--blu-chiaro)">${lv.chiave}</strong>.<br>${lv.spiegazione}`);
      document.getElementById('btn-verifica').disabled=true;
      document.getElementById('btn-ind').disabled=true;
      document.getElementById('chiave-input').value=lv.chiave;
      aggiornaPrev();
      document.getElementById('btn-nuova').classList.add('show');
    } else {
      mostraFeedback('no',`<strong>✗ Chiave errata.</strong> Prova ancora — ${tentativi} tentativ${tentativi===1?'o':'i'} rimanent${tentativi===1?'e':'i'}.`);
    }
  }
}

function mostraFeedback(tipo,html){
  const el=document.getElementById('feedback');
  if(!el) return;
  el.className='feedback-panel show '+tipo;
  el.innerHTML=html;
}

function sbloccaIndizio(){
  if(indizioCorrente>=lv.indizi.length) return;
  const el=document.getElementById('ind-'+indizioCorrente);
  if(el){el.classList.remove('locked');el.classList.add('unlocked');}
  indizioCorrente++;
  if(indizioCorrente>=lv.indizi.length)
    document.getElementById('btn-ind').disabled=true;
}

function nuovaParola(){
  renderLivello();
  window.scrollTo({top:0,behavior:'smooth'});
}

// ── AVVIO ────────────────────────────────────────────
renderLivello();
</script>
</body>
</html>