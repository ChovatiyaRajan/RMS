<?php
require '../../config/db.php';
require '../../includes/header.php';

// Fetch orders with menu items and totals
$sql = "SELECT 
            o.id,
            o.table_number,
            o.status,
            o.created_at,
            GROUP_CONCAT(CONCAT(m.name, ' x', oi.quantity) SEPARATOR ', ') AS items,
            COALESCE(SUM(oi.quantity * m.price), 0) AS total_amount
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN menu_items m ON oi.menu_id = m.id
        GROUP BY o.id, o.table_number, o.status, o.created_at
        ORDER BY o.id DESC";

$orders = $conn->query($sql);
if (!$orders) {
    die("SQL Error: " . $conn->error);
}
?>

<h3 class="mb-3">All Orders</h3>
<table class="table table-bordered">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Table</th>
      <th>Items</th>
      <th>Total (₹)</th>
      <th>Status</th>
      <th>Date</th>
    </tr>
  </thead>
  <tbody>
    <?php if ($orders->num_rows > 0): ?>
      <?php while ($row = $orders->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td>Table <?= htmlspecialchars($row['table_number']) ?></td>
        <td><?= $row['items'] ?? '-' ?></td>
        <td><?= number_format($row['total_amount'], 2) ?></td>
        <td>
            <span class="badge bg-<?= $row['status'] === 'pending' ? 'warning' : ($row['status'] === 'completed' ? 'success' : 'secondary') ?>">
                <?= ucfirst($row['status']) ?>
            </span>
        </td>
        <td><?= !empty($row['created_at']) ? date('d M, Y h:i A', strtotime($row['created_at'])) : '-' ?></td>
      </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr>
        <td colspan="6" class="text-center">No orders found</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

<a href="/restaurant-management/waiter/dashboard.php" class="btn btn-primary mb-3">Return to Dashboard</a>

<?php require '../../includes/footer.php'; ?>
