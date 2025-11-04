<?php
session_start();
require_once '../config/db_connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$items = json_decode($_POST['items'] ?? '[]', true);
$total = $_POST['total'] ?? 0;

if (empty($items) || $total <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid order data']);
    exit;
}

try {
    $conn->beginTransaction();
    
  
    $order_number = 'ETV-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT) . '-' . date('YmdHis');
    
    
    $stmt = $conn->prepare("INSERT INTO orders (order_number, total_amount, cashier_id) VALUES (?, ?, ?)");
    $stmt->execute([$order_number, $total, $_SESSION['user_id']]);
    $order_id = $conn->lastInsertId();
    
    
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
    
    foreach ($items as $item) {
        $subtotal = $item['price'] * $item['quantity'];
        $stmt->execute([$order_id, $item['id'], $item['name'], $item['quantity'], $item['price'], $subtotal]);
    }
    
    $conn->commit();
    echo json_encode(['success' => true, 'order_number' => $order_number, 'order_id' => $order_id]);
    
} catch(PDOException $e) {
    $conn->rollBack();
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

