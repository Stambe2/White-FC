<?php

// ─── Logica del Cifrario di Cesare ───────────────────────────────────────────

function cifra(string $testo, int $chiave): string {
    $risultato = '';
    foreach (str_split(strtoupper($testo)) as $char) {
        if (ctype_alpha($char)) {
            $risultato .= chr((ord($char) - 65 + $chiave) % 26 + 65);
        } else {
            $risultato .= $char;
        }
    }
    return $risultato;
}

function decifra(string $testo, int $chiave): string {
    return cifra($testo, 26 - ($chiave % 26));
}

// ─── Parole con suggerimenti ──────────────────────────────────────────────────
$parole = [
    ['parola' => 'GLADIATORE', 'suggerimento' => 'Combattente dell\'arena romana'],
    ['parola' => 'SENATO',     'suggerimento' => 'L\'assemblea dei patrizi romani'],
    ['parola' => 'LEGIONE',    'suggerimento' => 'Unità militare di Roma'],
    ['parola' => 'AQUILA',     'suggerimento' => 'Simbolo delle insegne romane'],
    ['parola' => 'CESARE',     'suggerimento' => 'Il grande condottiero e dittatore'],
    ['parola' => 'COLOSSEO',   'suggerimento' => 'Il famoso anfiteatro di Roma'],
    ['parola' => 'TRIBUNO',    'suggerimento' => 'Magistrato a difesa della plebe'],
    ['parola' => 'RUBICONE',   'suggerimento' => 'Il fiume che non si doveva attraversare'],
];

// ─── Sessione e stato del gioco ───────────────────────────────────────────────
session_start();

