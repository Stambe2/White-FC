<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Antica — HTTPS & Certificati</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Anybody:ital,wght@0,100;0,400;0,700;0,900;1,100;1,900&family=IBM+Plex+Mono:ital,wght@0,300;0,400;1,300&display=swap" rel="stylesheet">
<style>
  :root {
    --nero:#080808; --bianco:#f2f0eb; --grigio:#1a1a1a; --grigio-testo:#888880;
    --electric:#00ffcc; --electric-dim:rgba(0,255,204,0.1); --electric-brd:rgba(0,255,204,0.22);
    --giallo:#f5e642; --giallo-dim:rgba(245,230,66,0.1);
    --rosso:#ff2d55;  --rosso-dim:rgba(255,45,85,0.1);
    --bianco-dim:rgba(242,240,235,0.06);
  }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { background:var(--nero); color:var(--bianco); font-family:'Anybody',sans-serif; min-height:100vh; display:flex; flex-direction:column; align-items:center; padding:2rem 1rem 5rem; overflow-x:hidden; }
  body::before { content:''; position:fixed; inset:0; background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.035'/%3E%3C/svg%3E"); background-size:200px; pointer-events:none; z-index:0; opacity:.6; }
  body>* { position:relative; z-index:1; }

  nav { position:fixed; top:0; left:0; right:0; z-index:100; display:flex; justify-content:space-between; align-items:center; padding:0 2.5rem; height:52px; background:var(--nero); border-bottom:1px solid rgba(255,255,255,.08); animation:fadeDown .5s ease both; }
  .nav-logo { font-family:'Bebas Neue',sans-serif; font-size:1.3rem; letter-spacing:.18em; }
  .nav-links a { text-decoration:none; color:var(--grigio-testo); font-size:.62rem; letter-spacing:.18em; text-transform:uppercase; padding:0 1rem; height:52px; display:inline-flex; align-items:center; border-left:1px solid rgba(255,255,255,.06); transition:all .2s; }
  .nav-links a:hover { color:var(--bianco); background:var(--bianco-dim); }
  .nav-links a.active { color:var(--electric); background:var(--electric-dim); }

  .tappa-badge { margin-top:6.8rem; margin-bottom:.8rem; display:flex; font-family:'IBM Plex Mono',monospace; font-size:.6rem; letter-spacing:.15em; text-transform:uppercase; animation:fadeDown .5s ease .1s both; }
  .tappa-step { padding:.25rem .6rem; border:1px solid rgba(255,255,255,.08); color:var(--grigio-testo); border-right:none; }
  .tappa-step:first-child { border-radius:2px 0 0 2px; }
  .tappa-step.current { background:var(--electric); color:var(--nero); border-color:var(--electric); font-weight:700; border-radius:0 2px 2px 0; border-right:1px solid var(--electric); }

  header { width:100%; max-width:900px; margin-bottom:2rem; animation:fadeDown .7s ease .2s both; }
  .hero-overline { font-family:'IBM Plex Mono',monospace; font-size:.62rem; letter-spacing:.25em; text-transform:uppercase; color:var(--electric); margin-bottom:.8rem; display:flex; align-items:center; gap:.8rem; }
  .hero-overline::before { content:''; width:32px; height:1px; background:var(--electric); }
  h1 { font-family:'Bebas Neue',sans-serif; font-size:clamp(3rem,10vw,7rem); line-height:.88; letter-spacing:.02em; margin-bottom:1rem; }
  h1 .accent { color:var(--electric); }
  h1 .stroke  { color:transparent; -webkit-text-stroke:1px rgba(242,240,235,.25); }
  .hero-sotto { display:flex; padding-top:1rem; border-top:1px solid rgba(255,255,255,.1); }
  .hero-desc  { font-size:.82rem; font-weight:100; line-height:1.7; color:var(--grigio-testo); max-width:520px; }

  .sep { width:100%; max-width:900px; display:flex; align-items:center; gap:1rem; margin:.4rem 0 1.2rem; animation:fadeUp .7s ease .25s both; }
  .sep-label { font-family:'Bebas Neue',sans-serif; font-size:.85rem; letter-spacing:.18em; color:rgba(255,255,255,.15); white-space:nowrap; }
  .sep-line  { flex:1; height:1px; background:rgba(255,255,255,.06); }

  /* Score */
  .score-bar { width:100%; max-width:900px; display:flex; align-items:center; gap:1.5rem; padding:.65rem 1.2rem; background:var(--grigio); border:1px solid rgba(255,255,255,.07); margin-bottom:1rem; flex-wrap:wrap; animation:fadeUp .5s ease .3s both; }
  .sc-item { display:flex; flex-direction:column; align-items:center; gap:.1rem; min-width:44px; }
  .sc-val  { font-family:'Bebas Neue',sans-serif; font-size:1.5rem; line-height:1; color:var(--bianco); }
  .sc-val.ok  { color:var(--electric); }
  .sc-val.bad { color:var(--rosso); }
  .sc-lbl { font-family:'IBM Plex Mono',monospace; font-size:.45rem; letter-spacing:.14em; text-transform:uppercase; color:var(--grigio-testo); }
  .sc-sep { width:1px; height:30px; background:rgba(255,255,255,.08); }
  .sc-caso { font-family:'IBM Plex Mono',monospace; font-size:.6rem; letter-spacing:.1em; color:var(--grigio-testo); flex:1; text-align:right; }
  .sc-caso span { color:var(--electric); }

  /* Gioco wrapper */
  .gioco { width:100%; max-width:900px; display:flex; flex-direction:column; gap:1px; background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.08); margin-bottom:1.6rem; animation:fadeUp .7s ease .3s both; transition:opacity .2s, transform .2s; }

  /* Browser bar */
  .bb { background:var(--grigio); padding:.65rem 1.2rem; display:flex; align-items:center; gap:.8rem; border-bottom:1px solid rgba(255,255,255,.06); }
  .bb-dots { display:flex; gap:.4rem; }
  .bb-dots span { width:10px; height:10px; border-radius:50%; background:rgba(255,255,255,.12); }
  .bb-url { flex:1; background:rgba(0,0,0,.4); border:1px solid rgba(255,255,255,.08); border-radius:3px; padding:.28rem .8rem; font-family:'IBM Plex Mono',monospace; font-size:.7rem; letter-spacing:.04em; color:var(--grigio-testo); display:flex; align-items:center; gap:.5rem; transition:all .4s; }
  .bb-url.secure { border-color:rgba(0,255,204,.3); color:var(--bianco); }
  .bb-url.danger { border-color:rgba(255,45,85,.35); color:var(--rosso); animation:shake .4s ease; }
  .bb-url.warn   { border-color:rgba(245,230,66,.3); color:var(--giallo); }

  /* Connessione */
  .conn { background:var(--nero); padding:1.5rem 2rem; display:flex; align-items:center; justify-content:center; flex-wrap:wrap; position:relative; min-height:105px; }
  .cn { display:flex; flex-direction:column; align-items:center; gap:.45rem; padding:0 .9rem; z-index:1; }
  .ci { width:48px; height:48px; border-radius:3px; display:flex; align-items:center; justify-content:center; font-size:1.35rem; border:1px solid rgba(255,255,255,.12); background:var(--grigio); transition:all .4s; }
  .ci.active { border-color:var(--electric); box-shadow:0 0 16px rgba(0,255,204,.2); }
  .ci.danger { border-color:var(--rosso);   box-shadow:0 0 16px rgba(255,45,85,.2); animation:pdanger 1s infinite; }
  .ci.warn   { border-color:var(--giallo);  box-shadow:0 0 16px rgba(245,230,66,.15); }
  .cl { font-family:'IBM Plex Mono',monospace; font-size:.48rem; letter-spacing:.14em; text-transform:uppercase; color:var(--grigio-testo); transition:color .4s; text-align:center; }
  .cl.active { color:var(--electric); }
  .cl.danger { color:var(--rosso); }
  .cl.warn   { color:var(--giallo); }

  .cline { flex:1; min-width:35px; height:2px; position:relative; display:flex; align-items:center; }
  .cli { width:100%; height:2px; background:rgba(255,255,255,.1); position:relative; overflow:hidden; border-radius:1px; transition:background .4s; }
  .cli.active { background:rgba(0,255,204,.3); }
  .cli.danger { background:rgba(255,45,85,.3); }
  .cli.warn   { background:rgba(245,230,66,.25); }
  .cli::after { content:''; position:absolute; top:0; left:-40%; width:40%; height:100%; background:linear-gradient(90deg,transparent,var(--electric),transparent); animation:flow 1.4s linear infinite; opacity:0; transition:opacity .4s; }
  .cli.active::after { opacity:1; }
  .cli.danger::after { background:linear-gradient(90deg,transparent,var(--rosso),transparent); opacity:1; }
  .cli.warn::after   { background:linear-gradient(90deg,transparent,var(--giallo),transparent); opacity:1; }

  .mitm-w { position:absolute; top:0; left:50%; transform:translateX(-50%); display:flex; flex-direction:column; align-items:center; opacity:0; transition:opacity .5s; pointer-events:none; z-index:2; }
  .mitm-w.show { opacity:1; }
  .mitm-arr { font-size:.6rem; color:var(--rosso); opacity:.6; }
  .mitm-box { background:var(--rosso-dim); border:1px solid var(--rosso); border-radius:2px; padding:.4rem .8rem; font-family:'IBM Plex Mono',monospace; font-size:.52rem; letter-spacing:.1em; text-transform:uppercase; color:var(--rosso); animation:pdanger 1s infinite; text-align:center; }

  /* Certificati */
  .cert-area { background:var(--grigio); padding:1.5rem 2rem; border-top:1px solid rgba(255,255,255,.06); }
  .cert-title { font-family:'IBM Plex Mono',monospace; font-size:.55rem; letter-spacing:.2em; text-transform:uppercase; color:var(--electric); opacity:.7; margin-bottom:1rem; }
  .cert-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
  @media(max-width:580px){ .cert-grid{ grid-template-columns:1fr; } }

  .cc { border:1px solid rgba(255,255,255,.1); border-radius:2px; overflow:hidden; cursor:pointer; transition:all .2s; background:var(--nero); }
  .cc:hover:not(.disabled) { transform:translateY(-2px); }
  .cc.valid:hover:not(.disabled) { border-color:rgba(0,255,204,.5); box-shadow:0 6px 24px rgba(0,255,204,.1); }
  .cc.fake:hover:not(.disabled)  { border-color:rgba(255,45,85,.5);  box-shadow:0 6px 24px rgba(255,45,85,.1); }
  .cc.wcrd:hover:not(.disabled)  { border-color:rgba(245,230,66,.5); box-shadow:0 6px 24px rgba(245,230,66,.1); }
  .cc.disabled { opacity:.3; cursor:not-allowed; pointer-events:none; }
  .cc.sel-ok   { border-color:var(--electric); box-shadow:0 0 28px rgba(0,255,204,.15); }
  .cc.sel-bad  { border-color:var(--rosso);    box-shadow:0 0 28px rgba(255,45,85,.15); }

  .cc-head { padding:.5rem .9rem; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid rgba(255,255,255,.07); }
  .cc-head.valid { background:rgba(0,255,204,.06); }
  .cc-head.fake  { background:rgba(255,45,85,.06); }
  .cc-head.warn  { background:rgba(245,230,66,.06); }
  .cc-hlabel { font-family:'IBM Plex Mono',monospace; font-size:.5rem; letter-spacing:.15em; text-transform:uppercase; }
  .cc-head.valid .cc-hlabel { color:var(--electric); }
  .cc-head.fake  .cc-hlabel { color:var(--rosso); }
  .cc-head.warn  .cc-hlabel { color:var(--giallo); }

  .cc-body { padding:.8rem .9rem; }
  .cf { margin-bottom:.48rem; }
  .cf:last-child { margin-bottom:0; }
  .cfk { font-family:'IBM Plex Mono',monospace; font-size:.43rem; letter-spacing:.13em; text-transform:uppercase; color:var(--grigio-testo); opacity:.5; margin-bottom:.1rem; }
  .cfv { font-family:'IBM Plex Mono',monospace; font-size:.63rem; letter-spacing:.04em; line-height:1.4; }
  .cfv.ok  { color:var(--electric); }
  .cfv.bad { color:var(--rosso); }
  .cfv.warn{ color:var(--giallo); }
  .cfv.n   { color:var(--bianco); }
  .cfv.dim { color:var(--grigio-testo); }

  .cc-btn { width:100%; padding:.55rem; font-family:'Anybody',sans-serif; font-size:.65rem; font-weight:700; letter-spacing:.14em; text-transform:uppercase; border:none; cursor:pointer; transition:all .2s; }
  .cc.valid .cc-btn { background:rgba(0,255,204,.1); color:var(--electric); border-top:1px solid rgba(0,255,204,.18); }
  .cc.valid .cc-btn:hover { background:rgba(0,255,204,.2); }
  .cc.fake  .cc-btn { background:rgba(255,45,85,.09); color:var(--rosso); border-top:1px solid rgba(255,45,85,.15); }
  .cc.fake  .cc-btn:hover { background:rgba(255,45,85,.18); }
  .cc.wcrd  .cc-btn { background:rgba(245,230,66,.08); color:var(--giallo); border-top:1px solid rgba(245,230,66,.15); }
  .cc.wcrd  .cc-btn:hover { background:rgba(245,230,66,.16); }

  /* Messaggio */
  .msg { background:var(--nero); padding:1.3rem 2rem; border-top:1px solid rgba(255,255,255,.06); display:none; }
  .msg.show { display:block; animation:fadeUp .35s ease; }
  .msg-lbl { font-family:'IBM Plex Mono',monospace; font-size:.55rem; letter-spacing:.2em; text-transform:uppercase; margin-bottom:.5rem; }
  .msg-lbl.ok   { color:var(--electric); }
  .msg-lbl.bad  { color:var(--rosso); }
  .msg-lbl.warn { color:var(--giallo); }
  .msg-txt { font-family:'IBM Plex Mono',monospace; font-size:.8rem; letter-spacing:.06em; padding:.6rem .9rem; border-radius:2px; line-height:1.6; margin-bottom:.75rem; }
  .msg-txt.ok   { background:rgba(0,255,204,.05); border:1px solid rgba(0,255,204,.2);  color:var(--electric); }
  .msg-txt.bad  { background:rgba(255,45,85,.05);  border:1px solid rgba(255,45,85,.2); color:var(--rosso); }
  .msg-txt.warn { background:rgba(245,230,66,.05); border:1px solid rgba(245,230,66,.2);color:var(--giallo); }
  .msg-spieg { font-size:.78rem; font-weight:100; color:var(--grigio-testo); line-height:1.7; }
  .msg-spieg em    { color:var(--electric); font-style:normal; font-weight:400; }
  .msg-spieg em.r  { color:var(--rosso); }
  .msg-spieg em.y  { color:var(--giallo); }

  /* Azioni */
  .azioni { padding:.9rem 2rem; border-top:1px solid rgba(255,255,255,.06); background:var(--grigio); display:none; gap:.8rem; align-items:center; flex-wrap:wrap; }
  .azioni.show { display:flex; animation:fadeUp .3s ease; }
  .esito { font-family:'IBM Plex Mono',monospace; font-size:.58rem; letter-spacing:.12em; padding:.28rem .65rem; border-radius:2px; text-transform:uppercase; }
  .esito.ok   { background:rgba(0,255,204,.1);  color:var(--electric); border:1px solid rgba(0,255,204,.25); }
  .esito.bad  { background:rgba(255,45,85,.1);  color:var(--rosso);    border:1px solid rgba(255,45,85,.25); }
  .btn-next { display:inline-flex; align-items:center; gap:.5rem; padding:.65rem 1.5rem; font-family:'Anybody',sans-serif; font-size:.7rem; font-weight:700; letter-spacing:.16em; text-transform:uppercase; border:none; border-radius:2px; cursor:pointer; color:var(--nero); background:var(--electric); transition:all .2s; }
  .btn-next:hover { background:#33ffda; box-shadow:0 0 24px rgba(0,255,204,.3); transform:translateY(-1px); }

  /* Spiegazione */
  .spieg-grid { width:100%; max-width:900px; display:grid; grid-template-columns:repeat(auto-fit,minmax(195px,1fr)); gap:1px; background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.06); margin-bottom:1.6rem; animation:fadeUp .7s ease .4s both; }
  .sc { background:var(--nero); padding:1.4rem 1.5rem; transition:background .2s; }
  .sc:hover { background:var(--grigio); }
  .sc-num { font-family:'Bebas Neue',sans-serif; font-size:2.5rem; color:transparent; -webkit-text-stroke:1px rgba(0,255,204,.2); line-height:1; margin-bottom:.3rem; }
  .sc-tit { font-family:'Bebas Neue',sans-serif; font-size:1rem; letter-spacing:.06em; color:var(--bianco); margin-bottom:.3rem; }
  .sc-txt { font-size:.75rem; font-weight:100; color:var(--grigio-testo); line-height:1.65; }
  .sc-txt em { color:var(--electric); font-style:normal; font-weight:400; }

  /* Nav */
  .nav-tappo { display:flex; flex-wrap:wrap; justify-content:center; animation:fadeUp .7s ease .45s both; }
  .btn-tappa { display:inline-flex; align-items:center; gap:.5rem; padding:.85rem 2rem; font-family:'Anybody',sans-serif; font-size:.68rem; font-weight:700; letter-spacing:.18em; text-decoration:none; text-transform:uppercase; transition:all .2s; border:1px solid transparent; }
  .btn-tappa.back  { color:var(--grigio-testo); border-color:rgba(255,255,255,.1); background:transparent; border-right:none; }
  .btn-tappa.back:hover  { color:var(--bianco); background:var(--bianco-dim); }
  .btn-tappa.green { color:var(--nero); background:var(--electric); border-color:var(--electric); }
  .btn-tappa.green:hover { background:#33ffda; box-shadow:0 0 30px rgba(0,255,204,.3); }

  @keyframes fadeDown  { from{opacity:0;transform:translateY(-14px);}to{opacity:1;transform:translateY(0);} }
  @keyframes fadeUp    { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }
  @keyframes flow      { from{left:-40%;}to{left:110%;} }
  @keyframes pdanger   { 0%,100%{opacity:1;}50%{opacity:.55;} }
  @keyframes shake     { 0%,100%{transform:translateX(0);}20%{transform:translateX(-6px);}40%{transform:translateX(6px);}60%{transform:translateX(-4px);}80%{transform:translateX(4px);} }
</style>
</head>
<body>

<nav>
  <div class="nav-logo">ANTICA</div>
  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="storia.php" class="active">Storia</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<div class="tappa-badge">
  <div class="tappa-step">I</div><div class="tappa-step">II</div><div class="tappa-step">III</div>
  <div class="tappa-step">IV</div><div class="tappa-step">V</div>
  <div class="tappa-step current">VI · GIOCO</div>
</div>

<header>
  <div class="hero-overline">Tappa Finale · Laboratorio</div>
  <h1>HTTPS &amp; <span class="accent">CERTIFI</span><span class="stroke">CATI</span></h1>
  <div class="hero-sotto">
    <p class="hero-desc">Analizza i certificati digitali come fa il tuo browser ogni giorno. Individua i segnali di pericolo, scegli la connessione giusta — o sbaglia e vedi cosa succede.</p>
  </div>
</header>

<div class="sep"><span class="sep-label">Laboratorio interattivo</span><div class="sep-line"></div></div>

<div class="score-bar">
  <div class="sc-item"><div class="sc-val ok" id="sOk">0</div><div class="sc-lbl">Corretti</div></div>
  <div class="sc-sep"></div>
  <div class="sc-item"><div class="sc-val bad" id="sBad">0</div><div class="sc-lbl">Errori</div></div>
  <div class="sc-sep"></div>
  <div class="sc-item"><div class="sc-val" id="sTot">0</div><div class="sc-lbl">Totali</div></div>
  <div class="sc-caso">Caso <span id="cNum">1</span> — <span id="cTit">...</span></div>
</div>

<div class="gioco" id="gioco">
  <div class="bb">
    <div class="bb-dots"><span></span><span></span><span></span></div>
    <div class="bb-url" id="bbUrl"><span id="lockIco">🔓</span><span id="urlTxt"></span></div>
  </div>
  <div class="conn">
    <div class="cn"><div class="ci active">👤</div><div class="cl active">Tu</div></div>
    <div class="cline"><div class="cli" id="l1"></div>
      <div class="mitm-w" id="mitm">
        <div class="mitm-arr">▼</div><div class="mitm-box">☠ ATTACCANTE<br>MITM</div><div class="mitm-arr">▲</div>
      </div>
    </div>
    <div class="cn"><div class="ci" id="nNet">🌐</div><div class="cl" id="lNet">Internet</div></div>
    <div class="cline"><div class="cli" id="l2"></div></div>
    <div class="cn"><div class="ci" id="nSrv">🖥</div><div class="cl" id="lSrv">Server</div></div>
  </div>
  <div class="cert-area">
    <div class="cert-title" id="cPrompt">// Scegli il certificato da accettare</div>
    <div class="cert-grid" id="cGrid"></div>
  </div>
  <div class="msg" id="msg">
    <div class="msg-lbl"  id="mLbl"></div>
    <div class="msg-txt"  id="mTxt"></div>
    <div class="msg-spieg"id="mSpieg"></div>
  </div>
  <div class="azioni" id="azioni">
    <span class="esito" id="esito"></span>
    <button class="btn-next" onclick="nextCaso()">→ Prossimo caso</button>
  </div>
</div>

<div class="sep"><span class="sep-label">Come funziona HTTPS</span><div class="sep-line"></div></div>
<div class="spieg-grid">
  <div class="sc"><div class="sc-num">01</div><div class="sc-tit">Il Certificato</div><div class="sc-txt">Lega un <em>dominio</em> a una chiave pubblica. Firmato da una CA fidata — es. DigiCert, Let's Encrypt, Google Trust.</div></div>
  <div class="sc"><div class="sc-num">02</div><div class="sc-tit">Firma Digitale</div><div class="sc-txt">La CA firma con la sua <em>chiave privata</em>. Il browser verifica con la chiave pubblica della CA, preinstallata nel sistema.</div></div>
  <div class="sc"><div class="sc-num">03</div><div class="sc-tit">MITM Attack</div><div class="sc-txt">L'attaccante si interpone tra te e il server. Legge tutto solo se <em>accetti il suo certificato falso o non verificabile</em>.</div></div>
  <div class="sc"><div class="sc-num">04</div><div class="sc-tit">TLS Handshake</div><div class="sc-txt">Dopo la verifica, browser e server negoziano una <em>chiave di sessione</em> (ECDH). Traffico cifrato con AES-256-GCM.</div></div>
</div>

<div class="nav-tappo">
  <a href="Tappa6.php" class="btn-tappa back">← Torna alla Teoria</a>
</div>

<script>
// ────────────────────────────────────────────────────
//  BANCA DATI CASI
// ────────────────────────────────────────────────────
const CASI = [

  { titolo:'Certificato autentico vs falso', url:'http://banca-sicura.it/login',
    server:'🏦', srvLabel:'Banca Sicura',
    prompt:'// Il sito ha presentato un certificato — quale accetti?',
    cards:[
      { tipo:'valid', head:'valid', ico:'🔒', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'banca-sicura.it',c:'ok'},{k:'Autorità (CA)',v:'DigiCert Global Root CA',c:'ok'},{k:'Firma',v:'✓ Valida · SHA-256 + RSA-2048',c:'ok'},{k:'Scadenza',v:'31 Dic 2025',c:'n'},{k:'Impronta',v:'A3:F2:8C:11:4D:...',c:'ok'}],
        btn:'✓ Accetta e connetti', esito:'ok', stato:'secure',
        mLbl:'🔒 CONNESSIONE SICURA', mTxt:'>> Sessione cifrata · TLS 1.3 · AES-256-GCM',
        mSpieg:'Il certificato è emesso per esattamente questo dominio e firmato da una <em>CA fidata</em>. La catena di fiducia è verificata. La connessione è sicura.', urlFine:'https://banca-sicura.it/login' },
      { tipo:'fake', head:'fake', ico:'⚠️', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'banca-s1cura.it ← diverso!',c:'bad'},{k:'Autorità (CA)',v:'CA Sconosciuta (non trusted)',c:'bad'},{k:'Firma',v:'✗ Non verificabile',c:'bad'},{k:'Scadenza',v:'31 Dic 2025',c:'n'},{k:'Impronta',v:'FF:00:DE:AD:BE:EF:...',c:'bad'}],
        btn:'⚠ Accetta comunque', esito:'bad', stato:'mitm',
        mLbl:'☠ ATTACCO MITM — DATI INTERCETTATI', mTxt:'>> Credenziali e IBAN esposti in chiaro',
        mSpieg:'Hai accettato un certificato con dominio diverso (<em class="r">banca-s1cura</em> invece di banca-sicura) firmato da una CA sconosciuta. Tecnica: <em class="r">typosquatting</em>. L\'attaccante legge tutto il traffico.', urlFine:'⚠ NON SICURO — banca-s1cura.it' },
    ]
  },

  { titolo:'Certificato scaduto', url:'https://negozio-online.it/checkout',
    server:'🛒', srvLabel:'Negozio Online',
    prompt:'// Stai per pagare. Quale certificato è sicuro?',
    cards:[
      { tipo:'fake', head:'fake', ico:'⚠️', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'negozio-online.it',c:'n'},{k:'Autorità (CA)',v:"Let's Encrypt",c:'ok'},{k:'Firma',v:'✓ Valida (era)',c:'warn'},{k:'Scadenza',v:'⚠ 12 Mar 2024 — SCADUTO',c:'bad'},{k:'Validità',v:'Scaduto da oltre 1 anno',c:'bad'}],
        btn:'⚠ Accetta lo stesso', esito:'bad', stato:'warn',
        mLbl:'⚠ CERTIFICATO SCADUTO — RISCHIO', mTxt:'>> La sessione non offre garanzie di sicurezza',
        mSpieg:'Un certificato scaduto non è più controllato dalla CA. La chiave privata potrebbe essere compromessa. Potrebbe essere un server legittimo trascurato o un MITM con certificato rubato. <em class="r">Non accettare mai certificati scaduti</em> su siti di pagamento.', urlFine:'⚠ Certificato scaduto — negozio-online.it' },
      { tipo:'valid', head:'valid', ico:'🔒', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'negozio-online.it',c:'ok'},{k:'Autorità (CA)',v:"Let's Encrypt R3",c:'ok'},{k:'Firma',v:'✓ Valida · ECDSA P-256',c:'ok'},{k:'Scadenza',v:'15 Giu 2025 — valido',c:'ok'},{k:'Validità',v:'Valido ancora 90 giorni',c:'ok'}],
        btn:'✓ Accetta e paga', esito:'ok', stato:'secure',
        mLbl:'🔒 PAGAMENTO SICURO', mTxt:'>> Dati carta cifrati con TLS 1.3',
        mSpieg:"<em>Let's Encrypt</em> rilascia certificati da 90 giorni per forzare rinnovi frequenti — un buon segnale di manutenzione attiva. Il certificato è valido e la CA garantisce che il server è ancora legittimo.", urlFine:'https://negozio-online.it/checkout' },
    ]
  },

  { titolo:'Wildcard vs subdominio falso', url:'https://account.google.com/login',
    server:'🔍', srvLabel:'Google',
    prompt:'// Stai accedendo al tuo account Google. Quale è autentico?',
    cards:[
      { tipo:'valid', head:'valid', ico:'🔒', label:'Certificato Wildcard',
        campi:[{k:'Emesso per',v:'*.google.com (wildcard)',c:'ok'},{k:'Copre',v:'account.google.com ✓',c:'ok'},{k:'Autorità (CA)',v:'GTS CA 1C3 (Google Trust)',c:'ok'},{k:'Firma',v:'✓ Valida · ECDSA P-256',c:'ok'},{k:'CT Log',v:'✓ Certificate Transparency',c:'ok'}],
        btn:'✓ Accetta — è Google', esito:'ok', stato:'secure',
        mLbl:'🔒 ACCOUNT GOOGLE — SICURO', mTxt:'>> Certificato wildcard verificato',
        mSpieg:'Un certificato wildcard <em>*.google.com</em> copre tutti i sottodomini di google.com. Google usa la propria CA (GTS) ed è loggato nel CT Log — impossibile falsificarlo senza essere immediatamente scoperti.', urlFine:'https://account.google.com/login' },
      { tipo:'fake', head:'fake', ico:'🚨', label:'Certificato Sospetto',
        campi:[{k:'Emesso per',v:'account.google.com.login-verify.net',c:'bad'},{k:'Dominio reale',v:'login-verify.net ← NON Google',c:'bad'},{k:'Autorità (CA)',v:'ZeroSSL (non Google)',c:'warn'},{k:'Firma',v:'✓ Tecnicamente valida',c:'warn'},{k:'Trucco',v:'Subdominio per ingannare',c:'bad'}],
        btn:'⚠ Sembra Google...', esito:'bad', stato:'mitm',
        mLbl:'☠ PHISHING AVANZATO', mTxt:'>> Credenziali Google rubate',
        mSpieg:'Il certificato è <em class="r">tecnicamente valido</em> ma emesso per <em class="r">login-verify.net</em>. L\'attaccante ha messo "account.google.com" come sottodominio per confondere. Guarda sempre la parte <em>finale</em> del dominio — l\'ultima prima dello slash.', urlFine:'⚠ Dominio sospetto — login-verify.net' },
    ]
  },

  { titolo:'Certificato self-signed', url:'https://homebanking.bnl.it/accesso',
    server:'🏛', srvLabel:'BNL Homebanking',
    prompt:'// Il tuo homebanking ha presentato questi certificati. Quale è sicuro?',
    cards:[
      { tipo:'wcrd', head:'warn', ico:'⚠️', label:'Certificato Self-Signed',
        campi:[{k:'Emesso per',v:'homebanking.bnl.it',c:'n'},{k:'Emesso da',v:'homebanking.bnl.it (stesso!)',c:'bad'},{k:'Tipo',v:'Self-signed — nessuna CA',c:'bad'},{k:'Firma',v:'⚠ Firmato da sé stesso',c:'warn'},{k:'Verifica identità',v:'✗ Impossibile',c:'bad'}],
        btn:'⚠ Accetta comunque', esito:'bad', stato:'warn',
        mLbl:'⚠ NESSUNA GARANZIA D\'IDENTITÀ', mTxt:'>> Non puoi sapere se questo è davvero BNL',
        mSpieg:'Chiunque può creare un certificato self-signed per <em class="r">qualsiasi dominio</em>. Non c\'è una CA terza a garantire l\'identità. Le banche reali usano sempre CA riconosciute — questo è un segnale di attacco o errore grave.', urlFine:'⚠ Certificato autofirmato — homebanking.bnl.it' },
      { tipo:'valid', head:'valid', ico:'🔒', label:'Certificato EV SSL',
        campi:[{k:'Emesso per',v:'BNL – Banca Nazionale del Lavoro',c:'ok'},{k:'Dominio',v:'homebanking.bnl.it',c:'ok'},{k:'Tipo',v:'Extended Validation (EV)',c:'ok'},{k:'Autorità (CA)',v:'Entrust Certification Authority',c:'ok'},{k:'Organizzazione',v:'✓ Verificata fisicamente da Entrust',c:'ok'}],
        btn:'✓ Accetta — certificato EV', esito:'ok', stato:'secure',
        mLbl:'🔒 BANCA VERIFICATA — EV SSL', mTxt:'>> Identità aziendale confermata',
        mSpieg:'I certificati <em>Extended Validation (EV)</em> richiedono che la CA verifichi fisicamente l\'organizzazione. Sono il massimo livello di fiducia. Il nome "BNL – Banca Nazionale del Lavoro" è nel certificato stesso.', urlFine:'https://homebanking.bnl.it/accesso' },
    ]
  },

  { titolo:'CT Log assente', url:'https://secure.paypal.com/checkout',
    server:'💳', srvLabel:'PayPal',
    prompt:'// Stai completando un pagamento PayPal. Analizza il CT Log.',
    cards:[
      { tipo:'valid', head:'valid', ico:'🔒', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'secure.paypal.com',c:'ok'},{k:'Autorità (CA)',v:'DigiCert EV CA',c:'ok'},{k:'CT Log',v:'✓ Google Argon + Cloudflare',c:'ok'},{k:'Firma',v:'✓ Valida · RSA-2048',c:'ok'},{k:'HSTS',v:'✓ Preloaded · max-age 2 anni',c:'ok'}],
        btn:'✓ Accetta — tutto ok', esito:'ok', stato:'secure',
        mLbl:'🔒 PAGAMENTO PAYPAL — VERIFICATO', mTxt:'>> Certificato loggato nel CT Log pubblico',
        mSpieg:'Il <em>Certificate Transparency Log</em> è un registro pubblico di tutti i certificati emessi. PayPal è su più CT Log: impossibile emettere un certificato falso per il suo dominio senza essere scoperti immediatamente.', urlFine:'https://secure.paypal.com/checkout' },
      { tipo:'fake', head:'fake', ico:'🚨', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'secure.paypal.com',c:'n'},{k:'Autorità (CA)',v:'DigiCert EV CA',c:'n'},{k:'CT Log',v:'✗ Assente — NON loggato',c:'bad'},{k:'Firma',v:'? Non verificabile senza CT',c:'bad'},{k:'HSTS',v:'✗ Header assente',c:'bad'}],
        btn:'⚠ Accetta — sembra uguale', esito:'bad', stato:'mitm',
        mLbl:'☠ CERTIFICATO NON LOGGATO — FALSO', mTxt:'>> Dati PayPal intercettati',
        mSpieg:'Dal 2018 Chrome richiede che tutti i certificati siano nel <em class="r">CT Log</em>. Un certificato senza CT Log è quasi certamente falso. Anche se i dati sembrano identici, l\'assenza del CT Log smaschera il MITM.', urlFine:'⚠ CT Log assente — secure.paypal.com' },
    ]
  },

  { titolo:'HTTP vs HTTPS su sito medico', url:'http://portale-salute.it/referti',
    server:'🏥', srvLabel:'Portale Salute',
    prompt:'// Stai accedendo ai tuoi referti. Scegli la connessione.',
    cards:[
      { tipo:'wcrd', head:'fake', ico:'🔓', label:'Connessione HTTP',
        campi:[{k:'Protocollo',v:'HTTP — nessuna cifratura',c:'bad'},{k:'Certificato',v:'✗ Assente',c:'bad'},{k:'Dati',v:'In chiaro — tutti possono leggere',c:'bad'},{k:'HTTPS redirect',v:'✗ Non configurato',c:'bad'},{k:'Rischio',v:'Referti visibili su Wi-Fi pubblico',c:'bad'}],
        btn:'⚠ Continua in HTTP', esito:'bad', stato:'danger',
        mLbl:'☠ DATI MEDICI IN CHIARO', mTxt:'>> Referti, diagnosi e dati sanitari intercettabili',
        mSpieg:'HTTP trasmette tutto in <em class="r">testo leggibile</em>. Su Wi-Fi pubblico chiunque con Wireshark può leggere i referti. I dati sanitari sono protetti dal GDPR — un sito medico senza HTTPS è illegale in Europa.', urlFine:'⚠ http:// — nessuna cifratura' },
      { tipo:'valid', head:'valid', ico:'🔒', label:'Connessione HTTPS',
        campi:[{k:'Protocollo',v:'HTTPS — TLS 1.3',c:'ok'},{k:'Certificato',v:'✓ DigiCert Healthcare CA',c:'ok'},{k:'Dati',v:'Cifrati con AES-256-GCM',c:'ok'},{k:'HSTS',v:'✓ Attivo — forza HTTPS sempre',c:'ok'},{k:'Conformità',v:'✓ GDPR · ISO 27001',c:'ok'}],
        btn:'✓ Continua in HTTPS', esito:'ok', stato:'secure',
        mLbl:'🔒 DATI SANITARI PROTETTI', mTxt:'>> Referti cifrati end-to-end',
        mSpieg:'HTTPS cifra tutto prima di trasmettere. Anche su reti non sicure, nessuno può leggere i referti. L\'<em>HSTS</em> fa sì che il browser non accetti mai una connessione HTTP su questo sito in futuro.', urlFine:'https://portale-salute.it/referti' },
    ]
  },

  { titolo:'Chiave pubblica cambiata', url:'https://online.intesasanpaolo.com/login',
    server:'🏦', srvLabel:'Intesa Sanpaolo',
    prompt:'// Il certificato è valido ma la chiave pubblica è diversa da quella memorizzata.',
    cards:[
      { tipo:'wcrd', head:'warn', ico:'🚨', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'online.intesasanpaolo.com',c:'ok'},{k:'Autorità (CA)',v:'GlobalSign — valida',c:'ok'},{k:'Firma',v:'✓ Valida',c:'ok'},{k:'Chiave pubblica',v:'⚠ DIVERSA da visita precedente',c:'bad'},{k:'HPKP Warning',v:'Pin mismatch — chiave inattesa',c:'bad'}],
        btn:'⚠ Accetta comunque', esito:'bad', stato:'mitm',
        mLbl:'☠ POSSIBILE MITM — CHIAVE SOSTITUITA', mTxt:'>> Qualcuno potrebbe aver sostituito il certificato',
        mSpieg:'Il browser ricorda la chiave pubblica dei siti (<em class="r">key pinning</em>). Se cambia senza preavviso, può significare un MITM con certificato proprio — pur valido. Le banche cambiano raramente le chiavi senza notifica.', urlFine:'⚠ Chiave pubblica diversa — intesasanpaolo.com' },
      { tipo:'valid', head:'valid', ico:'🔒', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'online.intesasanpaolo.com',c:'ok'},{k:'Autorità (CA)',v:'GlobalSign EV CA',c:'ok'},{k:'Firma',v:'✓ Valida · RSA-4096',c:'ok'},{k:'Chiave pubblica',v:'✓ Corrisponde a visita precedente',c:'ok'},{k:'HPKP',v:'✓ Pin verificato',c:'ok'}],
        btn:'✓ Accetta — chiave verificata', esito:'ok', stato:'secure',
        mLbl:'🔒 CHIAVE VERIFICATA — SICURO', mTxt:'>> La chiave corrisponde — connessione autentica',
        mSpieg:'La chiave pubblica corrisponde alla visita precedente. Il server è lo stesso. Il <em>key pinning</em> è una protezione aggiuntiva: anche con un certificato valido, la chiave diversa smascherebbe un attaccante.', urlFine:'https://online.intesasanpaolo.com/login' },
    ]
  },

  { titolo:'Catena di certificazione interrotta', url:'https://imposta-rimborso.gov.it/accedi',
    server:'🏛', srvLabel:'Agenzia Entrate',
    prompt:'// Accesso al portale GOV. Esamina la catena di fiducia.',
    cards:[
      { tipo:'valid', head:'valid', ico:'🔒', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'imposta-rimborso.gov.it',c:'ok'},{k:'CA Intermedia',v:'Actalis S.p.A. — IT Gov CA',c:'ok'},{k:'Root CA',v:'✓ ISRG Root X1 (trusted)',c:'ok'},{k:'Catena',v:'✓ Leaf → Intermedia → Root',c:'ok'},{k:'Revoca OCSP',v:'✓ Non revocato',c:'ok'}],
        btn:'✓ Catena completa — accedi', esito:'ok', stato:'secure',
        mLbl:'🔒 PORTALE GOV — CATENA VERIFICATA', mTxt:'>> Identità istituzionale confermata',
        mSpieg:'La <em>catena di certificazione</em> collega il sito a una Root CA preinstallata. Ogni anello è firmato da quello superiore. Se la catena è completa e non revocata, l\'identità è garantita.', urlFine:'https://imposta-rimborso.gov.it/accedi' },
      { tipo:'fake', head:'fake', ico:'⚠️', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'imposta-rimborso.gov.it',c:'n'},{k:'CA Intermedia',v:'⚠ Certificato intermedio mancante',c:'bad'},{k:'Root CA',v:'✗ Catena incompleta',c:'bad'},{k:'Catena',v:'✗ Leaf → (vuoto) → Root??',c:'bad'},{k:'Revoca OCSP',v:'? Non verificabile',c:'bad'}],
        btn:'⚠ Accetta — il nome è giusto', esito:'bad', stato:'mitm',
        mLbl:'☠ CATENA INTERROTTA — IDENTITÀ NON VERIFICATA', mTxt:'>> Dati fiscali a rischio',
        mSpieg:'Una catena interrotta significa che <em class="r">non puoi verificare</em> che il certificato sia stato rilasciato legittimamente. Un attaccante può presentare un self-signed con il dominio giusto: il risultato è una catena rotta identica a questa.', urlFine:'⚠ Catena interrotta — imposta-rimborso.gov.it' },
    ]
  },

  { titolo:'Algoritmo di firma obsoleto (SHA-1)', url:'https://vecchio-istituto.edu.it/area-riservata',
    server:'🎓', srvLabel:'Istituto Edu',
    prompt:'// Portale universitario. Uno dei certificati usa crittografia obsoleta.',
    cards:[
      { tipo:'wcrd', head:'warn', ico:'⚠️', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'vecchio-istituto.edu.it',c:'n'},{k:'Autorità (CA)',v:'Comodo CA',c:'n'},{k:'Firma',v:'⚠ SHA-1 — algoritmo rotto dal 2017',c:'bad'},{k:'Chiave',v:'RSA-1024 — insufficiente',c:'bad'},{k:'Scadenza',v:'31 Dic 2025',c:'n'}],
        btn:'⚠ Accetta — ha un certificato', esito:'bad', stato:'warn',
        mLbl:'⚠ ALGORITMO OBSOLETO — RISCHIO COLLISIONE', mTxt:'>> SHA-1 è vulnerabile ad attacchi di collisione dal 2017',
        mSpieg:'SHA-1 è stato rotto: con potenza di calcolo sufficiente si può produrre un certificato falso con lo stesso hash. Google ha dimostrato questo attacco nel 2017 (<em class="r">SHAttered</em>). RSA-1024 è considerato insicuro dal 2010. Questo server non è aggiornato.', urlFine:'⚠ SHA-1 obsoleto — vecchio-istituto.edu.it' },
      { tipo:'valid', head:'valid', ico:'🔒', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'vecchio-istituto.edu.it',c:'ok'},{k:'Autorità (CA)',v:'Sectigo RSA CA',c:'ok'},{k:'Firma',v:'✓ SHA-256 — standard sicuro',c:'ok'},{k:'Chiave',v:'RSA-2048 — standard minimo',c:'ok'},{k:'Scadenza',v:'15 Set 2025 — valido',c:'ok'}],
        btn:'✓ Accetta — algoritmi aggiornati', esito:'ok', stato:'secure',
        mLbl:'🔒 ALGORITMI SICURI — OK', mTxt:'>> SHA-256 + RSA-2048 · standard attuale',
        mSpieg:'<em>SHA-256</em> è l\'algoritmo di firma standard attuale, senza vulnerabilità note. RSA-2048 è il minimo raccomandato dal NIST fino al 2030. Il certificato è aggiornato e sicuro.', urlFine:'https://vecchio-istituto.edu.it/area-riservata' },
    ]
  },

  { titolo:'Certificato per dominio diverso', url:'https://poste.it/online/login',
    server:'📮', srvLabel:'Poste Italiane',
    prompt:'// Accesso a Poste Italiane. Il certificato copre questo dominio?',
    cards:[
      { tipo:'fake', head:'fake', ico:'🚨', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'posteitaliane.it ← dominio diverso!',c:'bad'},{k:'Richiesto',v:'poste.it',c:'bad'},{k:'Autorità (CA)',v:'GlobalSign NV',c:'n'},{k:'Firma',v:'✓ Valida per posteitaliane.it',c:'warn'},{k:'Mismatch',v:'✗ Dominio non coperto',c:'bad'}],
        btn:'⚠ Accetta — è comunque Poste', esito:'bad', stato:'mitm',
        mLbl:'☠ DOMAIN MISMATCH — CERTIFICATO SBAGLIATO', mTxt:'>> Non sai con quale server stai davvero parlando',
        mSpieg:'Il certificato è valido per <em class="r">posteitaliane.it</em> ma stai visitando <em class="r">poste.it</em>: sono due domini diversi. Un attaccante può usare un certificato legittimo per un dominio simile per intercettare il traffico. Il browser mostra "NET::ERR_CERT_COMMON_NAME_INVALID".', urlFine:'⚠ Domain mismatch — poste.it / posteitaliane.it' },
      { tipo:'valid', head:'valid', ico:'🔒', label:'Certificato SSL/TLS',
        campi:[{k:'Emesso per',v:'poste.it',c:'ok'},{k:'SAN',v:'*.poste.it, poste.it, online.poste.it',c:'ok'},{k:'Autorità (CA)',v:'DigiCert Inc CA',c:'ok'},{k:'Firma',v:'✓ Valida · ECDSA P-256',c:'ok'},{k:'Dominio richiesto',v:'✓ Coperto dal SAN',c:'ok'}],
        btn:'✓ Accetta — dominio corretto', esito:'ok', stato:'secure',
        mLbl:'🔒 POSTE ITALIANE — DOMINIO VERIFICATO', mTxt:'>> SAN include poste.it — certificato corretto',
        mSpieg:'Il campo <em>Subject Alternative Name (SAN)</em> elenca tutti i domini coperti. poste.it è esplicitamente incluso. La firma è ECDSA P-256, più efficiente di RSA a parità di sicurezza.', urlFine:'https://poste.it/online/login' },
    ]
  },

];

