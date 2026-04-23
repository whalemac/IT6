<?php
/**
 * api/auth.php — Fritz Chicken POS
 * POST: {username, password} → authenticate employee
 */
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$data     = json_decode(file_get_contents('php://input'), true);
$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

if ($username === '' || $password === '') {
    echo json_encode(['success' => false, 'error' => 'Username and password are required.']);
    exit;
}

$pdo  = get_db();
$stmt = $pdo->prepare(
    'SELECT employee_id, first_name, last_name, password, role
       FROM employees
      WHERE username = ?
      LIMIT 1'
);
$stmt->execute([$username]);
$emp = $stmt->fetch();

if (!$emp || !password_verify($password, $emp['password'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid username or password.']);
    exit;
}

// Store session
$_SESSION['employee_id'] = $emp['employee_id'];
$_SESSION['full_name']   = $emp['first_name'] . ' ' . $emp['last_name'];
$_SESSION['role']        = $emp['role'];

echo json_encode([
    'success'     => true,
    'employee_id' => $emp['employee_id'],
    'name'        => $emp['first_name'] . ' ' . $emp['last_name'],
    'role'        => $emp['role'],
]);
