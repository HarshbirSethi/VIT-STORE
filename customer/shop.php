<?php
session_start();
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') { header("Location: ../login.php"); exit; }
$base = '..'; $page_title = 'Shop';
$res = $conn->query("SELECT p.product_id, p.name, p.description, p.price, p.image, c.name AS category
                     FROM products p JOIN categories c ON c.category_id=p.category_id
                     WHERE p.is_active=1 ORDER BY p.product_id DESC");
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="container">
  <h2 class="section-title">All products</h2>
  <div class="grid">
    <?php foreach($rows as $p): 
          $img = $p['image'] ? $base.'/assets/images/'.basename($p['image']) : $base.'/assets/images/placeholder.png'; ?>
      <div class="card">
        <img class="card-img" src="<?php echo $img; ?>" alt="">
        <div class="card-body">
          <h3><?php echo htmlspecialchars($p['name']); ?></h3>
          <span class="badge"><?php echo htmlspecialchars($p['category']); ?></span>
          <p style="color:#b7c6e2;margin:8px 0 0;"><?php echo htmlspecialchars($p['description']); ?></p>
          <div class="meta">
            <span>$<?php echo number_format((float)$p['price'],2); ?></span>
            <a class="btn-ghost" href="cart.php">View cart</a>
          </div>
          <div class="actions">
            <form method="post" action="cart.php">
              <input type="hidden" name="product_id" value="<?php echo (int)$p['product_id']; ?>">
              <input type="hidden" name="quantity" value="1">
              <button class="btn" type="submit" name="add_to_cart">Add to cart</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
