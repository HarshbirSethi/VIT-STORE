<?php $role = $_SESSION['role'] ?? null; if (!isset($base)) { $base = ''; } ?>
<nav class="nav">
  <a class="brand" href="<?php echo $base; ?>/customer/shop.php">
    <img src="<?php echo $base; ?>/assets/images/logo.png" alt="VIT"> VIT Store
  </a>
  <div class="links">
    <a href="<?php echo $base; ?>/customer/shop.php">Shop</a>
    <?php if ($role === 'admin'): ?><a href="<?php echo $base; ?>/admin/dashboard.php">Admin</a><?php endif; ?>
    <?php if ($role): ?>
      <a href="<?php echo $base; ?>/logout.php">Logout</a>
    <?php else: ?>
      <a href="<?php echo $base; ?>/login.php">Login</a>
      <a href="<?php echo $base; ?>/register.php">Register</a>
    <?php endif; ?>
  </div>
</nav>
