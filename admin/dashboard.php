<?php
session_start();
require_once __DIR__ . '/../config.php';
$base = '..';
$page_title = 'Admin Dashboard';

// redirect non-admins
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

// --- quick stats ---
$totalProducts = $conn->query("SELECT COUNT(*) AS c FROM products")->fetch_assoc()['c'] ?? 0;
$totalCategories = $conn->query("SELECT COUNT(*) AS c FROM categories")->fetch_assoc()['c'] ?? 0;
$totalUsers = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='customer'")->fetch_assoc()['c'] ?? 0;
$totalOrders = $conn->query("SELECT COUNT(*) AS c FROM orders")->fetch_assoc()['c'] ?? 0;
$totalSales = $conn->query("SELECT IFNULL(SUM(total_amount),0) AS s FROM orders WHERE status IN ('paid','shipped')")->fetch_assoc()['s'] ?? 0;

// recent 5 orders
$recent = $conn->query("SELECT o.order_id, u.full_name, o.total_amount, o.status, o.order_date 
                        FROM orders o 
                        JOIN users u ON u.user_id=o.user_id
                        ORDER BY o.order_date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo $page_title; ?></title>
  <link rel="stylesheet" href="<?php echo $base; ?>/assets/css/admin.css">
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
  <h2>Welcome, Admin!</h2>
  <p>Here’s an overview of your store activity.</p>

  <div class="card-grid">
    <div class="card-box">
      <h3><?php echo $totalProducts; ?></h3>
      <p>Products</p>
    </div>
    <div class="card-box">
      <h3><?php echo $totalCategories; ?></h3>
      <p>Categories</p>
    </div>
    <div class="card-box">
      <h3><?php echo $totalUsers; ?></h3>
      <p>Customers</p>
    </div>
    <div class="card-box">
      <h3><?php echo $totalOrders; ?></h3>
      <p>Orders</p>
    </div>
    <div class="card-box">
      <h3>$<?php echo number_format($totalSales, 2); ?></h3>
      <p>Total Sales</p>
    </div>
  </div>

  <h2>Recent Orders</h2>
  <table>
    <tr>
      <th>Order ID</th>
      <th>Customer</th>
      <th>Date</th>
      <th>Status</th>
      <th>Total</th>
    </tr>
    <?php while($r = $recent->fetch_assoc()): ?>
      <tr>
        <td><?php echo $r['order_id']; ?></td>
        <td><?php echo htmlspecialchars($r['full_name']); ?></td>
        <td><?php echo $r['order_date']; ?></td>
        <td>
          <span style="color:
            <?php 
              echo ($r['status']=='paid' || $r['status']=='shipped') ? 'green' :
                   (($r['status']=='cancelled' || $r['status']=='refunded') ? 'red' : '#333');
            ?>">
            <?php echo ucfirst($r['status']); ?>
          </span>
        </td>
        <td>$<?php echo number_format($r['total_amount'], 2); ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<script src="<?php echo $base; ?>/assets/js/admin.js"></script>
</body>
</html>
