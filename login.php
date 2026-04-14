<?php
session_start();
require_once 'db.php';

// Redirect if already logged in
if (isset($_SESSION["user"])) {
    header("Location: welcome.php");
    exit;
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"]     ?? "");
    $password = $_POST["password"]      ?? "";

    if (empty($name) || empty($password)) {
        $errors[] = "Please enter your name and password.";
    } else {
        // Password format validation (must match what was set at registration)
        if (strlen($password) < 8)                    $errors[] = "Password must be at least 8 characters.";
        if (!preg_match('/[A-Z]/', $password))         $errors[] = "Password must contain at least one uppercase letter (A–Z).";
        if (!preg_match('/[a-z]/', $password))         $errors[] = "Password must contain at least one lowercase letter (a–z).";
        if (!preg_match('/[0-9]/', $password))         $errors[] = "Password must contain at least one number (0–9).";
        if (!preg_match('/[^A-Za-z0-9]/', $password)) $errors[] = "Password must contain at least one symbol (e.g. @, #, !).";

        if (empty($errors)) {
            $pdo  = getDB();
            $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE LOWER(name) = LOWER(?) LIMIT 1");
            $stmt->execute([$name]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user["password"])) {
                $_SESSION["user"] = ["name" => $user["name"]];
                header("Location: welcome.php");
                exit;
            } else {
                $errors[] = "Incorrect name or password.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Sign In</title>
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
    --error:    #e06c75;
    --input-bg: #0e1120;
    --radius:   14px;
    --met:      #98c379;
    --unmet:    #3a3a5a;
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
      radial-gradient(ellipse 80% 60% at 80% -10%, rgba(201,169,110,0.08) 0%, transparent 60%),
      radial-gradient(ellipse 60% 50% at 10% 110%, rgba(100,80,200,0.06) 0%, transparent 55%);
  }

  .card {
    width: 100%;
    max-width: 420px;
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 48px 40px;
    box-shadow: 0 32px 80px rgba(0,0,0,0.5), 0 0 0 1px rgba(201,169,110,0.06);
    animation: rise 0.55s cubic-bezier(0.22,1,0.36,1) both;
  }

  @keyframes rise {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .brand {
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 32px;
  }
  .brand-icon {
    width: 38px; height: 38px;
    background: linear-gradient(135deg, var(--gold), var(--gold-dim));
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
  }
  .brand-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem; color: var(--gold); letter-spacing: 0.02em;
  }

  h1 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem; font-weight: 700; line-height: 1.2; margin-bottom: 6px;
    background: linear-gradient(135deg, #fff 60%, var(--gold));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
  }
  .subtitle { font-size: 0.875rem; color: var(--muted); margin-bottom: 32px; }

  /* Error messages */
  .msg {
    border-radius: var(--radius); padding: 12px 16px;
    font-size: 0.83rem; margin-bottom: 22px; line-height: 1.5;
    background: rgba(224,108,117,0.12);
    border: 1px solid rgba(224,108,117,0.3);
    color: var(--error);
  }
  .msg ul { padding-left: 16px; }

  /* Fields */
  .field { margin-bottom: 18px; }
  .field label {
    display: block; font-size: 0.78rem; font-weight: 500;
    letter-spacing: 0.06em; text-transform: uppercase;
    color: var(--muted); margin-bottom: 7px;
  }

  .input-wrap { position: relative; }
  .input-wrap input {
    width: 100%; background: var(--input-bg); border: 1px solid var(--border);
    border-radius: var(--radius); padding: 13px 16px;
    font-family: 'DM Sans', sans-serif; font-size: 0.95rem; color: var(--text);
    outline: none; transition: border-color 0.2s, box-shadow 0.2s; -webkit-appearance: none;
  }
  .input-wrap input:focus {
    border-color: var(--gold-dim); box-shadow: 0 0 0 3px rgba(201,169,110,0.12);
  }
  .input-wrap input::placeholder { color: #3a3a5a; }
  .input-wrap.has-toggle input { padding-right: 48px; }

  .toggle-btn {
    position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
    background: none; border: none; cursor: pointer; color: var(--muted);
    padding: 4px; display: flex; align-items: center; transition: color 0.2s;
  }
  .toggle-btn:hover { color: var(--gold); }
  .toggle-btn svg { width: 18px; height: 18px; pointer-events: none; }

  /* ── Password Requirements Box ── */
  .pwd-requirements {
    margin-top: 12px;
    background: rgba(255,255,255,0.03);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 14px 16px;
    display: none;
  }
  .pwd-requirements.visible { display: block; }

  .req-title {
    font-size: 0.72rem; font-weight: 600;
    letter-spacing: 0.08em; text-transform: uppercase;
    color: var(--muted); margin-bottom: 10px;
  }

  .req-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 7px 12px;
  }

  .req-item {
    display: flex; align-items: center; gap: 7px;
    font-size: 0.8rem; color: var(--unmet);
    transition: color 0.25s;
  }
  .req-item.met { color: var(--met); }

  .req-icon {
    width: 16px; height: 16px; flex-shrink: 0;
    border-radius: 50%;
    border: 1.5px solid var(--unmet);
    display: flex; align-items: center; justify-content: center;
    transition: border-color 0.25s, background 0.25s;
    font-size: 10px; line-height: 1;
  }
  .req-item.met .req-icon {
    border-color: var(--met);
    background: var(--met);
    color: #0c0f1a;
  }

  /* Forgot + Submit */
  .forgot {
    display: flex; justify-content: flex-end;
    margin-top: -6px; margin-bottom: 18px;
  }
  .forgot a {
    font-size: 0.78rem; color: var(--muted);
    text-decoration: none; transition: color 0.2s;
  }
  .forgot a:hover { color: var(--gold); }

  .btn {
    width: 100%; margin-top: 4px; padding: 14px;
    background: linear-gradient(135deg, var(--gold), var(--gold-dim));
    color: #0c0f1a; font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem; font-weight: 700; letter-spacing: 0.04em;
    border: none; border-radius: var(--radius); cursor: pointer;
    transition: opacity 0.2s, transform 0.15s;
  }
  .btn:hover  { opacity: 0.88; transform: translateY(-1px); }
  .btn:active { transform: translateY(0); }

  .footer-link {
    text-align: center; margin-top: 22px;
    font-size: 0.85rem; color: var(--muted);
  }
  .footer-link a { color: var(--gold); text-decoration: none; font-weight: 500; }
  .footer-link a:hover { text-decoration: underline; }

  @media (max-width: 480px) {
    .card { padding: 36px 22px; }
    h1 { font-size: 1.65rem; }
    .req-grid { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<div class="card">
  <div class="brand">
    <div class="brand-icon">✦</div>
    <span class="brand-name">Aurum</span>
  </div>

  <h1>Welcome back</h1>
  <p class="subtitle">Sign in to continue to your account.</p>

  <?php if (!empty($errors)): ?>
    <div class="msg">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="POST" action="login.php" novalidate>

    <!-- Name field -->
    <div class="field">
      <label for="name">Full Name</label>
      <div class="input-wrap">
        <input type="text" id="name" name="name"
               placeholder="e.g. Jane Doe"
               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
               required autocomplete="name"/>
      </div>
    </div>

    <!-- Password field with toggle + checklist -->
    <div class="field">
      <label for="password">Password</label>
      <div class="input-wrap has-toggle">
        <input type="password" id="password" name="password"
               placeholder="Your password"
               required autocomplete="current-password"
               oninput="onPasswordInput(this.value)"/>
        <button type="button" class="toggle-btn" onclick="togglePwd('password','eye1')" aria-label="Toggle password">
          <svg id="eye1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
        </button>
      </div>

      <!-- Requirements checklist -->
      <div class="pwd-requirements" id="pwdReqs">
        <div class="req-title">Password must include</div>
        <div class="req-grid">
          <div class="req-item" id="req-upper">
            <span class="req-icon">✓</span> Uppercase letter (A–Z)
          </div>
          <div class="req-item" id="req-lower">
            <span class="req-icon">✓</span> Lowercase letter (a–z)
          </div>
          <div class="req-item" id="req-number">
            <span class="req-icon">✓</span> Number (0–9)
          </div>
          <div class="req-item" id="req-symbol">
            <span class="req-icon">✓</span> Symbol (@, #, ! …)
          </div>
          <div class="req-item" id="req-length">
            <span class="req-icon">✓</span> At least 8 characters
          </div>
        </div>
      </div>
    </div>

    <div class="forgot"><a href="#">Forgot password?</a></div>

    <button class="btn" type="submit">Sign In</button>
  </form>

  <p class="footer-link">Don't have an account? <a href="register.php">Create one</a></p>
</div>

<script>
/* ── Password toggle ── */
function togglePwd(inputId, iconId) {
  const inp  = document.getElementById(inputId);
  const ico  = document.getElementById(iconId);
  const show = inp.type === "password";
  inp.type   = show ? "text" : "password";
  ico.innerHTML = show
    ? `<path d="M17.94 17.94A10.94 10.94 0 0112 19C5 19 1 12 1 12a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`
    : `<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>`;
}

/* ── Requirement rules ── */
const rules = [
  { id: 'req-upper',  re: /[A-Z]/         },
  { id: 'req-lower',  re: /[a-z]/         },
  { id: 'req-number', re: /[0-9]/         },
  { id: 'req-symbol', re: /[^A-Za-z0-9]/ },
  { id: 'req-length', re: /.{8,}/         },
];

function onPasswordInput(val) {
  /* Show the checklist once typing starts */
  document.getElementById('pwdReqs').classList.toggle('visible', val.length > 0);

  /* Tick / untick each requirement */
  rules.forEach(r => {
    document.getElementById(r.id).classList.toggle('met', r.re.test(val));
  });
}
</script>
</body>
</html>
