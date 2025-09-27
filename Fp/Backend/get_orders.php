<?php
include 'db.php';
header('Content-Type: application/json');

$result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = [];
while ($row = $result->fetch_assoc()) {
    $row['items'] = json_decode($row['items'], true);
    if (!isset($row['status'])) $row['status'] = 'processing';
    if (!isset($row['createdAt'])) $row['createdAt'] = $row['created_at'] ?? date('Y-m-d H:i:s');
    $orders[] = $row;
}
$conn->close();
echo json_encode(['success' => true, 'orders' => $orders]);
?>
