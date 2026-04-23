<?php
/**
 * setup.php — Fritz Chicken POS
 * One-time fix: generates correct bcrypt hashes and updates all employee passwords.
 * Visit: http://localhost/it6/setup.php
 * DELETE this file after running it.
 */
require_once __DIR__ . '/db.php';

$credentials = [
    ['username' => 'admin1',    'password' => 'admin123'],
    ['username' => 'cashier1',  'password' => 'password123'],
    ['username' => 'cashier2',  'password' => 'password123'],
];

$pdo    = get_db();
$errors = [];
$fixed  = [];

foreach ($credentials as $cred) {
    $hash = password_hash($cred['password'], PASSWORD_BCRYPT);
    $stmt = $pdo->prepare('UPDATE employees SET password = ? WHERE username = ?');
    $ok   = $stmt->execute([$hash, $cred['username']]);
    if ($ok && $stmt->rowCount() > 0) {
        $fixed[] = $cred['username'];
    } else {
        $errors[] = $cred['username'] . ' (not found or not updated)';
    }
}

// Verify they work
$verifyResults = [];
foreach ($credentials as $cred) {
    $stmt = $pdo->prepare('SELECT password FROM employees WHERE username = ?');
    $stmt->execute([$cred['username']]);
    $row = $stmt->fetch();
    $verifyResults[] = [
        'username' => $cred['username'],
        'password' => $cred['password'],
        'ok'       => $row && password_verify($cred['password'], $row['password']),
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Fritz Chicken — Setup Fix</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Poppins',sans-serif;background:#0F0F11;color:#F5F5F5;
         display:flex;align-items:center;justify-content:center;min-height:100vh;padding:24px;}
    .card{background:#1E1E22;border:1px solid rgba(255,255,255,.08);border-radius:20px;
          padding:40px;max-width:560px;width:100%;box-shadow:0 32px 80px rgba(0,0,0,.5);}
    .icon{font-size:3rem;text-align:center;display:block;margin-bottom:10px;}
    h1{text-align:center;font-size:1.4rem;font-weight:800;margin-bottom:6px;}
    h1 span{color:#F97316;}
    .sub{text-align:center;color:#9CA3AF;font-size:.82rem;margin-bottom:28px;}
    .result-row{display:flex;align-items:center;gap:12px;background:#252529;
                border-radius:10px;padding:12px 16px;margin-bottom:8px;}
    .check{font-size:1.2rem;}
    .uname{font-weight:700;flex:1;}
    .pwd{color:#9CA3AF;font-size:.8rem;}
    .badge{padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:700;}
    .badge.ok{background:rgba(34,197,94,.15);color:#86EFAC;border:1px solid rgba(34,197,94,.25);}
    .badge.fail{background:rgba(239,68,68,.15);color:#FCA5A5;border:1px solid rgba(239,68,68,.25);}
    .warn-box{background:rgba(249,115,22,.08);border:1px solid rgba(249,115,22,.3);
              border-radius:10px;padding:14px 16px;margin-top:20px;font-size:.82rem;color:#FED7AA;}
    .warn-box strong{display:block;margin-bottom:4px;font-size:.85rem;}
    .btn{display:block;width:100%;margin-top:22px;padding:14px;
         background:linear-gradient(135deg,#F97316,#C2540A);color:#fff;
         border:none;border-radius:12px;font:inherit;font-size:1rem;font-weight:700;
         cursor:pointer;text-align:center;text-decoration:none;
         box-shadow:0 6px 24px rgba(249,115,22,.4);}
    .btn:hover{opacity:.9;}
  </style>
</head>
<body>
<div class="card">
  <span class="icon">🔧</span>
  <h1>Fritz <span>Chicken</span> — Setup Fix</h1>
  <p class="sub">Regenerating employee password hashes…</p>

  <?php foreach ($verifyResults as $r): ?>
  <div class="result-row">
    <span class="check"><?= $r['ok'] ? '✅' : '❌' ?></span>
    <span class="uname"><?= htmlspecialchars($r['username']) ?></span>
    <span class="pwd">password: <strong><?= htmlspecialchars($r['password']) ?></strong></span>
    <span class="badge <?= $r['ok'] ? 'ok' : 'fail' ?>"><?= $r['ok'] ? 'OK' : 'FAILED' ?></span>
  </div>
  <?php endforeach; ?>

  <?php if (!empty($errors)): ?>
  <div class="warn-box">
    <strong>⚠️ Issues found:</strong>
    <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
  </div>
  <?php endif; ?>

  <div class="warn-box" style="margin-top:16px;">
    <strong>🔐 Login Credentials</strong>
    admin1 → <strong>admin123</strong><br>
    cashier1 → <strong>password123</strong><br>
    cashier2 → <strong>password123</strong>
  </div>

  <a href="login.php" class="btn">✓ Done — Go to Login Page</a>
</div>
</body>
</html>
