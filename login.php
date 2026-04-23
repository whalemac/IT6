<?php
/**
 * login.php — Fritz Chicken POS — Light Theme
 */
session_start();
if (!empty($_SESSION['employee_id'])) {
    header('Location: pos.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fritz Chicken — Sign In</title>
  <meta name="description" content="Fritz Chicken POS — cashier login."/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:       #FFFBF5;
      --surface:  #FFFFFF;
      --orange:   #E8600A;
      --orange-dk:#C04F08;
      --orange-lt:#FFE4CC;
      --header:   #2D1A00;
      --border:   #F0E6D3;
      --border-md:#DDD0BB;
      --text:     #1C1C1C;
      --muted:    #7A6552;
      --red:      #C0392B;
      --red-bg:   #FCE8E6;
    }

    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      background: var(--bg);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      position: relative;
    }

    /* subtle warm texture pattern */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image:
        radial-gradient(circle at 20% 50%, rgba(232,96,10,.07) 0%, transparent 55%),
        radial-gradient(circle at 80% 20%, rgba(232,96,10,.05) 0%, transparent 50%);
      pointer-events: none;
    }

    .split-layout {
      display: flex;
      width: 100%;
      max-width: 900px;
      min-height: 520px;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 8px 48px rgba(45,26,0,.14), 0 2px 8px rgba(45,26,0,.08);
    }

    /* Left promo panel */
    .promo-panel {
      flex: 1;
      background: var(--header);
      padding: 52px 44px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    .promo-panel::before {
      content: '';
      position: absolute;
      width: 360px; height: 360px;
      border-radius: 50%;
      background: rgba(232,96,10,.12);
      top: -100px; right: -80px;
    }
    .promo-panel::after {
      content: '';
      position: absolute;
      width: 220px; height: 220px;
      border-radius: 50%;
      background: rgba(232,96,10,.08);
      bottom: -60px; left: -40px;
    }

    .promo-logo {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 40px;
    }
    .promo-logo .logo-icon {
      width: 52px; height: 52px;
      background: var(--orange);
      border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
    }
    .promo-logo .logo-icon svg { width: 28px; height: 28px; color: #fff; }
    .logo-wordmark { display: flex; flex-direction: column; gap: 1px; }
    .logo-wordmark .brand-fritz {
      font-size: 1.5rem;
      font-weight: 400;
      color: #FFFBF5;
      letter-spacing: -.3px;
      line-height: 1;
    }
    .logo-wordmark .brand-chicken {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--orange);
      letter-spacing: -.5px;
      line-height: 1;
    }

    .promo-slogan {
      font-size: 2rem;
      font-weight: 700;
      color: #FFFBF5;
      line-height: 1.2;
      margin-bottom: 16px;
      position: relative;
      z-index: 1;
    }
    .promo-slogan span { color: var(--orange); }

    .promo-sub {
      font-size: .88rem;
      color: rgba(255,251,245,.55);
      line-height: 1.6;
      max-width: 280px;
      position: relative;
      z-index: 1;
    }

    .promo-dots {
      display: flex; gap: 8px;
      margin-top: 40px;
      position: relative; z-index: 1;
    }
    .promo-dots span {
      width: 6px; height: 6px; border-radius: 50%;
      background: rgba(255,251,245,.25);
    }
    .promo-dots span.active { background: var(--orange); width: 22px; border-radius: 3px; }

    /* Right login panel */
    .login-panel {
      flex: 0 0 380px;
      background: var(--surface);
      padding: 52px 44px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .login-panel h2 {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 6px;
      letter-spacing: -.4px;
    }
    .login-panel .login-sub {
      font-size: .82rem;
      color: var(--muted);
      margin-bottom: 32px;
    }

    .error-msg {
      background: var(--red-bg);
      border: 1px solid rgba(192,57,43,.25);
      border-left: 3px solid var(--red);
      color: var(--red);
      border-radius: 8px;
      padding: 10px 14px;
      font-size: .82rem;
      font-weight: 500;
      margin-bottom: 18px;
      display: none;
    }
    .error-msg.visible { display: block; }

    .form-group { margin-bottom: 18px; }
    .form-group label {
      display: block;
      font-size: .75rem;
      font-weight: 600;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: .6px;
      margin-bottom: 7px;
    }
    .input-wrap { position: relative; }
    .input-wrap svg {
      position: absolute; left: 13px; top: 50%;
      transform: translateY(-50%);
      width: 16px; height: 16px;
      color: var(--muted); pointer-events: none;
    }
    .input-wrap input {
      width: 100%;
      background: var(--bg);
      border: 1.5px solid var(--border-md);
      border-radius: 9px;
      color: var(--text);
      font: inherit; font-size: .9rem;
      padding: 11px 12px 11px 40px;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }
    .input-wrap input:focus {
      border-color: var(--orange);
      box-shadow: 0 0 0 3px rgba(232,96,10,.12);
      background: #fff;
    }
    .input-wrap input::placeholder { color: #C4B09A; }
    .toggle-pwd {
      position: absolute; right: 11px; top: 50%;
      transform: translateY(-50%);
      background: none; border: none; cursor: pointer;
      color: var(--muted); padding: 3px;
      transition: color .2s;
    }
    .toggle-pwd:hover { color: var(--orange); }
    .toggle-pwd svg { width: 16px; height: 16px; display: block; }

    .btn-login {
      display: block; width: 100%;
      padding: 13px;
      background: var(--orange);
      color: #fff;
      font: inherit; font-size: .95rem; font-weight: 700;
      border: none; border-radius: 9px;
      cursor: pointer;
      transition: background .18s, transform .12s, box-shadow .18s;
      box-shadow: 0 4px 16px rgba(232,96,10,.3);
      margin-top: 6px;
      position: relative;
    }
    .btn-login:hover:not(:disabled) {
      background: var(--orange-dk);
      box-shadow: 0 6px 22px rgba(232,96,10,.38);
      transform: translateY(-1px);
    }
    .btn-login:active { transform: none; }
    .btn-login:disabled { opacity: .65; cursor: not-allowed; }

    .spinner {
      display: none; width: 16px; height: 16px;
      border: 2px solid rgba(255,255,255,.35);
      border-top-color: #fff;
      border-radius: 50%;
      animation: spin .6s linear infinite;
      position: absolute; right: 18px; top: 50%;
      transform: translateY(-50%);
    }
    @keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }

    .login-footer {
      text-align: center;
      font-size: .72rem;
      color: #C4B09A;
      margin-top: 28px;
    }

    @media (max-width: 680px) {
      .split-layout { flex-direction: column; }
      .promo-panel { padding: 36px 28px; }
      .login-panel { flex: none; padding: 36px 28px; }
    }
  </style>
</head>
<body>

<div class="split-layout">
  <!-- Promo Panel -->
  <div class="promo-panel">
    <div class="promo-logo">
      <div class="logo-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="17" cy="7" r="4"/>
          <path d="M13.5 10.5L6 18"/>
          <circle cx="5.5" cy="18.5" r="2.5"/>
        </svg>
      </div>
      <div class="logo-wordmark">
        <span class="brand-fritz">Fritz</span>
        <span class="brand-chicken">Chicken</span>
      </div>
    </div>

    <div class="promo-slogan">
      Fresh &amp; Crispy<br>Every <span>Order.</span>
    </div>
    <p class="promo-sub">
      Toril, Davao City's favorite fried chicken. Fast, affordable, and always piping hot.
    </p>
    <div class="promo-dots">
      <span class="active"></span>
      <span></span>
      <span></span>
    </div>
  </div>

  <!-- Login Panel -->
  <div class="login-panel">
    <h2>Welcome back</h2>
    <p class="login-sub">Sign in to your cashier account</p>

    <div class="error-msg" id="errorMsg"></div>

    <form id="loginForm" novalidate autocomplete="off">
      <div class="form-group">
        <label for="username">Username</label>
        <div class="input-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
          </svg>
          <input type="text" id="username" name="username" placeholder="Enter username" autocomplete="username"/>
        </div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
          </svg>
          <input type="password" id="password" name="password" placeholder="Enter password" autocomplete="current-password"/>
          <button type="button" class="toggle-pwd" id="togglePwd" aria-label="Toggle password visibility">
            <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-login" id="loginBtn">
        Sign In
        <span class="spinner" id="spinner"></span>
      </button>
    </form>

    <div class="login-footer">
      Fritz Chicken POS v2.0 &bull; Toril, Davao City
    </div>
  </div>
</div>

<script>
  const form     = document.getElementById('loginForm');
  const btn      = document.getElementById('loginBtn');
  const spinner  = document.getElementById('spinner');
  const errorEl  = document.getElementById('errorMsg');
  const toggle   = document.getElementById('togglePwd');
  const pwdInput = document.getElementById('password');

  toggle.addEventListener('click', () => {
    const show = pwdInput.type === 'password';
    pwdInput.type = show ? 'text' : 'password';
    toggle.querySelector('svg').innerHTML = show
      ? '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>'
      : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const username = document.getElementById('username').value.trim();
    const password = pwdInput.value;
    if (!username || !password) { showError('Please enter your username and password.'); return; }
    setLoading(true); clearError();
    try {
      const res  = await fetch('api/auth.php', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({username, password}) });
      const data = await res.json();
      if (data.success) {
        btn.textContent = '✓ Logging in…';
        setTimeout(() => window.location.href = 'pos.php', 500);
      } else {
        showError(data.error || 'Login failed. Please try again.'); setLoading(false);
      }
    } catch {
      showError('Connection error. Is the server running?'); setLoading(false);
    }
  });

  function setLoading(s) {
    btn.disabled = s;
    spinner.style.display = s ? 'block' : 'none';
    if (!s) btn.textContent = 'Sign In';
    else btn.childNodes[0].textContent = 'Signing in… ';
  }
  function showError(m) { errorEl.textContent = m; errorEl.classList.add('visible'); }
  function clearError() { errorEl.textContent = ''; errorEl.classList.remove('visible'); }
</script>
</body>
</html>
