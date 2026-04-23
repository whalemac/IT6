<?php
/**
 * api/products.php — Fritz Chicken POS
 * GET: returns all active products grouped by category
 */
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['employee_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/../db.php';

$pdo  = get_db();
$stmt = $pdo->query(
    'SELECT product_id, product_name, category, selling_price, unit
       FROM products
      WHERE is_active = 1
      ORDER BY category, product_name'
);
$products = $stmt->fetchAll();

echo json_encode(['success' => true, 'products' => $products]);
