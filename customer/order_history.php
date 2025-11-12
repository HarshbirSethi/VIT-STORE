<?php
session_start();
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
  header("Location: ../login.php");
  exit;
}
$base = '..';
$page_title = 'Order History';

$user_id = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id=$user_id ORDER BY order_date DESC");
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container">
  <h2 class="section-title">Your Orders</h2>

  <?php if ($orders->num_rows === 0): ?>
    <p>You have not placed any orders yet. <a href="shop.php">Start shopping</a>.</p>
  <?php else: ?>
    <?php while ($o = $orders->fetch_assoc()): 
      $items = $conn->query("SELECT oi.*, p.name, p.image 
                             FROM order_items oi 
                             JOIN products p ON p.product_id=oi.product_id 
                             WHERE oi.order_id=".$o['order_id']);
    ?>
    <div class="card">
      <div class="card-body">
        <div class="meta">
          <strong>Order #<?php echo $o['order_id']; ?></strong>
          <span>Date: <?php echo $o['order_date']; ?></span>
          <span>Status: <b><?php echo ucfirst($o['status']); ?></b></span>
        </div>
        <div class="grid">
          <?php while ($i = $items->fetch_assoc()): 
            $img = $i['image'] ? $base.'/assets/images/'.basename($i['image']) : $base.'/assets/images/placeholder.png';
          ?>
          <div class="card">
            <img class="card-img" src="<?php echo $img; ?>" alt="">
            <div class="card-body">
              <h3><?php echo htmlspecialchars($i['name']); ?></h3>
              <div class="meta">
                <span>Qty: <?php echo $i['quantity']; ?></span>
                <span>Price: $<?php echo number_format($i['unit_price'],2); ?></span>
              </div>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
        <p style="text-align:right;margin-top:10px">
          <strong>Total: $<?php echo number_format($o['total_amount'],2); ?></strong>
        </p>
      </div>
    </div>
    <?php endwhile; ?>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
