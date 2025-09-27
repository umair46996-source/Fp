<?php
include 'db.php'; // adjust path if needed

// Get POST data
$name = $_POST['name'];
$address = $_POST['address'];
$payment = $_POST['payment'];
$upi_id = isset($_POST['upiId']) ? $_POST['upiId'] : null;
$items = $_POST['items']; // JSON string
$total = $_POST['total'];

$stmt = $conn->prepare("INSERT INTO orders (name, address, payment, upi_id, items, total) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssd", $name, $address, $payment, $upi_id, $items, $total);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'order_id' => $stmt->insert_id]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}
$stmt->close();
$conn->close();
?>
