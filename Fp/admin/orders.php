<?php
include '../Backend/db.php';

// Approve or reject order
if (isset($_POST['action']) && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    $action = $_POST['action'] === 'approve' ? 'approved' : 'rejected';
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param('si', $action, $order_id);
    $stmt->execute();
    $stmt->close();
    header('Location: orders.php');
    exit;
}

// Fetch all orders
$result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = [];
while ($row = $result->fetch_assoc()) {
    $row['items'] = json_decode($row['items'], true);
    if (!isset($row['status'])) $row['status'] = 'processing';
    $orders[] = $row;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Orders Panel</title>
    <link rel="stylesheet" href="admin_style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        .btn { padding: 6px 16px; border: none; border-radius: 4px; cursor: pointer; }
        .approve { background: #28a745; color: #fff; }
        .reject { background: #dc3545; color: #fff; }
        .admin-nav { margin-bottom: 16px; }
        .admin-nav a { margin-right: 16px; text-decoration: none; color: #007bff; }
        .admin-orders-actions { display: flex; gap: 8px; }
    </style>
</head>
<body>
    <div class="admin-nav">
        <a href="orders.php">Orders Table</a>
        <!-- Add more admin links here if needed -->
    </div>
    <h2>Orders Management</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>Payment</th>
                <th>Total</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order['id'] ?></td>
                <td><?= htmlspecialchars($order['name']) ?></td>
                <td><?= htmlspecialchars($order['address']) ?></td>
                <td><?= htmlspecialchars($order['payment']) ?></td>
                <td>₹<?= number_format($order['total'], 2) ?></td>
                <td><?= isset($order['status']) ? htmlspecialchars($order['status']) : 'processing' ?></td>
                <td>
                    <div class="admin-orders-actions">
                    <?php if (isset($order['status']) && $order['status'] === 'processing'): ?>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <button type="submit" name="action" value="approve" class="btn approve">Approve</button>
                        </form>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <button type="submit" name="action" value="reject" class="btn reject">Reject</button>
                        </form>
                    <?php else: ?>
                        <span><?= isset($order['status']) ? htmlspecialchars($order['status']) : 'processing' ?></span>
                    <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
