<?php
/**
 * api/manage_products.php — Fritz Chicken POS
 * Admin-only CRUD for products table.
 * GET               → list all products
 * POST {action:add}    → insert product + inventory row
 * POST {action:update} → update product fields
 * POST {action:delete} → set is_active=0 (soft delete)
 */
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['employee_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Access denied. Admin only.']);
    exit;
}

require_once __DIR__ . '/../db.php';
$pdo = get_db();

/* ── GET: list all products ──────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->query(
        'SELECT p.product_id, p.product_name, p.category, p.selling_price,
                p.unit, p.is_active,
                COALESCE(i.current_stock, 0) AS current_stock
           FROM products p
      LEFT JOIN inventory i ON i.product_id = p.product_id
          ORDER BY p.category, p.product_name'
    );
    echo json_encode(['success' => true, 'products' => $stmt->fetchAll()]);
    exit;
}

/* ── POST: add / update / delete ─────────────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data   = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';

    switch ($action) {

        case 'add':
            $name  = trim($data['product_name']  ?? '');
            $cat   = trim($data['category']       ?? '');
            $price = floatval($data['selling_price'] ?? 0);
            $unit  = trim($data['unit']           ?? 'piece');

            if (!$name || !$cat || $price <= 0) {
                echo json_encode(['success' => false, 'error' => 'Name, category and a valid price are required.']);
                exit;
            }
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                'INSERT INTO products (product_name, category, selling_price, unit, is_active)
                 VALUES (?, ?, ?, ?, 1)'
            );
            $stmt->execute([$name, $cat, $price, $unit]);
            $new_id = (int) $pdo->lastInsertId();
            // Create inventory row
            $pdo->prepare('INSERT INTO inventory (product_id, current_stock, reorder_level) VALUES (?, 100, 10)')
                ->execute([$new_id]);
            $pdo->commit();
            echo json_encode(['success' => true, 'product_id' => $new_id]);
            break;

        case 'update':
            $id    = intval($data['product_id']   ?? 0);
            $name  = trim($data['product_name']   ?? '');
            $cat   = trim($data['category']        ?? '');
            $price = floatval($data['selling_price'] ?? 0);
            $unit  = trim($data['unit']            ?? 'piece');
            $active = intval($data['is_active']    ?? 1);

            if (!$id || !$name || !$cat || $price <= 0) {
                echo json_encode(['success' => false, 'error' => 'Invalid data.']);
                exit;
            }
            $pdo->prepare(
                'UPDATE products SET product_name=?, category=?, selling_price=?, unit=?, is_active=?
                  WHERE product_id=?'
            )->execute([$name, $cat, $price, $unit, $active, $id]);
            echo json_encode(['success' => true]);
            break;

        case 'delete':
            $id = intval($data['product_id'] ?? 0);
            if (!$id) { echo json_encode(['success' => false, 'error' => 'Invalid product ID.']); exit; }
            $pdo->prepare('UPDATE products SET is_active = 0 WHERE product_id = ?')->execute([$id]);
            echo json_encode(['success' => true]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Unknown action.']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'error' => 'Method not allowed']);
