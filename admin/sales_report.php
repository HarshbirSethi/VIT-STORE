<?php
session_start();
require_once __DIR__ . '/../config.php';
$base = '..';
$page_title = 'Sales Report';

// Only allow admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

// total sales + per-category sales
$totalSales = $conn->query("SELECT IFNULL(SUM(total_amount),0) AS s FROM orders WHERE status IN ('paid','shipped')")->fetch_assoc()['s'] ?? 0;
$byCat = $conn->query("SELECT c.name, SUM(oi.quantity) AS qty, SUM(oi.subtotal) AS total
                       FROM order_items oi
                       JOIN products p ON oi.product_id = p.product_id
                       JOIN categories c ON p.category_id = c.category_id
                       GROUP BY c.name
                       ORDER BY total DESC")->fetch_all(MYSQLI_ASSOC);
$byDate = $conn->query("SELECT DATE(order_date) AS day, SUM(total_amount) AS total
                        FROM orders WHERE status IN ('paid','shipped')
                        GROUP BY DATE(order_date)
                        ORDER BY day DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo $page_title; ?></title>
  <link rel="stylesheet" href="<?php echo $base; ?>/assets/css/admin.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="admin-nav">
  <span class="admin-brand">
    <img src="<?php echo $base; ?>/assets/images/logo.png" alt="VIT" />
    VIT Store Admin Dashboard
  </span>
  <div>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_products.php">Products</a>
    <a href="manage_categories.php">Categories</a>
    <a href="sales_report.php">Reports</a>
    <a href="<?php echo $base; ?>/logout.php">Logout</a>
  </div>
</div>

<div class="admin-container">
  <h2>Sales Report</h2>

  <div class="card-grid">
    <div class="card-box">
      <h3>$<?php echo number_format($totalSales, 2); ?></h3>
      <p>Total Sales</p>
    </div>
    <div class="card-box">
      <h3><?php echo count($byCat); ?></h3>
      <p>Active Categories</p>
    </div>
  </div>

  <h2>Sales by Category</h2>
  <table>
    <tr><th>Category</th><th>Quantity Sold</th><th>Total Revenue</th></tr>
    <?php foreach ($byCat as $c): ?>
      <tr>
        <td><?php echo htmlspecialchars($c['name']); ?></td>
        <td><?php echo (int)$c['qty']; ?></td>
        <td>$<?php echo number_format($c['total'], 2); ?></td>
      </tr>
    <?php endforeach; ?>
  </table>

  <h2>Recent 10 Days Sales</h2>
  <canvas id="salesChart" height="100"></canvas>
</div>

<script>
const ctx = document.getElementById('salesChart').getContext('2d');
const labels = <?php echo json_encode(array_column($byDate, 'day')); ?>;
const data = <?php echo json_encode(array_column($byDate, 'total')); ?>;
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: labels.reverse(),
    datasets: [{
      label: 'Daily Sales ($)',
      data: data.reverse(),
      backgroundColor: '#007bff'
    }]
  },
  options: {
    scales: { y: { beginAtZero: true } },
    plugins: { legend: { display: false } }
  }
});
</script>

<script src="<?php echo $base; ?>/assets/js/admin.js"></script>
</body>
</html>
