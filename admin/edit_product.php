<?php
session_start();
require_once __DIR__ . '/../config.php';
$base = '..';
$page_title = 'Edit Product';

// Only admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: manage_products.php"); exit; }

$msg = '';

// Load categories
$cats = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);

// Fetch product
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
  header("Location: manage_products.php");
  exit;
}

// Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $desc = trim($_POST['description']);
  $price = (float)$_POST['price'];
  $qty = (int)$_POST['quantity'];
  $cat = (int)$_POST['category_id'];
  $img = trim($_POST['image']);
  $active = isset($_POST['is_active']) ? 1 : 0;

  $stmt = $conn->prepare("UPDATE products SET category_id=?, name=?, description=?, image=?, price=?, quantity=?, is_active=? WHERE product_id=?");
  $stmt->bind_param("isssdiii", $cat, $name, $desc, $img, $price, $qty, $active, $id);
  if ($stmt->execute()) $msg = "✅ Product updated successfully.";
  else $msg = "⚠️ Update failed.";
  $stmt->close();

  // refresh data
  $stmt = $conn->prepare("SELECT * FROM products WHERE product_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $product = $stmt->get_result()->fetch_assoc();
  $stmt->close();
}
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
  <h2>Edit Product</h2>
  <?php if ($msg): ?><div class="note"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

  <form method="post">
    <div class="form-group">
      <label>Name</label>
      <input name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

      <label>Description</label>
      <textarea name="description" rows="2"><?php echo htmlspecialchars($product['description']); ?></textarea>

      <label>Category</label>
      <select name="category_id">
        <?php foreach ($cats as $c): ?>
          <option value="<?php echo $c['category_id']; ?>" <?php if ($product['category_id']==$c['category_id']) echo 'selected'; ?>>
            <?php echo htmlspecialchars($c['name']); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label>Image Filename</label>
      <input name="image" value="<?php echo htmlspecialchars($product['image']); ?>">

      <label>Price ($)</label>
      <input type="number" name="price" step="0.01" value="<?php echo number_format($product['price'],2,'.',''); ?>" required>

      <label>Quantity</label>
      <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" required>

      <label><input type="checkbox" name="is_active" <?php echo $product['is_active'] ? 'checked' : ''; ?>> Active</label>

      <button type="submit">Save Changes</button>
      <a href="manage_products.php" class="btn" style="background:#6c757d;">Back</a>
    </div>
  </form>
</div>

<script src="<?php echo $base; ?>/assets/js/admin.js"></script>
</body>
</html>
