<?php
/**
 * api/place_order.php — Fritz Chicken POS
 * POST: {employee_id, items:[{product_id, quantity, unit_price}], payment_amount}
 * Inserts orders + order_items. DB triggers handle total_price, total_amount, inventory.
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

$data           = json_decode(file_get_contents('php://input'), true);
$employee_id    = intval($data['employee_id'] ?? $_SESSION['employee_id']);
$items          = $data['items'] ?? [];
$payment_amount = floatval($data['payment_amount'] ?? 0);

if (empty($items)) {
    echo json_encode(['success' => false, 'error' => 'No items in order.']);
    exit;
}
if ($payment_amount <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid payment amount.']);
    exit;
}

$pdo = get_db();

try {
    $pdo->beginTransaction();

    // 1. Create the order row (total_amount will be updated by trigger)
    $stmt = $pdo->prepare(
        'INSERT INTO orders (employee_id, total_amount, payment_amount, change_amount, status)
         VALUES (?, 0.00, ?, 0.00, \'completed\')'
    );
    $stmt->execute([$employee_id, $payment_amount]);
    $order_id = (int) $pdo->lastInsertId();

    // 2. Insert each order_item — triggers fire on each insert
    $itemStmt = $pdo->prepare(
        'INSERT INTO order_items (order_id, product_id, quantity, unit_price)
         VALUES (?, ?, ?, ?)'
    );
    foreach ($items as $item) {
        $itemStmt->execute([
            $order_id,
            intval($item['product_id']),
            intval($item['quantity']),
            floatval($item['unit_price']),
        ]);
    }

    // 3. Fetch the DB-computed total_amount (set by trigger)
    $totStmt = $pdo->prepare('SELECT total_amount FROM orders WHERE order_id = ?');
    $totStmt->execute([$order_id]);
    $total_amount = floatval($totStmt->fetchColumn());

    // 4. Compute and save change_amount
    $change_amount = max(0, $payment_amount - $total_amount);
    $pdo->prepare('UPDATE orders SET change_amount = ? WHERE order_id = ?')
        ->execute([$change_amount, $order_id]);

    $pdo->commit();

    echo json_encode([
        'success'        => true,
        'order_id'       => $order_id,
        'total_amount'   => $total_amount,
        'payment_amount' => $payment_amount,
        'change_amount'  => $change_amount,
    ]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
