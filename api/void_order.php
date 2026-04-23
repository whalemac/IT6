<?php
/**
 * api/void_order.php — Fritz Chicken POS
 * POST {order_id} → sets orders.status = 'voided'
 */
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['employee_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../db.php';

$data     = json_decode(file_get_contents('php://input'), true);
$order_id = intval($data['order_id'] ?? 0);

if ($order_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid order ID.']);
    exit;
}

$pdo = get_db();

// Check current status
$checkStmt = $pdo->prepare('SELECT status FROM orders WHERE order_id = ?');
$checkStmt->execute([$order_id]);
$row = $checkStmt->fetch();

if (!$row) {
    echo json_encode(['success' => false, 'error' => 'Order not found.']);
    exit;
}
if ($row['status'] === 'voided') {
    echo json_encode(['success' => false, 'error' => 'Order is already voided.']);
    exit;
}

$updateStmt = $pdo->prepare("UPDATE orders SET status = 'voided' WHERE order_id = ?");
$updateStmt->execute([$order_id]);

echo json_encode(['success' => true, 'order_id' => $order_id, 'status' => 'voided']);
