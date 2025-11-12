<?php
session_start();
require_once __DIR__ . '/../config.php';
$base = '..';
$page_title = 'Manage Products';

// Only admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

$msg = '';

// Add product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
  $name = trim($_POST['name']);
  $desc = trim($_POST['description']);
  $price = (float)$_POST['price'];
  $qty = (int)$_POST['quantity'];
  $cat = (int)$_POST['category_id'];
  $img = trim($_POST['image']);

  if ($name !== '' && $price >= 0) {
    $stmt = $conn->prepare("INSERT INTO products (category_id, name, description, image, price, quantity, is_active)
                            VALUES (?, ?, ?, ?, ?, ?, 1)");
    $stmt->bind_param("isssdi", $cat, $name, $desc, $img, $price, $qty);
    if ($stmt->execute()) $msg = "✅ Product added successfully.";
    else $msg = "⚠️ Error adding product.";
    $stmt->close();
  }
}

// Delete product
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  $msg = "🗑 Product deleted.";
}

// Load products and categories
$cats = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$products = $conn->query("SELECT p.*, c.name AS category_name 
                          FROM products p 
                          JOIN categories c ON c.category_id = p.category_id
                          ORDER BY p.product_id DESC")->fetch_all(MYSQLI_ASSOC);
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
  <h2>Manage Products</h2>
  <?php if ($msg): ?><div class="note"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

  <h3>Add New Product</h3>
  <form method="post">
    <div class="form-group">
      <label>Name</label>
      <input name="name" required>

      <label>Description</label>
      <textarea name="description" rows="2"></textarea>

      <label>Category</label>
      <select name="category_id">
        <?php foreach ($cats as $c): ?>
          <option value="<?php echo $c['category_id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
        <?php endforeach; ?>
      </select>

      <label>Image Filename</label>
      <input name="image" placeholder="e.g. product1.jpg">

      <label>Price ($)</label>
      <input type="number" name="price" step="0.01" required>

      <label>Quantity</label>
      <input type="number" name="quantity" required>

      <button type="submit" name="add">Add Product</button>
    </div>
  </form>

  <h3>All Products</h3>
  <table>
    <tr>
      <th>ID</th>
      <th>Image</th>
      <th>Name</th>
      <th>Category</th>
      <th>Price</th>
      <th>Qty</th>
      <th>Active</th>
      <th>Actions</th>
    </tr>
    <?php foreach ($products as $p): 
      $img = $p['image'] ? $base.'/assets/images/'.basename($p['image']) : $base.'/assets/images/placeholder.jpg';
    ?>
    <tr>
      <td><?php echo $p['product_id']; ?></td>
      <td><img src="<?php echo $img; ?>" alt="" style="width:60px;height:40px;border-radius:4px;"></td>
      <td><?php echo htmlspecialchars($p['name']); ?></td>
      <td><?php echo htmlspecialchars($p['category_name']); ?></td>
      <td>$<?php echo number_format($p['price'],2); ?></td>
      <td><?php echo $p['quantity']; ?></td>
      <td><?php echo $p['is_active'] ? 'Yes' : 'No'; ?></td>
      <td>
        <a href="edit_product.php?id=<?php echo $p['product_id']; ?>">Edit</a> |
        <a href="?delete=<?php echo $p['product_id']; ?>" class="confirm-delete">Delete</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<script src="<?php echo $base; ?>/assets/js/admin.js"></script>
</body>
</html>
