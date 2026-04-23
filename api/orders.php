<?php
/**
 * api/orders.php — Fritz Chicken POS
 * GET ?id=X  → single order with items
 * GET        → paginated orders list with cashier names
 */
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['employee_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/../db.php';
$pdo = get_db();

// Single order detail
if (isset($_GET['id'])) {
    $id   = intval($_GET['id']);
    $stmt = $pdo->prepare(
        'SELECT o.order_id, o.total_amount, o.payment_amount, o.change_amount,
                o.order_date, o.status,
                CONCAT(e.first_name, \' \', e.last_name) AS cashier_name
           FROM orders o
           JOIN employees e ON e.employee_id = o.employee_id
          WHERE o.order_id = ?'
    );
    $stmt->execute([$id]);
    $order = $stmt->fetch();

    if (!$order) {
        echo json_encode(['success' => false, 'error' => 'Order not found.']);
        exit;
    }

    // Items
    $iStmt = $pdo->prepare(
        'SELECT oi.orderitem_id, p.product_name, oi.quantity,
                oi.unit_price, oi.total_price
           FROM order_items oi
           JOIN products p ON p.product_id = oi.product_id
          WHERE oi.order_id = ?'
    );
    $iStmt->execute([$id]);
    $order['items'] = $iStmt->fetchAll();

    echo json_encode(['success' => true, 'order' => $order]);
    exit;
}

// List of orders
$page     = max(1, intval($_GET['page'] ?? 1));
$per_page = 20;
$offset   = ($page - 1) * $per_page;

$countStmt = $pdo->query('SELECT COUNT(*) FROM orders');
$total     = (int) $countStmt->fetchColumn();

$stmt = $pdo->prepare(
    'SELECT o.order_id, o.total_amount, o.payment_amount, o.change_amount,
            o.order_date, o.status,
            CONCAT(e.first_name, \' \', e.last_name) AS cashier_name
       FROM orders o
       JOIN employees e ON e.employee_id = o.employee_id
      ORDER BY o.order_id DESC
      LIMIT ? OFFSET ?'
);
$stmt->execute([$per_page, $offset]);
$orders = $stmt->fetchAll();

// For each order, fetch a short items summary
$sumStmt = $pdo->prepare(
    'SELECT GROUP_CONCAT(CONCAT(p.product_name, " x", oi.quantity) SEPARATOR ", ") AS summary
       FROM order_items oi
       JOIN products p ON p.product_id = oi.product_id
      WHERE oi.order_id = ?'
);
foreach ($orders as &$o) {
    $sumStmt->execute([$o['order_id']]);
    $o['items_summary'] = $sumStmt->fetchColumn() ?: '—';
}
unset($o);

echo json_encode([
    'success'  => true,
    'total'    => $total,
    'page'     => $page,
    'per_page' => $per_page,
    'orders'   => $orders,
]);