// Reset
if (isset($_GET['reset'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Inizia nuova partita o carica quella in corso
if (!isset($_SESSION['parola'])) {
    $scelta                = $parole[array_rand($parole)];
    $_SESSION['parola']    = $scelta['parola'];
    $_SESSION['suggerimento'] = $scelta['suggerimento'];
    $_SESSION['chiave']    = rand(1, 12);
    $_SESSION['tentativi'] = 0;
    $_SESSION['max_tentativi'] = 6;
    $_SESSION['vinto']     = false;
    $_SESSION['perso']     = false;
    $_SESSION['storico']   = [];
}

$parola    = $_SESSION['parola'];
$chiave    = $_SESSION['chiave'];
$suggerimento = $_SESSION['suggerimento'];
$cifrato   = cifra($parola, $chiave);
$messaggio = '';
$tipo_msg  = '';

// Gestione del tentativo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$_SESSION['vinto'] && !$_SESSION['perso']) {
    $risposta = strtoupper(trim($_POST['risposta'] ?? ''));
    
    if ($risposta === '') {
        $messaggio = 'Inserisci una risposta!';
        $tipo_msg  = 'warning';
    } else {
        $_SESSION['tentativi']++;
        $rimasti = $_SESSION['max_tentativi'] - $_SESSION['tentativi'];

        if ($risposta === $parola) {
            $_SESSION['vinto'] = true;
            $messaggio = 'VICTORIA! Hai decifrato il messaggio segreto di Cesare!';
            $tipo_msg  = 'success';
        } else {
            // Feedback lettera per lettera
            $feedback = [];
            for ($i = 0; $i < strlen($parola); $i++) {
                $r = $risposta[$i] ?? '_';
                if ($r === $parola[$i]) {
                    $feedback[] = ['lettera' => $r, 'stato' => 'esatto'];
                } elseif (strpos($parola, $r) !== false) {
                    $feedback[] = ['lettera' => $r, 'stato' => 'presente'];
                } else {
                    $feedback[] = ['lettera' => $r === '' ? '_' : $r, 'stato' => 'assente'];
                }
            }
            $_SESSION['storico'][] = ['risposta' => $risposta, 'feedback' => $feedback];

            if ($_SESSION['tentativi'] >= $_SESSION['max_tentativi']) {
                $_SESSION['perso'] = true;
                $messaggio = 'SCONFITTA! Le legioni ti hanno catturato. La parola era: ' . $parola;
                $tipo_msg  = 'error';
            } else {
                $messaggio = "Sbagliato! Ti restano $rimasti tentativi.";
                $tipo_msg  = 'warning';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cifrario di Cesare</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@400;600&family=IM+Fell+English:ital@0;1&display=swap" rel="stylesheet">
<style>
  :root {
    --oro: #c8992a;
    --oro-chiaro: #f0c050;
    --rosso: #8b1a1a;
    --rosso-chiaro: #c0392b;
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

  /* ── Header ── */
  header {
    text-align: center;
    margin-bottom: 2.5rem;
    margin-top: 100px;
    animation: fadeDown 0.8s ease both;
  }

  .eagle {
    font-size: 3rem;
    line-height: 1;
    filter: drop-shadow(0 0 12px rgba(200, 153, 42, 0.6));
    margin-bottom: 0.5rem;
  }

  h1 {
    font-family: 'Cinzel Decorative', serif;
    font-size: clamp(1.4rem, 4vw, 2.4rem);
    font-weight: 900;
    background: linear-gradient(135deg, var(--oro-chiaro) 0%, var(--oro) 50%, #a07010 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 0.08em;
    text-shadow: none;
    margin-bottom: 0.3rem;
  }

  .sottotitolo {
    font-family: 'IM Fell English', serif;
    font-style: italic;
    color: var(--marmo-scuro);
    font-size: 0.95rem;
    letter-spacing: 0.05em;
  }

  .divisore {
    width: 200px;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--oro), transparent);
    margin: 0.8rem auto;
  }

  /* ── Card principale ── */
  .card {
    background: linear-gradient(160deg, var(--pietra) 0%, var(--inchiostro) 100%);
    border: 1px solid rgba(200, 153, 42, 0.3);
    border-radius: 4px;
    padding: 2rem;
    width: 100%;
    max-width: 640px;
    box-shadow:
      0 0 0 1px rgba(200, 153, 42, 0.1),
      0 20px 60px rgba(0, 0, 0, 0.6),
      inset 0 1px 0 rgba(200, 153, 42, 0.15);
    animation: fadeUp 0.8s ease 0.2s both;
    position: relative;
  }

  .card::before {
    content: '';
    position: absolute;
    top: 8px; left: 8px; right: 8px; bottom: 8px;
    border: 1px solid rgba(200, 153, 42, 0.08);
    border-radius: 3px;
    pointer-events: none;
  }

  /* ── Sezione cifrato ── */
  .sezione-label {
    font-size: 0.65rem;
    letter-spacing: 0.2em;
    color: var(--oro);
    text-transform: uppercase;
    margin-bottom: 0.5rem;
    opacity: 0.8;
  }

  .cifrato-box {
    background: rgba(0,0,0,0.4);
    border: 1px solid rgba(200,153,42,0.2);
    border-radius: 3px;
    padding: 1rem 1.2rem;
    margin-bottom: 1.5rem;
    text-align: center;
  }

  .cifrato-testo {
    font-family: 'Cinzel Decorative', serif;
    font-size: clamp(1.1rem, 3vw, 1.6rem);
    letter-spacing: 0.25em;
    color: var(--oro-chiaro);
    text-shadow: 0 0 20px rgba(200, 153, 42, 0.4);
    word-break: break-all;
  }

  .chiave-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: rgba(139, 26, 26, 0.3);
    border: 1px solid rgba(200, 153, 42, 0.25);
    border-radius: 2px;
    padding: 0.3rem 0.8rem;
    font-size: 0.78rem;
    color: var(--oro-chiaro);
    margin-top: 0.6rem;
  }

  .suggerimento-box {
    display: flex;
    align-items: flex-start;
    gap: 0.6rem;
    background: rgba(139, 105, 20, 0.1);
    border-left: 3px solid var(--oro);
    padding: 0.6rem 0.8rem;
    margin-bottom: 1.5rem;
    font-family: 'IM Fell English', serif;
    font-style: italic;
    font-size: 0.9rem;
    color: var(--marmo-scuro);
    border-radius: 0 3px 3px 0;
  }

  /* ── Storico tentativi ── */
  .storico {
    margin-bottom: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }

  .tentativo-riga {
    display: flex;
    gap: 0.35rem;
    justify-content: center;
    animation: slideIn 0.3s ease both;
  }

  .lettera-box {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Cinzel Decorative', serif;
    font-size: 1rem;
    font-weight: 700;
    border-radius: 3px;
    border: 2px solid transparent;
    transition: all 0.2s;
  }

  .lettera-box.esatto {
    background: rgba(34, 100, 34, 0.7);
    border-color: #4a9a4a;
    color: #90ee90;
    box-shadow: 0 0 8px rgba(74, 154, 74, 0.4);
  }

  .lettera-box.presente {
    background: rgba(139, 105, 20, 0.6);
    border-color: var(--oro);
    color: var(--oro-chiaro);
    box-shadow: 0 0 8px rgba(200, 153, 42, 0.3);
  }

  .lettera-box.assente {
    background: rgba(40, 30, 20, 0.8);
    border-color: rgba(200, 153, 42, 0.15);
    color: #555;
  }

  /* ── Tentativi rimasti ── */
  .tentativi-rimasti {
    display: flex;
    gap: 0.4rem;
    justify-content: center;
    margin-bottom: 1.5rem;
  }

  .pallino {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--rosso-chiaro);
    box-shadow: 0 0 6px rgba(192, 57, 43, 0.5);
    transition: all 0.3s;
  }

  .pallino.usato {
    background: rgba(40,30,20,0.8);
    box-shadow: none;
    border: 1px solid rgba(200,153,42,0.2);
  }

  /* ── Form input ── */
  .form-group {
    display: flex;
    gap: 0.6rem;
    margin-bottom: 1rem;
  }

  input[type="text"] {
    flex: 1;
    background: rgba(0,0,0,0.5);
    border: 1px solid rgba(200,153,42,0.3);
    border-radius: 3px;
    color: var(--marmo);
    font-family: 'Cinzel Decorative', serif;
    font-size: 1rem;
    letter-spacing: 0.15em;
    padding: 0.7rem 1rem;
    text-transform: uppercase;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
  }

  input[type="text"]:focus {
    border-color: var(--oro);
    box-shadow: 0 0 12px rgba(200, 153, 42, 0.2);
  }

  input[type="text"]::placeholder { color: rgba(200,180,140,0.3); }

  .btn {
    padding: 0.7rem 1.4rem;
    border: 1px solid var(--oro);
    border-radius: 3px;
    background: linear-gradient(135deg, rgba(200,153,42,0.2), rgba(139,105,20,0.3));
    color: var(--oro-chiaro);
    font-family: 'Cinzel', serif;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.12em;
    cursor: pointer;
    transition: all 0.2s;
    text-transform: uppercase;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    white-space: nowrap;
  }

  .btn:hover {
    background: linear-gradient(135deg, rgba(200,153,42,0.35), rgba(139,105,20,0.5));
    box-shadow: 0 0 15px rgba(200,153,42,0.25);
    transform: translateY(-1px);
  }

  .btn:active { transform: translateY(0); }

  .btn-reset {
    border-color: rgba(200,153,42,0.3);
    background: transparent;
    color: var(--marmo-scuro);
    width: 100%;
    justify-content: center;
  }
  
  nav {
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

  /* ── Messaggio ── */
  .messaggio {
    border-radius: 3px;
    padding: 0.8rem 1rem;
    margin-bottom: 1rem;
    font-family: 'IM Fell English', serif;
    font-style: italic;
    font-size: 0.92rem;
    text-align: center;
    animation: fadeIn 0.4s ease both;
  }

  .messaggio.success {
    background: rgba(34,100,34,0.25);
    border: 1px solid rgba(74,154,74,0.5);
    color: #90ee90;
  }

  .messaggio.warning {
    background: rgba(139,100,20,0.2);
    border: 1px solid rgba(200,153,42,0.4);
    color: var(--oro-chiaro);
  }

  .messaggio.error {
    background: rgba(139,26,26,0.3);
    border: 1px solid rgba(192,57,43,0.5);
    color: #ff9090;
  }

  /* ── Legenda ── */
  .legenda {
    display: flex;
    gap: 1rem;
    justify-content: center;
    font-size: 0.7rem;
    color: var(--marmo-scuro);
    margin-bottom: 1.2rem;
    letter-spacing: 0.05em;
    flex-wrap: wrap;
  }

  .legenda-item {
    display: flex;
    align-items: center;
    gap: 0.4rem;
  }

  .legenda-dot {
    width: 10px;
    height: 10px;
    border-radius: 2px;
  }

  /* ── Alfabeto di riferimento ── */
  .alfabeto-section {
    margin-top: 1.5rem;
    padding-top: 1.2rem;
    border-top: 1px solid rgba(200,153,42,0.15);
  }

  .alfabeto-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 0.3rem;
    justify-content: center;
    margin-top: 0.6rem;
  }

  .alfa-pair {
    background: rgba(0,0,0,0.3);
    border: 1px solid rgba(200,153,42,0.15);
    border-radius: 2px;
    padding: 0.25rem 0.4rem;
    text-align: center;
    min-width: 36px;
  }

  .alfa-orig {
    font-size: 0.6rem;
    color: var(--marmo-scuro);
    font-family: 'Cinzel', serif;
  }

  .alfa-cifr {
    font-size: 0.75rem;
    color: var(--oro-chiaro);
    font-family: 'Cinzel Decorative', serif;
  }

  /* ── Animazioni ── */
  @keyframes fadeDown {
    from { opacity: 0; transform: translateY(-20px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
  }

  @keyframes slideIn {
    from { opacity: 0; transform: translateX(-10px); }
    to   { opacity: 1; transform: translateX(0); }
  }

  @keyframes shimmer {
    0%   { filter: drop-shadow(0 0 8px rgba(200,153,42,0.4)); }
    50%  { filter: drop-shadow(0 0 20px rgba(200,153,42,0.8)); }
    100% { filter: drop-shadow(0 0 8px rgba(200,153,42,0.4)); }
  }

  .vinto .eagle { animation: shimmer 1.5s ease infinite; }
</style>
</head>
<body class="<?= $_SESSION['vinto'] ? 'vinto' : '' ?>">
<nav>
  <div class="nav-logo">CRITTOGRAFIA ANTICA</div>
  <div class="nav-links">
    <a href="index.php" class="active">Home</a>
    <a href="Ciurma.php">Ciurma</a>
    <a href="contatti.php">Contatti</a>
  </div>
</nav>

<header>
  <div class="eagle">������</div>
  <h1>Cifrario di Cesare</h1>
  <div class="divisore"></div>
  <p class="sottotitolo">Decifra il messaggio segreto dei legionari romani</p>
</header>

<div class="card">

  <!-- Messaggio cifrato -->
  <p class="sezione-label">⚔ Messaggio cifrato</p>
  <div class="cifrato-box">
    <div class="cifrato-testo"><?= htmlspecialchars($cifrato) ?></div>
    <div class="chiave-badge">
      ������ Chiave di cifratura: <strong><?= $chiave ?></strong> posizioni
    </div>
  </div>

  <!-- Suggerimento -->
  <div class="suggerimento-box">
    ������ <em><?= htmlspecialchars($suggerimento) ?></em>
  </div>

  <!-- Tentativi rimasti -->
  <p class="sezione-label" style="text-align:center">Vite rimaste</p>
  <div class="tentativi-rimasti">
    <?php for ($i = 0; $i < $_SESSION['max_tentativi']; $i++): ?>
      <div class="pallino <?= $i < $_SESSION['tentativi'] ? 'usato' : '' ?>"></div>
    <?php endfor; ?>
  </div>

  <!-- Storico tentativi -->
  <?php if (!empty($_SESSION['storico'])): ?>
    <p class="sezione-label" style="text-align:center;margin-bottom:0.6rem">Tentativi precedenti</p>
    <div class="storico">
      <?php foreach ($_SESSION['storico'] as $tent): ?>
        <div class="tentativo-riga">
          <?php foreach ($tent['feedback'] as $fb): ?>
            <div class="lettera-box <?= $fb['stato'] ?>"><?= htmlspecialchars($fb['lettera']) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
    
    <!-- Legenda -->
    <div class="legenda">
      <div class="legenda-item">
        <div class="legenda-dot" style="background:#4a9a4a"></div> Lettera esatta e posizione esatta
      </div>
      <div class="legenda-item">
        <div class="legenda-dot" style="background:var(--oro)"></div> Lettera presente, posizione sbagliata
      </div>
      <div class="legenda-item">
        <div class="legenda-dot" style="background:#333"></div> Lettera assente
      </div>
    </div>
  <?php endif; ?>

  <!-- Messaggio di stato -->
  <?php if ($messaggio): ?>
    <div class="messaggio <?= $tipo_msg ?>"><?= htmlspecialchars($messaggio) ?></div>
  <?php endif; ?>

  <!-- Form -->
  <?php if (!$_SESSION['vinto'] && !$_SESSION['perso']): ?>
    <form method="POST">
      <div class="form-group">
        <input
          type="text"
          name="risposta"
          placeholder="Scrivi la parola decifrata..."
          maxlength="20"
          autofocus
          autocomplete="off"
        >
        <button type="submit" class="btn">⚔ Decifra</button>
      </div>
    </form>
  <?php endif; ?>

  <!-- Reset -->
  <a href="?reset=1" class="btn btn-reset">������ Nuova partita</a>

  <!-- Tabella alfabeto di riferimento -->
  <div class="alfabeto-section">
    <p class="sezione-label" style="text-align:center">������ Tabella del cifrario (chiave <?= $chiave ?>)</p>
    <div style="text-align:center;font-size:0.65rem;color:var(--marmo-scuro);margin-bottom:0.5rem;font-family:'IM Fell English',serif;font-style:italic;">
      lettera cifrata → lettera originale
    </div>
    <div class="alfabeto-grid">
      <?php for ($i = 0; $i < 26; $i++):
        $cifrata   = chr(65 + $i);                      // lettera cifrata (quella nel messaggio)
        $originale = chr(($i - $chiave + 26) % 26 + 65); // lettera originale corrispondente
      ?>
        <div class="alfa-pair">
          <div class="alfa-cifr"><?= $cifrata ?></div>
          <div class="alfa-orig"><?= $originale ?></div>
        </div>
      <?php endfor; ?>
    </div>
  </div>

</div>

</body>
</html>