// ────────────────────────────────────────────────────
//  STATO
// ────────────────────────────────────────────────────
let shuffled=[], idx=0, sOk=0, sBad=0, sTot=0;

function rnd(a){ const b=[...a]; for(let i=b.length-1;i>0;i--){const j=Math.floor(Math.random()*(i+1));[b[i],b[j]]=[b[j],b[i]];} return b; }

// ────────────────────────────────────────────────────
//  CARICA CASO
// ────────────────────────────────────────────────────
function carica(){
  const c=shuffled[idx];
  document.getElementById('sOk').textContent=sOk;
  document.getElementById('sBad').textContent=sBad;
  document.getElementById('sTot').textContent=sTot;
  document.getElementById('cNum').textContent=sTot+1;
  document.getElementById('cTit').textContent=c.titolo;

  // Browser
  const bu=document.getElementById('bbUrl');
  bu.className='bb-url';
  document.getElementById('lockIco').textContent='🔓';
  document.getElementById('urlTxt').textContent=c.url;

  // Nodi
  ['nNet','nSrv'].forEach(id=>document.getElementById(id).className='ci');
  ['lNet','lSrv'].forEach(id=>document.getElementById(id).className='cl');
  ['l1','l2'].forEach(id=>document.getElementById(id).className='cli');
  document.getElementById('mitm').classList.remove('show');
  document.getElementById('nSrv').textContent=c.server;
  document.getElementById('lSrv').textContent=c.srvLabel;

  document.getElementById('cPrompt').textContent=c.prompt;

  // Cards (shuffled)
  const cards=rnd(c.cards);
  const grid=document.getElementById('cGrid');
  grid.innerHTML='';
  cards.forEach(card=>{
    const d=document.createElement('div');
    d.className=`cc ${card.tipo}`;
    d.innerHTML=`
      <div class="cc-head ${card.head}"><span class="cc-hlabel">${card.label}</span><span>${card.ico}</span></div>
      <div class="cc-body">${card.campi.map(f=>`<div class="cf"><div class="cfk">${f.k}</div><div class="cfv ${f.c}">${f.v}</div></div>`).join('')}</div>
      <button class="cc-btn">${card.btn}</button>`;
    d.onclick=()=>scegli(card,d);
    grid.appendChild(d);
  });

  document.getElementById('msg').classList.remove('show');
  document.getElementById('azioni').classList.remove('show');
}

