<?php
/**
 * manage_products.php — Fritz Chicken POS v2
 * Admin-only: view, add, edit, and deactivate products.
 */
session_start();
if (empty($_SESSION['employee_id'])) { header('Location: login.php'); exit; }
if ($_SESSION['role'] !== 'admin')   { header('Location: pos.php?error=access_denied'); exit; }
$cashier_name = htmlspecialchars($_SESSION['full_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fritz Chicken — Manage Products</title>
  <meta name="description" content="Admin product management — Fritz Chicken POS."/>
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
    .admin-chip {
      background: rgba(232,96,10,.25); border:1px solid rgba(232,96,10,.4);
      border-radius:20px; padding:2px 10px;
      font-size:.67rem; font-weight:700; color:var(--orange-lt);
      text-transform:uppercase; letter-spacing:.5px;
    }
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
    .page { flex:1; padding: 26px 28px 52px; max-width: 1200px; margin: 0 auto; width: 100%; }

    .page-hdr {
      display:flex; align-items:flex-end; justify-content:space-between;
      margin-bottom:22px;
    }
    .page-hdr-left h1 { font-size:1.3rem; font-weight:800; letter-spacing:-.3px; }
    .page-hdr-left .sub { font-size:.78rem; color:var(--text-muted); margin-top:3px; }
    .btn-add {
      display:flex; align-items:center; gap:7px;
      padding:9px 20px;
      background:var(--orange); border:none; border-radius:10px;
      color:#fff; font:inherit; font-size:.87rem; font-weight:700;
      cursor:pointer; transition:background .18s, transform .12s;
      box-shadow:0 4px 14px rgba(232,96,10,.28);
    }
    .btn-add:hover { background:var(--orange-dk); transform:translateY(-1px); }

    /* Stats strip */
    .stats-strip {
      display:flex; gap:12px; margin-bottom:20px; flex-wrap:wrap;
    }
    .scard {
      background:var(--surface); border:1px solid var(--border);
      border-radius:12px; padding:13px 18px; flex:1; min-width:140px;
      box-shadow:var(--shadow-sm);
    }
    .scard .sl { font-size:.67rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:.5px; }
    .scard .sv { font-size:1.35rem; font-weight:800; margin-top:5px; }
    .scard .sv.orange { color:var(--orange); }
    .scard .sv.green  { color:var(--green); }
    .scard .sv.muted  { color:var(--text-muted); }

    /* Filters */
    .filters { display:flex; gap:8px; margin-bottom:14px; align-items:center; flex-wrap:wrap; }
    .search-wrap { position:relative; flex:1; min-width:180px; max-width:300px; }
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
      outline:none; cursor:pointer;
    }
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
      border-radius:14px; overflow:hidden; box-shadow:var(--shadow-sm);
    }
    table { width:100%; border-collapse:collapse; }
    thead th {
      text-align:left; padding:12px 16px;
      font-size:.68rem; font-weight:700; color:var(--text-muted);
      text-transform:uppercase; letter-spacing:.5px;
      background:var(--bg); border-bottom:1.5px solid var(--border); white-space:nowrap;
    }
    tbody tr { border-bottom:1px solid var(--border); transition:background .12s; }
    tbody tr:last-child { border-bottom:none; }
    tbody tr:hover { background:#FFFBF5; }
    tbody tr.inactive { opacity:.55; }
    tbody td { padding:11px 16px; font-size:.8rem; vertical-align:middle; }
    .pid { font-size:.7rem; color:var(--text-muted); }
    .pname { font-weight:600; }
    .cat-chip {
      display:inline-block; padding:2px 10px; border-radius:20px;
      font-size:.68rem; font-weight:600;
      background:var(--orange-lt); color:var(--orange-dk);
      border:1px solid rgba(232,96,10,.25);
    }
    .price-cell { font-weight:800; font-size:.88rem; color:var(--orange); }
    .stock-cell { font-weight:600; }
    .stock-cell.low { color:var(--red); }
    .active-chip {
      display:inline-flex; align-items:center; gap:4px;
      padding:3px 10px; border-radius:20px;
      font-size:.68rem; font-weight:700;
    }
    .active-chip::before { content:''; width:5px; height:5px; border-radius:50%; background:currentColor; }
    .active-chip.yes { background:var(--green-bg); color:var(--green); border:1px solid rgba(42,120,64,.2); }
    .active-chip.no  { background:var(--red-bg);   color:var(--red);   border:1px solid rgba(192,57,43,.2); }
    .act-cell { display:flex; gap:5px; }
    .btn-edit, .btn-deact, .btn-reactivate {
      padding:4px 12px; border-radius:7px;
      font:inherit; font-size:.72rem; font-weight:600;
      cursor:pointer; border:1.5px solid; transition:all .15s;
    }
    .btn-edit { background:var(--orange-lt); border-color:rgba(232,96,10,.3); color:var(--orange-dk); }
    .btn-edit:hover { background:#FFCFA8; }
    .btn-deact { background:var(--red-bg); border-color:rgba(192,57,43,.25); color:var(--red); }
    .btn-deact:hover { background:#F5D0CB; }
    .btn-reactivate { background:var(--green-bg); border-color:rgba(42,120,64,.25); color:var(--green); }
    .btn-reactivate:hover { background:#D0EBDA; }

    /* Table states */
    .tbl-state {
      display:flex; flex-direction:column; align-items:center;
      justify-content:center; padding:52px 0; gap:12px;
      color:var(--text-muted); font-size:.82rem;
    }
    .dot-loader { display:flex; gap:5px; }
    .dot-loader span { width:8px; height:8px; background:var(--orange); border-radius:50%; animation:bounce .65s infinite alternate; }
    .dot-loader span:nth-child(2){animation-delay:.12s}
    .dot-loader span:nth-child(3){animation-delay:.24s}
    @keyframes bounce{from{transform:scaleY(.5)}to{transform:scaleY(1.3)}}

    /* ── MODAL ─────────────────────────────────────────── */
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
      border-radius:18px; width:100%; max-width:480px;
      box-shadow:0 24px 80px rgba(0,0,0,.16);
      transform:scale(.93); transition:transform .24s cubic-bezier(.22,1,.36,1);
    }
    .overlay.open .modal { transform:scale(1); }
    .modal-hdr {
      padding:18px 22px 14px;
      border-bottom:1.5px solid var(--border);
      display:flex; align-items:center; justify-content:space-between;
    }
    .modal-hdr h2 { font-size:.95rem; font-weight:800; }
    .btn-close {
      width:30px; height:30px; border-radius:7px;
      border:1.5px solid var(--border-md); background:transparent;
      color:var(--text-muted); font:inherit; font-size:1rem;
      cursor:pointer; transition:all .15s;
      display:flex; align-items:center; justify-content:center;
    }
    .btn-close:hover { background:var(--bg); }

    .modal-body { padding:20px 22px; }

    .form-group { margin-bottom:16px; }
    .form-group label {
      display:block; font-size:.72rem; font-weight:600;
      color:var(--text-muted); text-transform:uppercase; letter-spacing:.5px;
      margin-bottom:6px;
    }
    .form-group input,
    .form-group select {
      width:100%; background:var(--bg); border:1.5px solid var(--border-md);
      border-radius:9px; color:var(--text);
      font:inherit; font-size:.88rem; padding:10px 13px;
      outline:none; transition:border-color .18s;
    }
    .form-group input:focus,
    .form-group select:focus { border-color:var(--orange); background:#fff; }
    .form-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }

    .form-error {
      background:var(--red-bg); border:1px solid rgba(192,57,43,.25);
      border-left:3px solid var(--red);
      border-radius:8px; padding:10px 13px;
      font-size:.78rem; color:var(--red); font-weight:500;
      margin-bottom:14px; display:none;
    }
    .form-error.visible { display:block; }

    .modal-ftr {
      padding:14px 22px; border-top:1.5px solid var(--border);
      display:flex; gap:8px; justify-content:flex-end;
    }
    .btn-cancel {
      padding:9px 18px; border-radius:8px;
      background:var(--bg); border:1.5px solid var(--border-md);
      color:var(--text); font:inherit; font-size:.82rem; font-weight:600;
      cursor:pointer; transition:background .15s;
    }
    .btn-cancel:hover { background:var(--border); }
    .btn-submit {
      padding:9px 22px; border-radius:8px;
      background:var(--orange); border:none;
      color:#fff; font:inherit; font-size:.85rem; font-weight:700;
      cursor:pointer; transition:all .18s;
      box-shadow:0 3px 12px rgba(232,96,10,.28);
    }
    .btn-submit:hover { background:var(--orange-dk); }
    .btn-submit:disabled { opacity:.5; cursor:not-allowed; }

    /* Toast */
    .toast {
      position:fixed; bottom:22px; left:50%;
      transform:translateX(-50%) translateY(60px);
      padding:10px 22px; border-radius:9px;
      font:600 .82rem 'Poppins',sans-serif;
      box-shadow:var(--shadow-md); z-index:1000; opacity:0;
      transition:transform .28s cubic-bezier(.22,1,.36,1), opacity .28s; white-space:nowrap;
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
  <span class="admin-chip">Admin</span>

  <div class="nav-links">
    <a href="pos.php">POS Terminal</a>
    <a href="sales_history.php">Sales History</a>
    <a href="manage_products.php" class="active">Manage Products</a>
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
    <div class="page-hdr-left">
      <h1>Manage Products</h1>
      <div class="sub">Add, edit, or deactivate products in the POS menu</div>
    </div>
    <button class="btn-add" id="btnAddNew" aria-label="Add new product">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Add Product
    </button>
  </div>

  <div class="stats-strip">
    <div class="scard"><div class="sl">Total Products</div><div class="sv orange" id="stTotal">—</div></div>
    <div class="scard"><div class="sl">Active</div><div class="sv green" id="stActive">—</div></div>
    <div class="scard"><div class="sl">Inactive</div><div class="sv muted" id="stInactive">—</div></div>
    <div class="scard"><div class="sl">Categories</div><div class="sv orange" id="stCats">—</div></div>
  </div>

  <div class="filters">
    <div class="search-wrap">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
      </svg>
      <input type="text" id="searchInput" placeholder="Search product name…"/>
    </div>
    <select class="fsel" id="catFilter"><option value="">All Categories</option></select>
    <select class="fsel" id="activeFilter">
      <option value="">All Status</option>
      <option value="1">Active</option>
      <option value="0">Inactive</option>
    </select>
    <button class="btn-refresh" id="btnRefresh">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/>
      </svg>
      Refresh
    </button>
  </div>

  <div class="table-wrap">
    <table>
      <thead><tr>
        <th>ID</th><th>Product Name</th><th>Category</th>
        <th>Price</th><th>Unit</th><th>Stock</th><th>Status</th><th>Actions</th>
      </tr></thead>
      <tbody id="tbody">
        <tr><td colspan="8"><div class="tbl-state">
          <div class="dot-loader"><span></span><span></span><span></span></div>
          <p>Loading products…</p>
        </div></td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- ADD / EDIT MODAL -->
<div class="overlay" id="formOverlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
  <div class="modal">
    <div class="modal-hdr">
      <h2 id="modalTitle">Add Product</h2>
      <button class="btn-close" id="btnCloseForm" aria-label="Close">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-error" id="formError"></div>
      <input type="hidden" id="fProductId"/>
      <div class="form-group">
        <label for="fName">Product Name</label>
        <input type="text" id="fName" placeholder="e.g. Chicken 1pc"/>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="fCategory">Category</label>
          <select id="fCategory">
            <option value="">Select…</option>
            <option value="Chicken Meals">Chicken Meals</option>
            <option value="Combo Meals">Combo Meals</option>
            <option value="Sides">Sides</option>
            <option value="Beverages">Beverages</option>
            <option value="Others">Others</option>
          </select>
        </div>
        <div class="form-group">
          <label for="fUnit">Unit</label>
          <select id="fUnit">
            <option value="piece">piece</option>
            <option value="pack">pack</option>
            <option value="bucket">bucket</option>
            <option value="meal">meal</option>
            <option value="serving">serving</option>
            <option value="can">can</option>
            <option value="bottle">bottle</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label for="fPrice">Selling Price (₱)</label>
        <input type="number" id="fPrice" placeholder="0.00" min="0.01" step="0.01"/>
      </div>
      <div class="form-group" id="fActiveGroup" style="display:none">
        <label for="fActive">Status</label>
        <select id="fActive">
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
      </div>
    </div>
    <div class="modal-ftr">
      <button class="btn-cancel" id="btnCancelForm">Cancel</button>
      <button class="btn-submit" id="btnSubmitForm">Save Product</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
const CASHIER_NAME = <?= json_encode($cashier_name) ?>;
let allProducts = [];
let editMode    = false;

document.addEventListener('DOMContentLoaded', () => {
  initAvatar();
  loadProducts();
  document.getElementById('btnAddNew').addEventListener('click', openAddForm);
  document.getElementById('btnRefresh').addEventListener('click', loadProducts);
  document.getElementById('btnCloseForm').addEventListener('click', closeForm);
  document.getElementById('btnCancelForm').addEventListener('click', closeForm);
  document.getElementById('btnSubmitForm').addEventListener('click', submitForm);
  document.getElementById('searchInput').addEventListener('input', debounce(renderTable, 300));
  document.getElementById('catFilter').addEventListener('change', renderTable);
  document.getElementById('activeFilter').addEventListener('change', renderTable);
  document.getElementById('formOverlay').addEventListener('click', (e) => { if(e.target===e.currentTarget) closeForm(); });
});

function initAvatar() {
  const p = CASHIER_NAME.split(' ');
  document.getElementById('avatarEl').textContent = ((p[0]?.[0]||'')+(p[1]?.[0]||'')).toUpperCase();
}

async function loadProducts() {
  document.getElementById('tbody').innerHTML = `<tr><td colspan="8"><div class="tbl-state"><div class="dot-loader"><span></span><span></span><span></span></div><p>Loading…</p></div></td></tr>`;
  try {
    const r = await fetch('api/manage_products.php');
    const d = await r.json();
    if (!d.success) throw new Error(d.error);
    allProducts = d.products;
    updateStats();
    buildCatFilter();
    renderTable();
  } catch(e) {
    document.getElementById('tbody').innerHTML = `<tr><td colspan="8"><div class="tbl-state" style="color:var(--red)">Error: ${esc(e.message)}</div></td></tr>`;
  }
}

function updateStats() {
  const active = allProducts.filter(p=>p.is_active==='1'||p.is_active===1);
  const cats   = new Set(allProducts.map(p=>p.category));
  document.getElementById('stTotal').textContent   = allProducts.length;
  document.getElementById('stActive').textContent  = active.length;
  document.getElementById('stInactive').textContent= allProducts.length - active.length;
  document.getElementById('stCats').textContent    = cats.size;
}

function buildCatFilter() {
  const cats = [...new Set(allProducts.map(p=>p.category))].sort();
  const sel  = document.getElementById('catFilter');
  const cur  = sel.value;
  sel.innerHTML = '<option value="">All Categories</option>' + cats.map(c=>`<option value="${esc(c)}">${esc(c)}</option>`).join('');
  sel.value = cur;
}

function renderTable() {
  const q   = document.getElementById('searchInput').value.toLowerCase();
  const cat = document.getElementById('catFilter').value;
  const act = document.getElementById('activeFilter').value;

  const filtered = allProducts.filter(p => {
    const ms = !q || p.product_name.toLowerCase().includes(q);
    const mc = !cat || p.category === cat;
    const ma = act==='' || String(p.is_active) === act;
    return ms && mc && ma;
  });

  const tbody = document.getElementById('tbody');
  if (!filtered.length) {
    tbody.innerHTML = `<tr><td colspan="8"><div class="tbl-state"><p>No products match the filter.</p></div></td></tr>`;
    return;
  }
  tbody.innerHTML = filtered.map(p => {
    const active = p.is_active===1 || p.is_active==='1';
    const lowStock = parseInt(p.current_stock) <= 20;
    return `<tr class="${active?'':'inactive'}">
      <td><span class="pid">#${p.product_id}</span></td>
      <td><span class="pname">${esc(p.product_name)}</span></td>
      <td><span class="cat-chip">${esc(p.category)}</span></td>
      <td class="price-cell">₱${fmt(p.selling_price)}</td>
      <td>${esc(p.unit)}</td>
      <td class="stock-cell ${lowStock?'low':''}">${p.current_stock}${lowStock?' ⚠':''}</td>
      <td><span class="active-chip ${active?'yes':'no'}">${active?'Active':'Inactive'}</span></td>
      <td><div class="act-cell">
        <button class="btn-edit" onclick='openEditForm(${JSON.stringify(p)})'>Edit</button>
        ${active
          ? `<button class="btn-deact" onclick="deactivate(${p.product_id}, '${esc(p.product_name)}')">Deactivate</button>`
          : `<button class="btn-reactivate" onclick="reactivate(${p.product_id}, ${JSON.stringify(p)})">Reactivate</button>`
        }
      </div></td>
    </tr>`;
  }).join('');
}

/* Form */
function openAddForm() {
  editMode = false;
  document.getElementById('modalTitle').textContent = 'Add New Product';
  document.getElementById('fProductId').value = '';
  document.getElementById('fName').value = '';
  document.getElementById('fCategory').value = '';
  document.getElementById('fPrice').value = '';
  document.getElementById('fUnit').value = 'piece';
  document.getElementById('fActiveGroup').style.display = 'none';
  clearFormError();
  document.getElementById('formOverlay').classList.add('open');
  document.getElementById('fName').focus();
}

function openEditForm(p) {
  editMode = true;
  document.getElementById('modalTitle').textContent = 'Edit Product';
  document.getElementById('fProductId').value  = p.product_id;
  document.getElementById('fName').value       = p.product_name;
  document.getElementById('fCategory').value   = p.category;
  document.getElementById('fPrice').value      = p.selling_price;
  document.getElementById('fUnit').value       = p.unit;
  document.getElementById('fActive').value     = p.is_active;
  document.getElementById('fActiveGroup').style.display = 'block';
  clearFormError();
  document.getElementById('formOverlay').classList.add('open');
  document.getElementById('fName').focus();
}

function closeForm() { document.getElementById('formOverlay').classList.remove('open'); }

async function submitForm() {
  const name  = document.getElementById('fName').value.trim();
  const cat   = document.getElementById('fCategory').value;
  const price = parseFloat(document.getElementById('fPrice').value);
  const unit  = document.getElementById('fUnit').value;
  const id    = document.getElementById('fProductId').value;

  if (!name)         { showFormError('Product name is required.'); return; }
  if (!cat)          { showFormError('Please select a category.'); return; }
  if (!price||price<=0){ showFormError('Enter a valid selling price (> 0).'); return; }

  const btn = document.getElementById('btnSubmitForm');
  btn.disabled = true; btn.textContent = 'Saving…';

  const payload = editMode
    ? { action:'update', product_id:parseInt(id), product_name:name, category:cat, selling_price:price, unit,
        is_active: parseInt(document.getElementById('fActive').value) }
    : { action:'add', product_name:name, category:cat, selling_price:price, unit };

  try {
    const r = await fetch('api/manage_products.php', {
      method:'POST', headers:{'Content-Type':'application/json'},
      body: JSON.stringify(payload)
    });
    const d = await r.json();
    if (!d.success) throw new Error(d.error);
    showToast(editMode ? 'Product updated!' : 'Product added!', 'success');
    closeForm();
    loadProducts();
  } catch(e) {
    showFormError(e.message);
  } finally {
    btn.disabled = false; btn.textContent = 'Save Product';
  }
}

async function deactivate(id, name) {
  if (!confirm(`Deactivate "${name}"?\nIt will be hidden from the POS terminal.`)) return;
  try {
    const r = await fetch('api/manage_products.php', {
      method:'POST', headers:{'Content-Type':'application/json'},
      body: JSON.stringify({action:'delete', product_id:id})
    });
    const d = await r.json();
    if (!d.success) throw new Error(d.error);
    showToast(`${name} deactivated.`, 'success');
    loadProducts();
  } catch(e) { showToast('Error: '+e.message, 'error'); }
}

async function reactivate(id, p) {
  try {
    const r = await fetch('api/manage_products.php', {
      method:'POST', headers:{'Content-Type':'application/json'},
      body: JSON.stringify({action:'update', product_id:id, product_name:p.product_name,
        category:p.category, selling_price:p.selling_price, unit:p.unit, is_active:1})
    });
    const d = await r.json();
    if (!d.success) throw new Error(d.error);
    showToast(`${p.product_name} reactivated.`, 'success');
    loadProducts();
  } catch(e) { showToast('Error: '+e.message, 'error'); }
}

/* Helpers */
function showFormError(m) { const el=document.getElementById('formError'); el.textContent=m; el.classList.add('visible'); }
function clearFormError()  { const el=document.getElementById('formError'); el.textContent=''; el.classList.remove('visible'); }
function fmt(n) { return parseFloat(n).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2}); }
function esc(s) { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function debounce(fn,ms) { let t; return (...a)=>{ clearTimeout(t); t=setTimeout(()=>fn(...a),ms); }; }
let toastT;
function showToast(msg,type='info') {
  const el=document.getElementById('toast');
  el.textContent=msg; el.className='toast show '+type;
  clearTimeout(toastT); toastT=setTimeout(()=>el.classList.remove('show'),2500);
}
</script>
</body>
</html>
