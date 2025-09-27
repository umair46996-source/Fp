<?php
include 'db.php';
header('Content-Type: application/json');

$orderId = isset($_POST['order_id']) ? $_POST['order_id'] : null;
$status = isset($_POST['status']) ? $_POST['status'] : null;

if (!$orderId || !$status) {
    echo json_encode(['success' => false, 'error' => 'Missing order_id or status']);
    exit;
}

$stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
$stmt->bind_param('si', $status, $orderId);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
