<?php
session_start();
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
  header("Location: ../login.php");
  exit;
}
$base = '..';
$page_title = 'Checkout';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
if ($cart) {
  $ids = implode(',', array_keys($cart));
  $res = $conn->query("SELECT * FROM products WHERE product_id IN ($ids)");
  while ($row = $res->fetch_assoc()) {
    $total += $row['price'] * $cart[$row['product_id']];
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $cart) {
  $uid = $_SESSION['user_id'];
  $conn->query("INSERT INTO orders (user_id, status, total_amount) VALUES ($uid, 'paid', $total)");
  $order_id = $conn->insert_id;

  foreach ($cart as $pid => $qty) {
    $p = $conn->query("SELECT price FROM products WHERE product_id=$pid")->fetch_assoc();
    $price = $p['price'];
    $conn->query("INSERT INTO order_items (order_id, product_id, quantity, unit_price)
                  VALUES ($order_id, $pid, $qty, $price)");
    $conn->query("UPDATE products SET quantity = quantity - $qty WHERE product_id=$pid");
  }

  unset($_SESSION['cart']);
  $success = true;
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container">
  <h2 class="section-title">Checkout</h2>

  <?php if (!empty($success)): ?>
    <div class="note">✅ Thank you! Your order has been placed successfully.</div>
    <p><a href="order_history.php">View your order history</a></p>
  <?php elseif (empty($cart)): ?>
    <p>Your cart is empty. <a href="shop.php">Go back to shopping</a>.</p>
  <?php else: ?>
    <div class="card">
      <div class="card-body">
        <p>Total Amount: <strong>$<?php echo number_format($total, 2); ?></strong></p>
        <p>Please confirm your order.</p>
        <form method="post">
          <button type="submit" class="btn">Confirm Order</button>
        </form>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
