<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$name  = htmlspecialchars($_SESSION["user"]["name"]);

// Friendly time-based greeting
$hour = (int) date("H");
if ($hour < 12)      $timeGreet = "Good morning";
elseif ($hour < 18)  $timeGreet = "Good afternoon";
else                 $timeGreet = "Good evening";

// Derive initials from name
$parts    = explode(" ", $name);
$initials = strtoupper(implode("", array_map(fn($p) => mb_substr($p,0,1), array_slice($parts,0,2))));

// Handle logout
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Welcome, <?= $first ?>!</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg:       #0c0f1a;
    --panel:    #13172b;
    --border:   rgba(255,255,255,0.07);
    --gold:     #c9a96e;
    --gold-dim: #a07840;
    --text:     #e8e4dc;
    --muted:    #7a7a9a;
    --input-bg: #0e1120;
    --radius:   14px;
  }

  body {
    min-height: 100vh;
    background: var(--bg);
    font-family: 'DM Sans', sans-serif;
    color: var(--text);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px 16px;
    background-image:
      radial-gradient(ellipse 70% 55% at 50% -5%, rgba(201,169,110,0.10) 0%, transparent 65%),
      radial-gradient(ellipse 50% 45% at 10%  110%, rgba(100,80,200,0.07) 0%, transparent 55%);
    overflow: hidden;
  }

  /* floating particles */
  .particles { position: fixed; inset: 0; pointer-events: none; z-index: 0; }
  .p {
    position: absolute;
    border-radius: 50%;
    background: var(--gold);
    opacity: 0;
    animation: float linear infinite;
  }

  @keyframes float {
    0%   { opacity: 0;    transform: translateY(0)     scale(0.5); }
    10%  { opacity: 0.25; }
    90%  { opacity: 0.15; }
    100% { opacity: 0;    transform: translateY(-110vh) scale(1.2); }
  }

  /* card */
  .card {
    position: relative; z-index: 1;
    width: 100%;
    max-width: 500px;
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 28px;
    padding: 52px 44px;
    box-shadow: 0 40px 100px rgba(0,0,0,0.55), 0 0 0 1px rgba(201,169,110,0.07);
    text-align: center;
    animation: rise 0.7s cubic-bezier(0.22,1,0.36,1) both;
  }

  @keyframes rise {
    from { opacity: 0; transform: translateY(36px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0)    scale(1); }
  }

  /* avatar */
  .avatar {
    width: 80px; height: 80px;
    margin: 0 auto 24px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold), var(--gold-dim));
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: #0c0f1a;
    font-weight: 700;
    box-shadow: 0 0 0 6px rgba(201,169,110,0.12);
    animation: pop 0.6s 0.3s cubic-bezier(0.22,1,0.36,1) both;
  }

  @keyframes pop {
    from { transform: scale(0.6); opacity: 0; }
    to   { transform: scale(1);   opacity: 1; }
  }

  .greeting-small {
    font-size: 0.85rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 10px;
    animation: fadein 0.5s 0.5s both;
  }

  h1 {
    font-family: 'Playfair Display', serif;
    font-size: 2.4rem;
    font-weight: 700;
    line-height: 1.15;
    margin-bottom: 10px;
    background: linear-gradient(135deg, #fff 50%, var(--gold));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: fadein 0.5s 0.55s both;
  }

  .tagline {
    font-size: 0.95rem;
    color: var(--muted);
    margin-bottom: 32px;
    line-height: 1.6;
    animation: fadein 0.5s 0.6s both;
  }

  /* info pill */
  .info-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--input-bg);
    border: 1px solid var(--border);
    border-radius: 99px;
    padding: 8px 18px;
    font-size: 0.82rem;
    color: var(--muted);
    margin-bottom: 36px;
    animation: fadein 0.5s 0.65s both;
  }
  .info-pill span { color: var(--text); }

  /* divider */
  .divider {
    height: 1px;
    background: var(--border);
    margin: 0 0 28px;
    animation: fadein 0.5s 0.7s both;
  }

  /* stat cards */
  .stats {
    display: flex;
    gap: 12px;
    margin-bottom: 32px;
    animation: fadein 0.5s 0.72s both;
  }
  .stat {
    flex: 1;
    background: var(--input-bg);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px 12px;
  }
  .stat-val {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: var(--gold);
    font-weight: 700;
    margin-bottom: 2px;
  }
  .stat-label {
    font-size: 0.72rem;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.07em;
  }

  /* buttons */
  .actions {
    display: flex; gap: 12px;
    animation: fadein 0.5s 0.75s both;
  }
  .btn {
    flex: 1;
    padding: 13px;
    border-radius: var(--radius);
    font-family: 'DM Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: opacity 0.2s, transform 0.15s;
    letter-spacing: 0.03em;
    border: none;
  }
  .btn:hover  { opacity: 0.82; transform: translateY(-1px); }
  .btn:active { transform: translateY(0); }
  .btn-primary {
    background: linear-gradient(135deg, var(--gold), var(--gold-dim));
    color: #0c0f1a;
  }
  .btn-ghost {
    background: transparent;
    border: 1px solid var(--border) !important;
    color: var(--muted);
  }

  @keyframes fadein {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 480px) {
    .card { padding: 40px 22px; }
    h1 { font-size: 1.9rem; }
    .actions { flex-direction: column; }
  }
</style>
</head>
<body>

<!-- Ambient particles -->
<div class="particles" id="pts"></div>

<div class="card">
  <!-- Avatar with initials -->
  <div class="avatar"><?= $initials ?></div>

  <p class="greeting-small"><?= $timeGreet ?></p>
  <h1>Hello, <?= $name ?>!</h1>
  <p class="tagline">You're successfully signed in.</p>

  <div class="divider"></div>

  <div class="actions">
   
    <button class="btn btn-ghost" onclick="location.href='?logout=1'">Sign Out</button>
  </div>
</div>

<script>
/* Spawn gentle floating particles */
(function() {
  const container = document.getElementById('pts');
  for (let i = 0; i < 18; i++) {
    const p = document.createElement('div');
    p.className = 'p';
    const size = Math.random() * 4 + 2;
    p.style.cssText = `
      width:${size}px; height:${size}px;
      left:${Math.random()*100}%;
      bottom:${Math.random()*10-5}%;
      animation-duration:${Math.random()*14+10}s;
      animation-delay:${Math.random()*12}s;
    `;
    container.appendChild(p);
  }
})();
</script>
</body>
</html>
