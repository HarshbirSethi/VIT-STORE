<?php
session_start();
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
  header("Location: ../login.php");
  exit;
}

$base = '..';
$page_title = 'Your Cart';

// ---------------------
// ADD TO CART LOGIC
// ---------------------
if (isset($_POST['add_to_cart'])) {
  $pid = (int)$_POST['product_id'];
  $qty = (int)$_POST['quantity'];

  if ($qty < 1) $qty = 1;

  // If cart doesn't exist, create it
  if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
  }

  // If already added, increase qty
  if (isset($_SESSION['cart'][$pid])) {
    $_SESSION['cart'][$pid] += $qty;
  } else {
    $_SESSION['cart'][$pid] = $qty;
  }

  header("Location: cart.php");
  exit;
}

// ---------------------
// REMOVE ITEM
// ---------------------
if (isset($_GET['remove'])) {
  $rid = (int)$_GET['remove'];
  unset($_SESSION['cart'][$rid]);
  header("Location: cart.php");
  exit;
}

// ---------------------
// BUILD CART VIEW
// ---------------------
$cart = $_SESSION['cart'] ?? [];
$total = 0;
$items = [];

if ($cart) {
  $ids = implode(',', array_keys($cart));
  $res = $conn->query("SELECT * FROM products WHERE product_id IN ($ids)");
  while ($row = $res->fetch_assoc()) {
    $row['cart_qty'] = $cart[$row['product_id']];
    $row['subtotal'] = $row['cart_qty'] * $row['price'];
    $items[] = $row;
    $total += $row['subtotal'];
  }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container">
  <h2 class="section-title">Shopping Cart</h2>

  <?php if (empty($items)): ?>
    <p>Your cart is empty. <a href="shop.php">Continue shopping</a>.</p>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($items as $p): 
        $img = $p['image'] ? $base.'/assets/images/'.basename($p['image']) : $base.'/assets/images/placeholder.png';
      ?>
      <div class="card">
        <img class="card-img" src="<?php echo $img; ?>" alt="">
        <div class="card-body">
          <h3><?php echo htmlspecialchars($p['name']); ?></h3>
          <div class="meta">
            <span>$<?php echo number_format($p['price'], 2); ?></span>
            <span>Qty: <?php echo $p['cart_qty']; ?></span>
          </div>
          <div class="meta">
            <strong>Subtotal: $<?php echo number_format($p['subtotal'], 2); ?></strong>
          </div>
          <a href="?remove=<?php echo $p['product_id']; ?>" class="btn-ghost" style="display:inline-block;margin-top:6px;">Remove</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div style="margin-top:20px;text-align:right">
      <h3>Total: $<?php echo number_format($total, 2); ?></h3>
      <a href="checkout.php" class="btn">Proceed to Checkout</a>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
