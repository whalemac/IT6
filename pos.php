<?php
/**
 * pos.php — Fritz Chicken POS v2 — Light / Outdoor Theme
 */
session_start();
if (empty($_SESSION['employee_id'])) { header('Location: login.php'); exit; }
$cashier_name = htmlspecialchars($_SESSION['full_name']);
$cashier_id   = (int) $_SESSION['employee_id'];
$role         = $_SESSION['role'];
$access_denied = isset($_GET['error']) && $_GET['error'] === 'access_denied';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fritz Chicken — POS Terminal</title>
  <meta name="description" content="Fritz Chicken cashier terminal — fast, readable outdoor POS."/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:         #FFFBF5;
      --bg-alt:     #FFF8EE;
      --surface:    #FFFFFF;
      --cart-bg:    #FFF3E6;
      --header:     #2D1A00;
      --orange:     #E8600A;
      --orange-dk:  #C04F08;
      --orange-lt:  #FFE4CC;
      --border:     #F0E6D3;
      --border-md:  #DDD0BB;
      --text:       #1C1C1C;
      --text-muted: #7A6552;
      --text-light: #A89080;
      --green:      #2A7840;
      --green-bg:   #EBF5EF;
      --red:        #C0392B;
      --red-bg:     #FCEAE8;
      --shadow-sm:  0 2px 8px rgba(0,0,0,.08);
      --shadow-md:  0 4px 18px rgba(0,0,0,.11);
    }

    html, body { height: 100%; overflow: hidden; }
    body {
      font-family: 'Poppins', sans-serif;
      background: var(--bg);
      color: var(--text);
      display: flex;
      flex-direction: column;
    }

    /* ── HEADER ─────────────────────────────────────── */
    .topnav {
      background: var(--header);
      height: 58px;
      display: flex;
      align-items: center;
      padding: 0 22px;
      gap: 14px;
      flex-shrink: 0;
      border-bottom: 3px solid var(--orange);
    }
    .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
    .brand .logo-box {
      width: 36px; height: 36px;
      background: var(--orange);
      border-radius: 9px;
      display: flex; align-items: center; justify-content: center;
    }
    .brand .logo-box svg { width: 20px; height: 20px; color: #fff; }
    .brand-words { display: flex; align-items: baseline; gap: 5px; }
    .brand-fritz  { font-size: 1.1rem; font-weight: 400; color: #FFFBF5; }
    .brand-chicken{ font-size: 1.1rem; font-weight: 800; color: var(--orange); }

    .nav-links { display: flex; gap: 2px; margin-left: 10px; }
    .nav-links a {
      padding: 6px 15px;
      border-radius: 7px;
      text-decoration: none;
      font-size: .82rem;
      font-weight: 500;
      color: rgba(255,251,245,.6);
      transition: all .18s;
    }
    .nav-links a:hover { background: rgba(255,251,245,.1); color: #FFFBF5; }
    .nav-links a.active { background: rgba(232,96,10,.25); color: var(--orange-lt); }

    .nav-right { margin-left: auto; display: flex; align-items: center; gap: 12px; }
    #liveClock { font-size: .78rem; color: rgba(255,251,245,.5); font-weight: 500; white-space: nowrap; }
    .cashier-pill {
      display: flex; align-items: center; gap: 8px;
      background: rgba(255,251,245,.08);
      border: 1px solid rgba(255,251,245,.12);
      border-radius: 20px;
      padding: 4px 12px 4px 5px;
    }
    .cashier-pill .av {
      width: 28px; height: 28px; border-radius: 50%;
      background: var(--orange);
      display: flex; align-items: center; justify-content: center;
      font-size: .68rem; font-weight: 700; color: #fff; flex-shrink: 0;
    }
    .cashier-pill .cname { font-size: .8rem; color: #FFFBF5; font-weight: 500; }
    .btn-logout {
      display: flex; align-items: center; gap: 5px;
      padding: 5px 12px;
      background: rgba(192,57,43,.18); border: 1px solid rgba(192,57,43,.35);
      border-radius: 7px; color: #FFBDBD;
      font: inherit; font-size: .78rem; font-weight: 600;
      cursor: pointer; text-decoration: none; transition: background .18s;
    }
    .btn-logout:hover { background: rgba(192,57,43,.3); }

    /* ── ACCESS DENIED BANNER ───────────────────────── */
    .access-denied-bar {
      background: var(--red-bg);
      border-bottom: 2px solid rgba(192,57,43,.3);
      padding: 8px 22px;
      display: flex; align-items: center; gap: 10px;
      flex-shrink: 0;
      font-size: .82rem; color: var(--red); font-weight: 600;
    }

    /* ── MAIN LAYOUT ────────────────────────────────── */
    .pos-layout {
      flex: 1;
      display: flex;
      overflow: hidden;
    }

    /* ── PRODUCTS PANEL ─────────────────────────────── */
    .products-panel {
      flex: 1 1 62%;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      background: var(--bg);
      border-right: 1.5px solid var(--border);
    }

    .panel-hdr {
      padding: 14px 18px 10px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
      background: var(--surface);
    }
    .panel-hdr h2 { font-size: .9rem; font-weight: 700; color: var(--text); }
    .panel-hdr .count-badge {
      background: var(--orange-lt);
      color: var(--orange-dk);
      border-radius: 20px;
      padding: 2px 10px;
      font-size: .7rem;
      font-weight: 700;
    }

    /* Category tabs */
    .cat-tabs {
      display: flex;
      gap: 7px;
      padding: 10px 18px;
      border-bottom: 1px solid var(--border);
      background: var(--surface);
      flex-shrink: 0;
      overflow-x: auto;
      scrollbar-width: none;
    }
    .cat-tabs::-webkit-scrollbar { display: none; }
    .cat-tab {
      padding: 5px 15px;
      border-radius: 20px;
      border: 1.5px solid var(--orange);
      background: transparent;
      color: var(--orange);
      font: inherit; font-size: .77rem; font-weight: 600;
      cursor: pointer; white-space: nowrap; flex-shrink: 0;
      transition: all .18s;
    }
    .cat-tab:hover { background: var(--orange-lt); }
    .cat-tab.active { background: var(--orange); color: #fff; border-color: var(--orange); }

    .products-scroll {
      flex: 1;
      overflow-y: auto;
      padding: 16px 18px;
      scrollbar-width: thin;
      scrollbar-color: var(--border-md) transparent;
    }

    /* Category section header */
    .cat-label {
      font-size: .68rem;
      font-weight: 400;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      color: var(--text-muted);
      margin: 4px 0 10px;
      padding-left: 10px;
      border-left: 3px solid var(--orange);
      line-height: 1.3;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(136px, 1fr));
      gap: 10px;
      margin-bottom: 22px;
    }

    /* Product card — intentionally slightly varied padding per card via JS */
    .product-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 16px 14px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 7px;
      cursor: pointer;
      transition: border-color .18s, box-shadow .18s, transform .13s;
      box-shadow: var(--shadow-sm);
      position: relative;
      outline: none;
    }
    .product-card:hover {
      border-color: var(--orange);
      box-shadow: 0 4px 18px rgba(232,96,10,.18);
      transform: translateY(-2px);
    }
    .product-card:active { transform: scale(.97); box-shadow: var(--shadow-sm); }
    .product-card.adding {
      animation: cardPop .3s cubic-bezier(.22,1,.36,1);
    }
    @keyframes cardPop {
      0%   { transform: scale(1); }
      40%  { transform: scale(.95); }
      70%  { transform: scale(1.03); }
      100% { transform: scale(1); }
    }

    .card-icon {
      width: 44px; height: 44px;
      background: var(--orange-lt);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
    }
    .card-icon svg { width: 24px; height: 24px; color: var(--orange); }

    .card-name {
      font-size: .77rem;
      font-weight: 600;
      text-align: center;
      color: var(--text);
      line-height: 1.3;
    }
    .card-price {
      font-size: .95rem;
      font-weight: 700;
      color: var(--orange);
    }

    /* loading */
    .loading-state {
      display: flex; flex-direction:column;
      align-items: center; justify-content: center;
      height: 200px; gap: 14px; color: var(--text-muted); font-size:.85rem;
    }
    .dot-loader { display:flex; gap:5px; }
    .dot-loader span {
      width:8px; height:8px; background:var(--orange); border-radius:50%;
      animation: bounce .65s infinite alternate;
    }
    .dot-loader span:nth-child(2){ animation-delay:.12s; }
    .dot-loader span:nth-child(3){ animation-delay:.24s; }
    @keyframes bounce { from{transform:scaleY(.5)} to{transform:scaleY(1.3)} }

    /* ── CART PANEL ─────────────────────────────────── */
    .cart-panel {
      flex: 0 0 350px;
      display: flex;
      flex-direction: column;
      background: var(--cart-bg);
    }

    .cart-hdr {
      padding: 14px 18px 11px;
      border-bottom: 1px solid var(--border-md);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-shrink: 0;
      background: #FFF0DC;
    }
    .cart-hdr h2 { font-size: .9rem; font-weight: 700; color: var(--text); }
    .cart-hdr-right { display: flex; align-items:center; gap: 10px; }
    .cart-items-badge {
      background: var(--orange);
      color: #fff;
      min-width: 22px; height: 22px;
      border-radius: 11px;
      display: flex; align-items:center; justify-content:center;
      font-size: .7rem; font-weight: 700;
      padding: 0 6px;
    }
    .btn-clear {
      background: none; border: none;
      color: var(--text-light); font:inherit; font-size:.73rem;
      cursor: pointer; transition: color .15s;
    }
    .btn-clear:hover { color: var(--red); }

    .cart-items {
      flex: 1;
      overflow-y: auto;
      padding: 10px 14px;
      scrollbar-width: thin;
      scrollbar-color: var(--border-md) transparent;
    }

    .cart-empty {
      display: flex; flex-direction:column;
      align-items: center; justify-content: center;
      height: 100%;
      color: var(--text-light);
      gap: 10px;
      text-align: center;
    }
    .cart-empty .empty-icon {
      width: 56px; height: 56px;
      background: var(--border);
      border-radius: 50%;
      display: flex; align-items:center; justify-content:center;
      opacity: .7;
    }
    .cart-empty .empty-icon svg { width: 26px; height:26px; color: var(--text-light); }
    .cart-empty p { font-size: .8rem; line-height: 1.5; }

    /* Cart item with tally badge */
    .cart-item {
      display: flex;
      align-items: center;
      gap: 10px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 9px 11px;
      margin-bottom: 7px;
      box-shadow: var(--shadow-sm);
      animation: slideIn .22s ease;
    }
    @keyframes slideIn {
      from { opacity:0; transform:translateX(12px); }
      to   { opacity:1; transform:translateX(0); }
    }

    /* Tally quantity control */
    .qty-tally {
      display: flex;
      align-items: center;
      gap: 5px;
      flex-shrink: 0;
    }
    .qty-btn {
      width: 22px; height: 22px;
      border-radius: 6px;
      border: 1.5px solid var(--border-md);
      background: var(--bg);
      color: var(--text-muted);
      font: inherit; font-size: .85rem; font-weight: 700;
      cursor: pointer;
      display: flex; align-items:center; justify-content:center;
      transition: all .15s;
      line-height: 1;
    }
    .qty-btn:hover { border-color: var(--orange); color: var(--orange); background: var(--orange-lt); }
    .qty-badge {
      width: 30px; height: 30px;
      border-radius: 50%;
      background: var(--orange);
      color: #fff;
      display: flex; align-items:center; justify-content:center;
      font-size: .82rem; font-weight: 700;
      flex-shrink: 0;
      box-shadow: 0 2px 6px rgba(232,96,10,.35);
    }

    .item-info { flex: 1; min-width: 0; }
    .item-name {
      font-size: .78rem; font-weight: 600;
      color: var(--text);
      white-space: nowrap; overflow:hidden; text-overflow:ellipsis;
    }
    .item-sub { font-size: .68rem; color: var(--text-light); margin-top: 1px; }

    .item-total {
      font-size: .86rem; font-weight: 700;
      color: var(--orange); white-space: nowrap;
      text-align: right; min-width: 58px;
    }

    /* ── CART FOOTER ─────────────────────────────────── */
    .cart-footer {
      padding: 14px 16px;
      border-top: 1.5px solid var(--border-md);
      flex-shrink: 0;
      background: var(--cart-bg);
    }

    .total-row {
      display: flex; justify-content:space-between; align-items:center;
      font-size: .83rem; padding: 5px 0;
    }
    .total-row .tl { color: var(--text-muted); font-weight: 500; }
    .total-row .tv { font-weight: 700; color: var(--text); }

    .grand-row {
      display: flex; justify-content:space-between; align-items:center;
      border-top: 1.5px solid var(--border-md);
      padding-top: 10px; margin-top: 5px;
    }
    .grand-row .gl { font-size: .9rem; font-weight: 700; color: var(--text); }
    .grand-row .gv { font-size: 1.45rem; font-weight: 800; color: var(--orange); }

    .cash-section { margin-top: 12px; }
    .cash-section label {
      display: block;
      font-size: .7rem; font-weight: 600;
      color: var(--text-muted);
      text-transform: uppercase; letter-spacing: .5px;
      margin-bottom: 5px;
    }
    .cash-section input {
      width: 100%;
      background: var(--surface);
      border: 1.5px solid var(--border-md);
      border-radius: 9px;
      color: var(--text);
      font: inherit; font-size: 1.1rem; font-weight: 700;
      padding: 9px 13px;
      outline: none;
      transition: border-color .18s;
    }
    .cash-section input:focus { border-color: var(--orange); }

    .change-row {
      margin-top: 9px;
      background: var(--green-bg);
      border: 1px solid rgba(42,120,64,.25);
      border-radius: 9px;
      padding: 9px 13px;
      display: flex; justify-content:space-between; align-items:center;
    }
    .change-row .ch-lbl { font-size: .78rem; color: var(--text-muted); font-weight: 600; }
    .change-row .ch-val { font-size: 1.1rem; font-weight: 800; color: var(--green); }
    .change-row.short   { background: var(--red-bg); border-color: rgba(192,57,43,.25); }
    .change-row.short .ch-val { color: var(--red); }

    .btn-place {
      display: block; width: 100%;
      min-height: 56px;
      margin-top: 12px;
      background: var(--orange);
      color: #fff;
      font: inherit; font-size: 1rem; font-weight: 800;
      border: none; border-radius: 11px;
      cursor: pointer;
      letter-spacing: .2px;
      box-shadow: 0 4px 18px rgba(232,96,10,.32);
      transition: background .18s, transform .12s, box-shadow .18s;
    }
    .btn-place:hover:not(:disabled) {
      background: var(--orange-dk);
      box-shadow: 0 6px 24px rgba(232,96,10,.42);
      transform: translateY(-1px);
    }
    .btn-place:active { transform: none; }
    .btn-place:disabled { opacity: .4; cursor: not-allowed; transform: none; box-shadow: none; }

    /* ── THERMAL RECEIPT MODAL ───────────────────────── */
    .overlay {
      position: fixed; inset: 0;
      background: rgba(28,20,12,.55);
      backdrop-filter: blur(3px);
      display: flex; align-items: center; justify-content: center;
      z-index: 900; padding: 20px;
      opacity: 0; pointer-events: none; transition: opacity .22s;
    }
    .overlay.open { opacity:1; pointer-events:all; }

    /* Thermal receipt paper style */
    .receipt {
      background: #fff;
      font-family: 'Courier New', Courier, monospace;
      width: 100%; max-width: 360px;
      max-height: 90vh;
      overflow-y: auto;
      border-radius: 4px;           /* almost no rounding — real receipt */
      box-shadow: 0 8px 40px rgba(0,0,0,.25), 0 2px 6px rgba(0,0,0,.12);
      transform: scale(.92);
      transition: transform .24s cubic-bezier(.22,1,.36,1);
      /* jagged top edge illusion */
      padding: 0;
    }
    .overlay.open .receipt { transform: scale(1); }

    .rcpt-top {
      background: var(--header);
      padding: 18px 20px 14px;
      text-align: center;
    }
    .rcpt-top .store-name {
      font-family: 'Poppins', sans-serif;
      font-size: 1.1rem; font-weight: 800;
      color: var(--orange-lt);
      letter-spacing: .5px;
    }
    .rcpt-top .store-name span { color: var(--orange); }
    .rcpt-top .store-addr {
      font-family: 'Courier New', monospace;
      font-size: .68rem; color: rgba(255,251,245,.5);
      margin-top: 3px;
    }

    .rcpt-body { padding: 14px 18px; }

    .rcpt-dashed { border-top: 2px dashed #D0C8C0; margin: 10px 0; }

    .rcpt-meta { font-size: .72rem; color: #555; margin-bottom: 2px; }
    .rcpt-meta strong { color: #111; }

    .rcpt-items { margin: 2px 0; }
    .rcpt-line {
      display: flex;
      justify-content: space-between;
      font-size: .75rem;
      color: #111;
      padding: 3px 0;
    }
    .rcpt-line .rl-name { flex: 1; }
    .rcpt-line .rl-qty  { color: #777; margin: 0 8px; }
    .rcpt-line .rl-amt  { font-weight: 700; white-space: nowrap; }

    .rcpt-totals { font-size: .82rem; }
    .rcpt-total-row {
      display: flex;
      justify-content: space-between;
      padding: 3px 0;
    }
    .rcpt-total-row .rt-l { color: #555; }
    .rcpt-total-row .rt-v { font-weight: 700; }
    .rcpt-total-row.big   { font-size: 1rem; font-family: 'Poppins',sans-serif; }
    .rcpt-total-row.big .rt-l { color: #111; font-weight: 700; }
    .rcpt-total-row.big .rt-v { color: var(--orange); font-weight: 800; }
    .rcpt-total-row.chng .rt-v { color: var(--green); font-weight: 800; }

    .rcpt-thanks {
      text-align: center;
      font-size: .7rem;
      color: #888;
      line-height: 1.7;
      margin-top: 4px;
    }
    .rcpt-thanks strong { color: var(--orange); font-family: 'Poppins', sans-serif; }

    .rcpt-actions {
      display: flex; gap: 8px;
      padding: 14px 18px 18px;
      border-top: 1px solid #EEE;
    }
    .rcpt-btn {
      flex: 1;
      padding: 10px;
      border-radius: 7px;
      font: inherit; font-size: .85rem; font-weight: 700;
      cursor: pointer; transition: all .18s;
    }
    .rcpt-btn.print {
      background: var(--header); color: #FFFBF5; border: none;
    }
    .rcpt-btn.print:hover { background: #1a0e00; }
    .rcpt-btn.new {
      background: var(--orange); color: #fff; border: none;
    }
    .rcpt-btn.new:hover { background: var(--orange-dk); }

    /* ── PRINT ──────────────────────────────────────── */
    @media print {
      body > *:not(.overlay) { display:none !important; }
      .overlay { position:static; background:none; backdrop-filter:none; padding:0; opacity:1; pointer-events:all; }
      .receipt { box-shadow:none; border-radius:0; max-height:none; transform:none; }
      .rcpt-actions { display:none; }
    }

    /* ── TOAST ──────────────────────────────────────── */
    .toast {
      position: fixed; bottom: 22px; left: 50%;
      transform: translateX(-50%) translateY(60px);
      padding: 10px 22px; border-radius: 9px;
      font: 600 .82rem 'Poppins',sans-serif;
      box-shadow: var(--shadow-md);
      z-index: 1000; opacity: 0;
      transition: transform .28s cubic-bezier(.22,1,.36,1), opacity .28s;
      white-space: nowrap;
    }
    .toast.show { transform: translateX(-50%) translateY(0); opacity: 1; }
    .toast.success { background: var(--green-bg); border:1px solid rgba(42,120,64,.3); color: var(--green); }
    .toast.error   { background: var(--red-bg);   border:1px solid rgba(192,57,43,.3); color: var(--red); }
    .toast.info    { background: var(--surface);   border:1px solid var(--border-md);  color: var(--text); }

    /* scrollbar */
    ::-webkit-scrollbar { width: 4px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--border-md); border-radius: 3px; }
  </style>
</head>
<body>

<!-- HEADER -->
<nav class="topnav">
  <a href="pos.php" class="brand">
    <div class="logo-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="17" cy="7" r="4"/>
        <path d="M13.5 10.5L6 18"/>
        <circle cx="5.5" cy="18.5" r="2.5"/>
      </svg>
    </div>
    <div class="brand-words">
      <span class="brand-fritz">Fritz</span>
      <span class="brand-chicken">Chicken</span>
    </div>
  </a>

  <div class="nav-links">
    <a href="pos.php" class="active">POS Terminal</a>
    <a href="sales_history.php">Sales History</a>
    <?php if ($role === 'admin'): ?>
    <a href="manage_products.php">Manage Products</a>
    <?php endif; ?>
  </div>

  <div class="nav-right">
    <span id="liveClock"></span>
    <div class="cashier-pill">
      <div class="av" id="avatarEl"></div>
      <span class="cname"><?= $cashier_name ?></span>
    </div>
    <a href="logout.php" class="btn-logout">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
      Logout
    </a>
  </div>
</nav>

<?php if ($access_denied): ?>
<div class="access-denied-bar">
  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>
  </svg>
  Access Denied — Product Management is for administrators only.
</div>
<?php endif; ?>

<!-- POS LAYOUT -->
<div class="pos-layout">

  <!-- Products -->
  <div class="products-panel">
    <div class="panel-hdr">
      <h2>Products</h2>
      <span class="count-badge" id="prodCount">Loading…</span>
    </div>
    <div class="cat-tabs" id="catTabs">
      <button class="cat-tab active" data-cat="all">All Items</button>
    </div>
    <div class="products-scroll" id="productsScroll">
      <div class="loading-state">
        <div class="dot-loader"><span></span><span></span><span></span></div>
        <p>Loading products…</p>
      </div>
    </div>
  </div>

  <!-- Cart -->
  <div class="cart-panel">
    <div class="cart-hdr">
      <h2>Order Cart</h2>
      <div class="cart-hdr-right">
        <span class="cart-items-badge" id="cartCount">0</span>
        <button class="btn-clear" id="btnClear">Clear</button>
      </div>
    </div>

    <div class="cart-items" id="cartItems">
      <div class="cart-empty">
        <div class="empty-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 001.98 1.61h9.72a2 2 0 001.98-1.61L23 6H6"/>
          </svg>
        </div>
        <p>No items added.<br>Tap a product to start.</p>
      </div>
    </div>

    <div class="cart-footer">
      <div class="total-row">
        <span class="tl">Items</span>
        <span class="tv" id="itemCount">0</span>
      </div>
      <div class="grand-row">
        <span class="gl">TOTAL</span>
        <span class="gv" id="grandTotal">₱0.00</span>
      </div>

      <div class="cash-section">
        <label for="cashInput">Cash Tendered (₱)</label>
        <input type="number" id="cashInput" placeholder="0.00" min="0" step="0.01"/>
      </div>

      <div class="change-row" id="changeRow" style="display:none">
        <span class="ch-lbl">Change</span>
        <span class="ch-val" id="changeVal">₱0.00</span>
      </div>

      <button class="btn-place" id="btnPlace" disabled>
        🧾&nbsp;&nbsp;Place Order
      </button>
    </div>
  </div>
</div>

<!-- RECEIPT MODAL -->
<div class="overlay" id="receiptOverlay" role="dialog" aria-modal="true" aria-labelledby="rcptStoreName">
  <div class="receipt" id="receiptCard">
    <div class="rcpt-top">
      <div class="store-name" id="rcptStoreName">Fritz <span>Chicken</span></div>
      <div class="store-addr">Toril, Davao City, Philippines</div>
    </div>
    <div class="rcpt-body">
      <div id="rcptMeta"></div>
      <div class="rcpt-dashed"></div>
      <div class="rcpt-items" id="rcptItems"></div>
      <div class="rcpt-dashed"></div>
      <div class="rcpt-totals" id="rcptTotals"></div>
      <div class="rcpt-dashed"></div>
      <div class="rcpt-thanks">
        Thank you for dining at<br>
        <strong>Fritz Chicken!</strong><br>
        Come back soon. 😊
      </div>
    </div>
    <div class="rcpt-actions">
      <button class="rcpt-btn print" id="btnPrint">🖨 Print</button>
      <button class="rcpt-btn new"   id="btnNew">✚ New Order</button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"></div>

<script>
const EMPLOYEE_ID   = <?= $cashier_id ?>;
const CASHIER_NAME  = <?= json_encode($cashier_name) ?>;
let products  = [];
let cart      = [];  // [{product_id, name, price, qty}]
let activeCat = 'all';

/* Category icon SVGs */
const CAT_ICONS = {
  'Chicken Meals': `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="17" cy="7" r="4"/><path d="M13.5 10.5L6 18"/><circle cx="5.5" cy="18.5" r="2.5"/></svg>`,
  'Combo Meals'  : `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="3" rx="1.5"/><path d="M8 11V8a4 4 0 018 0v3"/><path d="M5 14l1.5 6h11l1.5-6"/></svg>`,
  'Beverages'    : `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h12l-2.5 17H8.5L6 3z"/><path d="M9 8c2 1 5 1 7 0"/><path d="M10 3V1M14 3V1"/></svg>`,
  'Sides'        : `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12c0 4.4 3.1 8 7 8s7-3.6 7-8H5z"/><path d="M4 12h16"/><path d="M9 12V8M12 12V6M15 12V8"/></svg>`,
};
const DEFAULT_ICON = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>`;

/* slight padding variation per-card — human-made feel */
const CARD_PADS = ['14px 14px','16px 14px','14px 12px','16px 12px','15px 14px'];

document.addEventListener('DOMContentLoaded', () => {
  initClock();
  initAvatar();
  loadProducts();
  document.getElementById('btnClear').addEventListener('click', clearCart);
  document.getElementById('cashInput').addEventListener('input', updateChange);
  document.getElementById('btnPlace').addEventListener('click', placeOrder);
  document.getElementById('btnPrint').addEventListener('click', () => window.print());
  document.getElementById('btnNew').addEventListener('click', closeReceipt);
  document.getElementById('receiptOverlay').addEventListener('click', (e) => {
    if (e.target === e.currentTarget) closeReceipt();
  });
});

/* Clock */
function initClock() {
  const el = document.getElementById('liveClock');
  const tick = () => {
    const n = new Date();
    el.textContent = n.toLocaleDateString('en-PH',{month:'short',day:'2-digit',year:'numeric'})
      + '  ' + n.toLocaleTimeString('en-PH',{hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:true});
  };
  tick(); setInterval(tick, 1000);
}
function initAvatar() {
  const p=CASHIER_NAME.split(' ');
  document.getElementById('avatarEl').textContent=((p[0]?.[0]||'')+(p[1]?.[0]||'')).toUpperCase();
}

/* Load products */
async function loadProducts() {
  try {
    const r = await fetch('api/products.php');
    const d = await r.json();
    if (!d.success) throw new Error(d.error);
    products = d.products;
    document.getElementById('prodCount').textContent = products.length + ' items';
    buildTabs(); renderProducts('all');
  } catch(e) {
    document.getElementById('productsScroll').innerHTML =
      `<div class="loading-state" style="color:var(--red)">⚠ Could not load products.<br>${esc(e.message)}</div>`;
  }
}

function buildTabs() {
  const cats = ['all', ...new Set(products.map(p=>p.category))];
  const wrap = document.getElementById('catTabs');
  wrap.innerHTML = '';
  cats.forEach(c => {
    const b = document.createElement('button');
    b.className = 'cat-tab' + (c==='all'?' active':'');
    b.dataset.cat = c;
    b.textContent = c === 'all' ? 'All Items' : c;
    b.addEventListener('click', () => {
      activeCat = c;
      document.querySelectorAll('.cat-tab').forEach(t=>t.classList.remove('active'));
      b.classList.add('active');
      renderProducts(c);
    });
    wrap.appendChild(b);
  });
}

function renderProducts(cat) {
  const scroll = document.getElementById('productsScroll');
  const list = cat==='all' ? products : products.filter(p=>p.category===cat);
  const groups = {};
  list.forEach(p => { if(!groups[p.category]) groups[p.category]=[]; groups[p.category].push(p); });

  let html = '';
  let cardIdx = 0;
  Object.entries(groups).forEach(([cat, items]) => {
    html += `<div class="cat-label">${esc(cat)}</div><div class="product-grid">`;
    items.forEach(p => {
      const icon = CAT_ICONS[p.category] || DEFAULT_ICON;
      const pad  = CARD_PADS[cardIdx++ % CARD_PADS.length];
      html += `
        <button class="product-card" 
          data-id="${p.product_id}" data-name="${esc(p.product_name)}" data-price="${p.selling_price}"
          style="padding:${pad}" aria-label="Add ${esc(p.product_name)} ₱${fmt(p.selling_price)}">
          <div class="card-icon">${icon}</div>
          <span class="card-name">${esc(p.product_name)}</span>
          <span class="card-price">₱${fmt(p.selling_price)}</span>
        </button>`;
    });
    html += '</div>';
  });

  scroll.innerHTML = html;
  scroll.querySelectorAll('.product-card').forEach(btn => {
    btn.addEventListener('click', () => {
      addToCart(+btn.dataset.id, btn.dataset.name, +btn.dataset.price);
      btn.classList.remove('adding'); void btn.offsetWidth; btn.classList.add('adding');
      setTimeout(() => btn.classList.remove('adding'), 310);
    });
  });
}

/* Cart operations */
function addToCart(id, name, price) {
  const ex = cart.find(c=>c.id===id);
  if (ex) ex.qty++; else cart.push({id, name, price, qty:1});
  renderCart();
  showToast('Added: ' + name, 'success');
}
function changeQty(id, delta) {
  const item = cart.find(c=>c.id===id);
  if (!item) return;
  item.qty += delta;
  if (item.qty <= 0) cart = cart.filter(c=>c.id!==id);
  renderCart();
}
function clearCart() {
  cart = [];
  document.getElementById('cashInput').value = '';
  renderCart();
}

function renderCart() {
  const el   = document.getElementById('cartItems');
  const totalQty  = cart.reduce((s,c)=>s+c.qty, 0);
  const totalAmt  = cart.reduce((s,c)=>s+c.price*c.qty, 0);

  document.getElementById('cartCount').textContent = cart.length;
  document.getElementById('itemCount').textContent  = totalQty;
  document.getElementById('grandTotal').textContent = '₱' + fmt(totalAmt);

  if (cart.length === 0) {
    el.innerHTML = `<div class="cart-empty">
      <div class="empty-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 001.98 1.61h9.72a2 2 0 001.98-1.61L23 6H6"/></svg></div>
      <p>No items added.<br>Tap a product to start.</p></div>`;
    document.getElementById('changeRow').style.display = 'none';
    document.getElementById('btnPlace').disabled = true;
    document.getElementById('cashInput').value = '';
    return;
  }

  el.innerHTML = cart.map(item => `
    <div class="cart-item">
      <div class="qty-tally">
        <button class="qty-btn" onclick="changeQty(${item.id},-1)" aria-label="Decrease">−</button>
        <div class="qty-badge">${item.qty}</div>
        <button class="qty-btn" onclick="changeQty(${item.id},+1)" aria-label="Increase">+</button>
      </div>
      <div class="item-info">
        <div class="item-name">${esc(item.name)}</div>
        <div class="item-sub">₱${fmt(item.price)} each</div>
      </div>
      <div class="item-total">₱${fmt(item.price * item.qty)}</div>
    </div>`).join('');

  updateChange();
}

function updateChange() {
  const total    = cart.reduce((s,c)=>s+c.price*c.qty, 0);
  const tendered = parseFloat(document.getElementById('cashInput').value) || 0;
  const change   = tendered - total;
  const row = document.getElementById('changeRow');
  const val = document.getElementById('changeVal');
  const btn = document.getElementById('btnPlace');

  if (tendered > 0) {
    row.style.display = 'flex';
    if (change >= 0) {
      row.className = 'change-row';
      val.textContent = '₱' + fmt(change);
      btn.disabled = cart.length === 0;
    } else {
      row.className = 'change-row short';
      val.textContent = '−₱' + fmt(Math.abs(change));
      btn.disabled = true;
    }
  } else {
    row.style.display = 'none';
    btn.disabled = true;
  }
}

/* Place order */
async function placeOrder() {
  if (!cart.length) return;
  const tendered = parseFloat(document.getElementById('cashInput').value)||0;
  const total    = cart.reduce((s,c)=>s+c.price*c.qty,0);
  if (tendered < total) { showToast('Insufficient cash tendered!','error'); return; }

  const btn = document.getElementById('btnPlace');
  btn.disabled = true; btn.textContent = '⏳ Processing…';

  try {
    const r = await fetch('api/place_order.php', {
      method:'POST', headers:{'Content-Type':'application/json'},
      body: JSON.stringify({
        employee_id: EMPLOYEE_ID,
        payment_amount: tendered,
        items: cart.map(c=>({product_id:c.id, quantity:c.qty, unit_price:c.price}))
      })
    });
    const d = await r.json();
    if (!d.success) throw new Error(d.error);
    showReceipt(d);
  } catch(e) {
    showToast('Order failed: ' + e.message, 'error');
    btn.disabled = false; btn.textContent = '🧾  Place Order';
  }
}

/* Receipt */
function showReceipt(data) {
  const now = new Date();
  const dateStr = now.toLocaleDateString('en-PH',{month:'long',day:'numeric',year:'numeric'});
  const timeStr = now.toLocaleTimeString('en-PH',{hour:'2-digit',minute:'2-digit',second:'2-digit', hour12:true});

  document.getElementById('rcptMeta').innerHTML = `
    <div class="rcpt-meta">Order #: <strong>${String(data.order_id).padStart(5,'0')}</strong></div>
    <div class="rcpt-meta">Date: <strong>${dateStr}</strong></div>
    <div class="rcpt-meta">Time: <strong>${timeStr}</strong></div>
    <div class="rcpt-meta">Cashier: <strong>${esc(CASHIER_NAME)}</strong></div>`;

  document.getElementById('rcptItems').innerHTML = cart.map(item => `
    <div class="rcpt-line">
      <span class="rl-name">${esc(item.name)}</span>
      <span class="rl-qty">x${item.qty}</span>
      <span class="rl-amt">₱${fmt(item.price*item.qty)}</span>
    </div>`).join('');

  document.getElementById('rcptTotals').innerHTML = `
    <div class="rcpt-total-row big"><span class="rt-l">TOTAL</span><span class="rt-v">₱${fmt(data.total_amount)}</span></div>
    <div class="rcpt-total-row"><span class="rt-l">Cash</span><span class="rt-v">₱${fmt(data.payment_amount)}</span></div>
    <div class="rcpt-total-row chng"><span class="rt-l">Change</span><span class="rt-v">₱${fmt(data.change_amount)}</span></div>`;

  document.getElementById('receiptOverlay').classList.add('open');
}

function closeReceipt() {
  document.getElementById('receiptOverlay').classList.remove('open');
  clearCart();
  const btn = document.getElementById('btnPlace');
  btn.disabled = true; btn.textContent = '🧾\u00A0\u00A0Place Order';
}

/* Toast */
let toastT;
function showToast(msg, type='info') {
  const el = document.getElementById('toast');
  el.textContent = msg; el.className = 'toast show ' + type;
  clearTimeout(toastT);
  toastT = setTimeout(() => el.classList.remove('show'), 2300);
}

/* Helpers */
function fmt(n) { return parseFloat(n).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2}); }
function esc(s) { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
</script>
</body>
</html>