// ────────────────────────────────────────────────────
//  SCELTA
// ────────────────────────────────────────────────────
function scegli(card,el){
  document.querySelectorAll('.cc').forEach(e=>e.classList.add('disabled'));
  const ok=card.esito==='ok';
  el.classList.remove('disabled');
  el.classList.add(ok?'sel-ok':'sel-bad');
  if(ok)sOk++;else sBad++;
  sTot++;
  document.getElementById('sOk').textContent=sOk;
  document.getElementById('sBad').textContent=sBad;
  document.getElementById('sTot').textContent=sTot;

  // Browser
  const bu=document.getElementById('bbUrl');
  const s=card.stato;
  bu.classList.add(s==='secure'?'secure':s==='mitm'||s==='danger'?'danger':'warn');
  document.getElementById('lockIco').textContent=s==='secure'?'🔒':'⚠️';
  document.getElementById('urlTxt').textContent=card.urlFine;

  // Nodi
  const nc=s==='secure'?'active':s==='mitm'||s==='danger'?'danger':'warn';
  ['nNet','nSrv'].forEach(id=>document.getElementById(id).classList.add(nc));
  ['lNet','lSrv'].forEach(id=>document.getElementById(id).classList.add(nc));
  ['l1','l2'].forEach(id=>document.getElementById(id).classList.add(nc));
  if(s==='mitm') document.getElementById('mitm').classList.add('show');

  // Messaggio
  const mst=s==='secure'?'ok':s==='warn'?'warn':'bad';
  const msg=document.getElementById('msg');
  document.getElementById('mLbl').textContent=card.mLbl;
  document.getElementById('mLbl').className='msg-lbl '+mst;
  document.getElementById('mTxt').textContent=card.mTxt;
  document.getElementById('mTxt').className='msg-txt '+mst;
  document.getElementById('mSpieg').innerHTML=card.mSpieg;
  msg.classList.add('show');

  // Azioni
  const esito=document.getElementById('esito');
  esito.textContent=ok?'✓ Risposta corretta':'✗ Scelta sbagliata';
  esito.className='esito '+(ok?'ok':'bad');
  document.getElementById('azioni').classList.add('show');
}

// ────────────────────────────────────────────────────
//  PROSSIMO CASO
// ────────────────────────────────────────────────────
function nextCaso(){
  idx=(idx+1)%shuffled.length;
  if(idx===0) shuffled=rnd(CASI);
  const w=document.getElementById('gioco');
  w.style.opacity='0'; w.style.transform='translateY(8px)';
  setTimeout(()=>{
    carica();
    w.style.opacity='1'; w.style.transform='translateY(0)';
  },220);
}

// INIT
shuffled=rnd(CASI);
carica();
</script>
</body>
</html>