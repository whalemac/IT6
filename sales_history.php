<?php
/**
 * sales_history.php — Fritz Chicken POS v2 — Light Theme
 */
session_start();
if (empty($_SESSION['employee_id'])) { header('Location: login.php'); exit; }
$cashier_name = htmlspecialchars($_SESSION['full_name']);
$role         = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fritz Chicken — Sales History</title>
  <meta name="description" content="Fritz Chicken POS — past orders and sales management."/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg:         #FFFBF5;
      --surface:    #FFFFFF;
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
    html, body { min-height: 100%; }
    body { font-family: 'Poppins', sans-serif; background: var(--bg); color: var(--text); display:flex; flex-direction:column; }

    /* ── NAV ─────────────────────────────────────────── */
    .topnav {
      background: var(--header); height: 58px;
      display: flex; align-items: center; padding: 0 22px; gap: 14px;
      flex-shrink: 0; border-bottom: 3px solid var(--orange);
      position: sticky; top: 0; z-index: 100;
    }
    .brand { display:flex; align-items:center; gap:10px; text-decoration:none; }
    .brand .logo-box {
      width:36px; height:36px; background:var(--orange); border-radius:9px;
      display:flex; align-items:center; justify-content:center;
    }
    .brand .logo-box svg { width:20px; height:20px; color:#fff; }
    .brand-words { display:flex; align-items:baseline; gap:5px; }
    .brand-fritz  { font-size:1.1rem; font-weight:400; color:#FFFBF5; }
    .brand-chicken{ font-size:1.1rem; font-weight:800; color:var(--orange); }
    .nav-links { display:flex; gap:2px; margin-left:10px; }
    .nav-links a {
      padding:6px 15px; border-radius:7px;
      text-decoration:none; font-size:.82rem; font-weight:500;
      color:rgba(255,251,245,.6); transition:all .18s;
    }
    .nav-links a:hover { background:rgba(255,251,245,.1); color:#FFFBF5; }
    .nav-links a.active { background:rgba(232,96,10,.25); color:var(--orange-lt); }
    .nav-right { margin-left:auto; display:flex; align-items:center; gap:12px; }
    .cashier-pill {
      display:flex; align-items:center; gap:8px;
      background:rgba(255,251,245,.08); border:1px solid rgba(255,251,245,.12);
      border-radius:20px; padding:4px 12px 4px 5px;
    }
    .cashier-pill .av {
      width:28px; height:28px; border-radius:50%;
      background:var(--orange); display:flex; align-items:center; justify-content:center;
      font-size:.68rem; font-weight:700; color:#fff;
    }
    .cashier-pill .cname { font-size:.8rem; color:#FFFBF5; font-weight:500; }
    .btn-logout {
      display:flex; align-items:center; gap:5px; padding:5px 12px;
      background:rgba(192,57,43,.18); border:1px solid rgba(192,57,43,.35);
      border-radius:7px; color:#FFBDBD;
      font:inherit; font-size:.78rem; font-weight:600;
      cursor:pointer; text-decoration:none; transition:background .18s;
    }
    .btn-logout:hover { background:rgba(192,57,43,.3); }

    /* ── PAGE ─────────────────────────────────────────── */
    .page { flex:1; padding: 26px 28px 52px; max-width: 1360px; margin: 0 auto; width: 100%; }

    .page-hdr { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:22px; }
    .page-hdr h1 { font-size:1.3rem; font-weight:800; color:var(--text); letter-spacing:-.3px; }
    .page-hdr .sub { font-size:.78rem; color:var(--text-muted); margin-top:3px; }

    /* Stats */
    .stats-bar {
      display:grid; grid-template-columns:repeat(auto-fill,minmax(170px,1fr));
      gap:12px; margin-bottom:20px;
    }
    .stat-card {
      background:var(--surface); border:1px solid var(--border); border-radius:13px;
      padding:15px 18px; box-shadow:var(--shadow-sm);
    }
    .stat-card .sl { font-size:.68rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:.5px; }
    .stat-card .sv { font-size:1.4rem; font-weight:800; margin-top:6px; color:var(--text); }
    .stat-card .sv.orange { color:var(--orange); }
    .stat-card .sv.green  { color:var(--green); }
    .stat-card .sv.red    { color:var(--red); }

    /* Filters */
    .filters { display:flex; align-items:center; gap:8px; margin-bottom:14px; flex-wrap:wrap; }
    .search-wrap { position:relative; flex:1; min-width:180px; max-width:320px; }
    .search-wrap svg { position:absolute; left:11px; top:50%; transform:translateY(-50%); width:15px; height:15px; color:var(--text-muted); pointer-events:none; }
    .search-wrap input {
      width:100%; background:var(--surface); border:1.5px solid var(--border-md);
      border-radius:9px; color:var(--text);
      font:inherit; font-size:.82rem; padding:8px 11px 8px 34px;
      outline:none; transition:border-color .18s;
    }
    .search-wrap input:focus { border-color:var(--orange); }
    .search-wrap input::placeholder { color:#C4B09A; }
    select.fsel {
      background:var(--surface); border:1.5px solid var(--border-md);
      border-radius:9px; color:var(--text);
      font:inherit; font-size:.82rem; padding:8px 12px;
      outline:none; cursor:pointer; transition:border-color .18s;
    }
    select.fsel:focus { border-color:var(--orange); }
    .btn-refresh {
      display:flex; align-items:center; gap:6px; padding:8px 14px;
      background:var(--orange-lt); border:1.5px solid rgba(232,96,10,.3);
      border-radius:9px; color:var(--orange-dk);
      font:inherit; font-size:.78rem; font-weight:600;
      cursor:pointer; transition:background .18s;
    }
    .btn-refresh:hover { background:#FFCFA8; }

    /* Table */
    .table-wrap {
      background:var(--surface); border:1px solid var(--border);
      border-radius:14px; overflow:hidden;
      box-shadow:var(--shadow-sm);
    }
    table { width:100%; border-collapse:collapse; }
    thead th {
      text-align:left; padding:12px 16px;
      font-size:.68rem; font-weight:700; color:var(--text-muted);
      text-transform:uppercase; letter-spacing:.5px;
      background:var(--bg); border-bottom:1.5px solid var(--border);
      white-space:nowrap;
    }
    tbody tr { border-bottom:1px solid var(--border); transition:background .12s; }
    tbody tr:last-child { border-bottom:none; }
    tbody tr:hover { background:#FFFBF5; }
    tbody td { padding:12px 16px; font-size:.8rem; vertical-align:middle; }
    .oid { font-size:.88rem; font-weight:800; color:var(--orange); }
    .cashier-cell { display:flex; align-items:center; gap:8px; }
    .mini-av {
      width:26px; height:26px; border-radius:50%;
      background:var(--orange-lt); color:var(--orange-dk);
      display:flex; align-items:center; justify-content:center;
      font-size:.6rem; font-weight:800; flex-shrink:0;
    }
    .items-cell { font-size:.73rem; color:var(--text-muted); max-width:190px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .amt-cell { font-weight:700; }
    .chg-cell { color:var(--green); font-weight:600; }
    .status-chip {
      display:inline-flex; align-items:center; gap:4px;
      padding:3px 10px; border-radius:20px;
      font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.4px;
    }
    .status-chip::before { content:''; width:5px; height:5px; border-radius:50%; background:currentColor; }
    .status-chip.completed { background:var(--green-bg); color:var(--green); border:1px solid rgba(42,120,64,.2); }
    .status-chip.voided    { background:var(--red-bg);   color:var(--red);   border:1px solid rgba(192,57,43,.2); }
    .act-cell { display:flex; gap:5px; }
    .btn-view, .btn-void {
      padding:4px 12px; border-radius:7px;
      font:inherit; font-size:.72rem; font-weight:600;
      cursor:pointer; border:1.5px solid; transition:all .15s;
    }
    .btn-view { background:var(--orange-lt); border-color:rgba(232,96,10,.3); color:var(--orange-dk); }
    .btn-view:hover { background:#FFCFA8; }
    .btn-void { background:var(--red-bg); border-color:rgba(192,57,43,.25); color:var(--red); }
    .btn-void:hover { background:#F5D0CB; }
    .btn-void:disabled { opacity:.35; cursor:not-allowed; }

    /* Loading/empty states */
    .tbl-state {
      display:flex; flex-direction:column; align-items:center;
      justify-content:center; padding:56px 0; gap:12px;
      color:var(--text-muted); font-size:.82rem;
    }
    .dot-loader { display:flex; gap:5px; }
    .dot-loader span { width:8px; height:8px; background:var(--orange); border-radius:50%; animation:bounce .65s infinite alternate; }
    .dot-loader span:nth-child(2){animation-delay:.12s}
    .dot-loader span:nth-child(3){animation-delay:.24s}
    @keyframes bounce{from{transform:scaleY(.5)}to{transform:scaleY(1.3)}}
    .empty-icon-lg { font-size:2.2rem; opacity:.3; }

    /* Pagination */
    .pagination { display:flex; align-items:center; justify-content:center; gap:6px; margin-top:18px; }
    .pg-btn {
      min-width:33px; height:33px; border-radius:7px;
      border:1.5px solid var(--border-md); background:var(--surface);
      color:var(--text-muted); font:inherit; font-size:.8rem; font-weight:600;
      cursor:pointer; transition:all .15s; display:flex; align-items:center; justify-content:center; padding:0 8px;
    }
    .pg-btn:hover { border-color:var(--orange); color:var(--orange); background:var(--orange-lt); }
    .pg-btn.active { background:var(--orange); border-color:var(--orange); color:#fff; }
    .pg-btn:disabled { opacity:.33; cursor:not-allowed; }
    .pg-info { font-size:.75rem; color:var(--text-muted); margin:0 4px; }

    /* ── DETAIL MODAL ─────────────────────────────────── */
    .overlay {
      position:fixed; inset:0;
      background:rgba(28,20,12,.45); backdrop-filter:blur(3px);
      display:flex; align-items:center; justify-content:center;
      z-index:900; padding:20px;
      opacity:0; pointer-events:none; transition:opacity .22s;
    }
    .overlay.open { opacity:1; pointer-events:all; }
    .modal {
      background:var(--surface); border:1px solid var(--border);
      border-radius:18px; width:100%; max-width:560px;
      max-height:90vh; overflow-y:auto;
      box-shadow:0 24px 80px rgba(0,0,0,.18);
      transform:scale(.93); transition:transform .24s cubic-bezier(.22,1,.36,1);
    }
    .overlay.open .modal { transform:scale(1); }
    .modal-hdr {
      padding:18px 22px 14px;
      border-bottom:1.5px solid var(--border);
      display:flex; align-items:center; justify-content:space-between;
    }
    .modal-hdr h2 { font-size:.95rem; font-weight:800; color:var(--text); }
    .modal-hdr .oid-label { color:var(--orange); }
    .btn-close {
      width:30px; height:30px; border-radius:7px;
      border:1.5px solid var(--border-md); background:transparent;
      color:var(--text-muted); font:inherit; font-size:1rem;
      cursor:pointer; transition:all .15s;
      display:flex; align-items:center; justify-content:center;
    }
    .btn-close:hover { background:var(--bg); color:var(--text); }

    .modal-body { padding:18px 22px; }
    .detail-grid {
      display:grid; grid-template-columns:1fr 1fr;
      gap:10px 20px; margin-bottom:18px;
    }
    .di .dl { font-size:.68rem; color:var(--text-muted); font-weight:600; text-transform:uppercase; letter-spacing:.4px; }
    .di .dv { font-size:.85rem; font-weight:700; margin-top:3px; color:var(--text); }
    .sec-title {
      font-size:.68rem; font-weight:400; letter-spacing:1px;
      text-transform:uppercase; color:var(--text-muted);
      padding-left:8px; border-left:3px solid var(--orange);
      margin-bottom:10px;
    }
    .detail-tbl { width:100%; border-collapse:collapse; margin-bottom:18px; }
    .detail-tbl th {
      font-size:.68rem; font-weight:700; color:var(--text-muted);
      text-transform:uppercase; letter-spacing:.4px;
      padding:7px 10px; text-align:left;
      border-bottom:1.5px solid var(--border); background:var(--bg);
    }
    .detail-tbl td { padding:9px 10px; font-size:.8rem; border-bottom:1px solid var(--border); }
    .detail-tbl tr:last-child td { border-bottom:none; }
    .td-total { font-weight:700; color:var(--orange); text-align:right; }
    .totals-box {
      background:var(--bg); border:1px solid var(--border);
      border-radius:11px; padding:14px 16px;
    }
    .tot-row { display:flex; justify-content:space-between; font-size:.83rem; padding:3px 0; }
    .tot-row .tl { color:var(--text-muted); }
    .tot-row .tv { font-weight:700; }
    .tot-row.grand .tl { color:var(--text); font-weight:800; font-size:.95rem; }
    .tot-row.grand .tv { color:var(--orange); font-size:1.1rem; font-weight:800; }
    .tot-row.chng  .tv { color:var(--green); font-weight:700; }

    .modal-ftr {
      padding:14px 22px;
      border-top:1.5px solid var(--border);
      display:flex; gap:8px; justify-content:flex-end;
    }
    .btn-mclose {
      padding:8px 18px; border-radius:8px;
      background:var(--bg); border:1.5px solid var(--border-md);
      color:var(--text); font:inherit; font-size:.82rem; font-weight:600;
      cursor:pointer; transition:background .15s;
    }
    .btn-mclose:hover { background:var(--border); }
    .btn-mvoid {
      padding:8px 18px; border-radius:8px;
      background:var(--red-bg); border:1.5px solid rgba(192,57,43,.25);
      color:var(--red); font:inherit; font-size:.82rem; font-weight:700;
      cursor:pointer; transition:all .15s;
    }
    .btn-mvoid:hover:not(:disabled) { background:#F5D0CB; }
    .btn-mvoid:disabled { opacity:.35; cursor:not-allowed; }

    /* Toast */
    .toast {
      position:fixed; bottom:22px; left:50%;
      transform:translateX(-50%) translateY(60px);
      padding:10px 22px; border-radius:9px;
      font:600 .82rem 'Poppins',sans-serif;
      box-shadow:var(--shadow-md); z-index:1000; opacity:0;
      transition:transform .28s cubic-bezier(.22,1,.36,1), opacity .28s;
      white-space:nowrap;
    }
    .toast.show { transform:translateX(-50%) translateY(0); opacity:1; }
    .toast.success { background:var(--green-bg); border:1px solid rgba(42,120,64,.3); color:var(--green); }
    .toast.error   { background:var(--red-bg);   border:1px solid rgba(192,57,43,.3); color:var(--red); }
    .toast.info    { background:var(--surface);  border:1px solid var(--border-md);  color:var(--text); }

    ::-webkit-scrollbar { width:4px; }
    ::-webkit-scrollbar-track { background:transparent; }
    ::-webkit-scrollbar-thumb { background:var(--border-md); border-radius:3px; }
  </style>
</head>
<body>

<!-- NAV -->
<nav class="topnav">
  <a href="pos.php" class="brand">
    <div class="logo-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="17" cy="7" r="4"/><path d="M13.5 10.5L6 18"/><circle cx="5.5" cy="18.5" r="2.5"/>
      </svg>
    </div>
    <div class="brand-words">
      <span class="brand-fritz">Fritz</span>
      <span class="brand-chicken">Chicken</span>
    </div>
  </a>

  <div class="nav-links">
    <a href="pos.php">POS Terminal</a>
    <a href="sales_history.php" class="active">Sales History</a>
    <?php if ($role === 'admin'): ?>
    <a href="manage_products.php">Manage Products</a>
    <?php endif; ?>
  </div>

  <div class="nav-right">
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

<!-- PAGE -->
<div class="page">
  <div class="page-hdr">
    <div>
      <h1>Sales History</h1>
      <div class="sub">All transactions — view, filter, and manage orders</div>
    </div>
  </div>

  <!-- Stats -->
  <div class="stats-bar">
    <div class="stat-card"><div class="sl">Total Orders</div><div class="sv orange" id="stTotal">—</div></div>
    <div class="stat-card"><div class="sl">Completed</div><div class="sv green" id="stCompleted">—</div></div>
    <div class="stat-card"><div class="sl">Voided</div><div class="sv red" id="stVoided">—</div></div>
    <div class="stat-card"><div class="sl">Revenue (shown)</div><div class="sv orange" id="stRevenue">—</div></div>
  </div>

  <!-- Filters -->
  <div class="filters">
    <div class="search-wrap">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
      </svg>
      <input type="text" id="searchInput" placeholder="Search order # or cashier…"/>
    </div>
    <select class="fsel" id="statusFilter" aria-label="Filter by status">
      <option value="">All Status</option>
      <option value="completed">Completed</option>
      <option value="voided">Voided</option>
    </select>
    <button class="btn-refresh" id="btnRefresh" aria-label="Refresh">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/>
      </svg>
      Refresh
    </button>
  </div>

  <!-- Table -->
  <div class="table-wrap">
    <table>
      <thead><tr>
        <th>Order #</th><th>Date &amp; Time</th><th>Cashier</th>
        <th>Items</th><th>Total</th><th>Payment</th><th>Change</th>
        <th>Status</th><th>Actions</th>
      </tr></thead>
      <tbody id="tbody">
        <tr><td colspan="9"><div class="tbl-state">
          <div class="dot-loader"><span></span><span></span><span></span></div>
          <p>Loading orders…</p></div></td></tr>
      </tbody>
    </table>
  </div>
  <div class="pagination" id="pagination"></div>
</div>

<!-- DETAIL MODAL -->
<div class="overlay" id="detailOverlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
  <div class="modal">
    <div class="modal-hdr">
      <h2>Order Detail — <span class="oid-label" id="modalTitle">#00000</span></h2>
      <button class="btn-close" id="btnCloseModal" aria-label="Close">✕</button>
    </div>
    <div class="modal-body">
      <div class="detail-grid" id="detailGrid"></div>
      <div class="sec-title">Items Ordered</div>
      <table class="detail-tbl">
        <thead><tr>
          <th>Product</th>
          <th style="text-align:center">Qty</th>
          <th style="text-align:right">Unit Price</th>
          <th style="text-align:right">Total</th>
        </tr></thead>
        <tbody id="detailItems"></tbody>
      </table>
      <div class="totals-box" id="detailTotals"></div>
    </div>
    <div class="modal-ftr">
      <button class="btn-mvoid" id="btnModalVoid">🚫 Void Order</button>
      <button class="btn-mclose" id="btnCloseModal2">Close</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
const CASHIER_NAME = <?= json_encode($cashier_name) ?>;
let allOrders = [], currentPage = 1, currentOid = null;

document.addEventListener('DOMContentLoaded', () => {
  initAvatar();
  loadOrders(1);
  document.getElementById('btnRefresh').addEventListener('click', () => loadOrders(currentPage));
  document.getElementById('searchInput').addEventListener('input', debounce(() => loadOrders(1), 340));
  document.getElementById('statusFilter').addEventListener('change', () => loadOrders(1));
  document.getElementById('btnCloseModal').addEventListener('click', closeDetail);
  document.getElementById('btnCloseModal2').addEventListener('click', closeDetail);
  document.getElementById('btnModalVoid').addEventListener('click', () => voidOrder(currentOid));
  document.getElementById('detailOverlay').addEventListener('click', (e) => { if(e.target===e.currentTarget) closeDetail(); });
});

function initAvatar() {
  const p = CASHIER_NAME.split(' ');
  document.getElementById('avatarEl').textContent = ((p[0]?.[0]||'')+(p[1]?.[0]||'')).toUpperCase();
}

async function loadOrders(page) {
  currentPage = page;
  document.getElementById('tbody').innerHTML = `<tr><td colspan="9"><div class="tbl-state"><div class="dot-loader"><span></span><span></span><span></span></div><p>Loading…</p></div></td></tr>`;
  try {
    const r = await fetch(`api/orders.php?page=${page}`);
    const d = await r.json();
    if (!d.success) throw new Error(d.error);
    allOrders = d.orders;
    updateStats(d.orders, d.total);
    renderTable(filterOrders(d.orders));
    renderPagination(d.total, d.per_page, page);
  } catch(e) {
    document.getElementById('tbody').innerHTML = `<tr><td colspan="9"><div class="tbl-state" style="color:var(--red)">Failed: ${esc(e.message)}</div></td></tr>`;
  }
}

function filterOrders(orders) {
  const q = document.getElementById('searchInput').value.toLowerCase();
  const s = document.getElementById('statusFilter').value;
  return orders.filter(o => {
    const ms = !q || String(o.order_id).includes(q) || o.cashier_name.toLowerCase().includes(q) || o.items_summary.toLowerCase().includes(q);
    const ss = !s || o.status === s;
    return ms && ss;
  });
}

function updateStats(orders, total) {
  const c = orders.filter(o=>o.status==='completed');
  const v = orders.filter(o=>o.status==='voided');
  const rev = c.reduce((s,o)=>s+parseFloat(o.total_amount),0);
  document.getElementById('stTotal').textContent     = total;
  document.getElementById('stCompleted').textContent = c.length;
  document.getElementById('stVoided').textContent    = v.length;
  document.getElementById('stRevenue').textContent   = '₱' + fmt(rev);
}

function renderTable(orders) {
  const tbody = document.getElementById('tbody');
  if (!orders.length) {
    tbody.innerHTML = `<tr><td colspan="9"><div class="tbl-state"><span class="empty-icon-lg">📭</span><p>No orders found.</p></div></td></tr>`;
    return;
  }
  tbody.innerHTML = orders.map(o => {
    const init = o.cashier_name.split(' ').map(w=>w[0]||'').slice(0,2).join('').toUpperCase();
    return `<tr>
      <td><span class="oid">#${String(o.order_id).padStart(5,'0')}</span></td>
      <td>${fmtDate(o.order_date)}</td>
      <td><div class="cashier-cell"><div class="mini-av">${init}</div>${esc(o.cashier_name)}</div></td>
      <td><div class="items-cell" title="${esc(o.items_summary)}">${esc(o.items_summary)}</div></td>
      <td class="amt-cell">₱${fmt(o.total_amount)}</td>
      <td>₱${fmt(o.payment_amount)}</td>
      <td class="chg-cell">₱${fmt(o.change_amount)}</td>
      <td><span class="status-chip ${o.status}">${cap(o.status)}</span></td>
      <td><div class="act-cell">
        <button class="btn-view" onclick="viewDetail(${o.order_id})">View</button>
        <button class="btn-void" onclick="voidOrder(${o.order_id})" ${o.status==='voided'?'disabled':''}>Void</button>
      </div></td>
    </tr>`;
  }).join('');
}

function renderPagination(total, pp, cur) {
  const pages = Math.ceil(total/pp)||1;
  const el = document.getElementById('pagination');
  if (pages<=1) { el.innerHTML=''; return; }
  let h = `<button class="pg-btn" onclick="loadOrders(${cur-1})" ${cur<=1?'disabled':''}>‹</button>`;
  for (let p=1;p<=pages;p++) {
    h += `<button class="pg-btn${p===cur?' active':''}" onclick="loadOrders(${p})">${p}</button>`;
  }
  h += `<button class="pg-btn" onclick="loadOrders(${cur+1})" ${cur>=pages?'disabled':''}>›</button>`;
  h += `<span class="pg-info">Page ${cur} of ${pages}</span>`;
  el.innerHTML = h;
}

async function viewDetail(oid) {
  currentOid = oid;
  try {
    const r = await fetch(`api/orders.php?id=${oid}`);
    const d = await r.json();
    if (!d.success) throw new Error(d.error);
    const o = d.order;
    document.getElementById('modalTitle').textContent = '#' + String(o.order_id).padStart(5,'0');
    document.getElementById('detailGrid').innerHTML = `
      <div class="di"><div class="dl">Order #</div><div class="dv">#${String(o.order_id).padStart(5,'0')}</div></div>
      <div class="di"><div class="dl">Status</div><div class="dv"><span class="status-chip ${o.status}">${cap(o.status)}</span></div></div>
      <div class="di"><div class="dl">Date</div><div class="dv">${fmtDate(o.order_date)}</div></div>
      <div class="di"><div class="dl">Cashier</div><div class="dv">${esc(o.cashier_name)}</div></div>`;
    document.getElementById('detailItems').innerHTML = o.items.map(i=>`
      <tr>
        <td>${esc(i.product_name)}</td>
        <td style="text-align:center">${i.quantity}</td>
        <td style="text-align:right">₱${fmt(i.unit_price)}</td>
        <td class="td-total">₱${fmt(i.total_price)}</td>
      </tr>`).join('');
    document.getElementById('detailTotals').innerHTML = `
      <div class="tot-row grand"><span class="tl">Total</span><span class="tv">₱${fmt(o.total_amount)}</span></div>
      <div class="tot-row"><span class="tl">Payment</span><span class="tv">₱${fmt(o.payment_amount)}</span></div>
      <div class="tot-row chng"><span class="tl">Change</span><span class="tv">₱${fmt(o.change_amount)}</span></div>`;
    document.getElementById('btnModalVoid').disabled = o.status==='voided';
    document.getElementById('detailOverlay').classList.add('open');
  } catch(e) { showToast('Error: '+e.message,'error'); }
}

function closeDetail() { document.getElementById('detailOverlay').classList.remove('open'); currentOid=null; }

async function voidOrder(oid) {
  if (!confirm(`Void Order #${String(oid).padStart(5,'0')}?\nThis cannot be undone.`)) return;
  try {
    const r = await fetch('api/void_order.php', {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({order_id:oid})});
    const d = await r.json();
    if (!d.success) throw new Error(d.error);
    showToast(`Order #${String(oid).padStart(5,'0')} voided.`,'success');
    closeDetail(); loadOrders(currentPage);
  } catch(e) { showToast('Failed: '+e.message,'error'); }
}

function fmt(n) { return parseFloat(n).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2}); }
function fmtDate(s) {
  const d=new Date(s);
  return d.toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric'})+' '+d.toLocaleTimeString('en-PH',{hour:'2-digit',minute:'2-digit',hour12:true});
}
function esc(s) { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
function cap(s) { return s.charAt(0).toUpperCase()+s.slice(1); }
function debounce(fn,ms) { let t; return (...a)=>{ clearTimeout(t); t=setTimeout(()=>fn(...a),ms); }; }

let toastT;
function showToast(msg,type='info') {
  const el=document.getElementById('toast');
  el.textContent=msg; el.className='toast show '+type;
  clearTimeout(toastT); toastT=setTimeout(()=>el.classList.remove('show'),2600);
}
</script>
</body>
</html>
