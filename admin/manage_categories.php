<?php
session_start();
require_once __DIR__ . '/../config.php';
$base = '..';
$page_title = 'Manage Categories';

// Only allow admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

$msg = '';

// Add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
  $name = trim($_POST['name']);
  $desc = trim($_POST['description']);
  if ($name !== '') {
    $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $desc);
    if ($stmt->execute()) $msg = "✅ Category added!";
    else $msg = "⚠️ Error: Possibly duplicate category name.";
    $stmt->close();
  }
}

// Delete category
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $stmt = $conn->prepare("DELETE FROM categories WHERE category_id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  $msg = "🗑 Category deleted.";
}

// Fetch all
$cats = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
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
      <h2>Manage Categories</h2>
      <?php if ($msg): ?><div class="note"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

      <div class="form-group">
        <form method="post">
          <label>Category Name</label>
          <input type="text" name="name" required>
          <label>Description</label>
          <textarea name="description" rows="2"></textarea>
          <button type="submit" name="add">Add Category</button>
        </form>
      </div>

      <table>
        <tr><th>ID</th><th>Name</th><th>Description</th><th>Action</th></tr>
        <?php foreach ($cats as $c): ?>
          <tr>
            <td><?php echo $c['category_id']; ?></td>
            <td><?php echo htmlspecialchars($c['name']); ?></td>
            <td><?php echo htmlspecialchars($c['description']); ?></td>
            <td>
              <a href="?delete=<?php echo $c['category_id']; ?>" class="confirm-delete">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>

    <script src="<?php echo $base; ?>/assets/js/admin.js"></script>
  </body>
</html>
