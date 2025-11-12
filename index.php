<?php
session_start();
require_once __DIR__ . '/config.php';
$base = '';
$page_title = 'VIT Store';

// pull 6 featured products (latest or by price desc)
$res = $conn->query("SELECT p.product_id, p.name, p.description, p.price, p.image, c.name AS category
                     FROM products p JOIN categories c ON c.category_id=p.category_id
                     WHERE p.is_active=1
                     ORDER BY p.product_id DESC LIMIT 6");
$featured = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<section class="hero container">
  <div>
    <h1>Built for college life.<br>Affordable. Reliable.</h1>
    <p>Grab student-friendly gear for lectures, labs, and late-night study sprints.</p>
    <a class="btn" href="customer/shop.php">Browse student picks</a>
    <p style="margin-top:10px;color:#8fa0bf">Learning refs:
      <a href="https://www.w3schools.com" target="_blank">W3Schools</a> •
      <a href="https://developer.mozilla.org/en-US/docs/Learn" target="_blank">MDN Web Docs</a>
    </p>
  </div>
  <div class="hero-card">
    <img src="assets/images/hero1.jpg" alt="Students">
  </div>
</section>

<div class="container">
  <h3 class="section-title">Featured student products</h3>

  <div class="chips" id="chipRow">
    <button class="chip active" data-cat="all">All</button>
    <?php
      $cats = $conn->query("SELECT name FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
      foreach($cats as $c){ echo '<button class="chip" data-cat="'.htmlspecialchars($c['name']).'">'.htmlspecialchars($c['name']).'</button>'; }
    ?>
  </div>

  <div class="grid" id="productGrid">
    <?php foreach ($featured as $p): 
          $img = $p['image'] ? 'assets/images/'.basename($p['image']) : 'assets/images/placeholder.jpg'; ?>
      <div class="card" data-cat="<?php echo htmlspecialchars($p['category']); ?>">
        <img class="card-img" src="<?php echo $img; ?>" alt="">
        <div class="card-body">
          <h3><?php echo htmlspecialchars($p['name']); ?></h3>
          <span class="badge"><?php echo htmlspecialchars($p['category']); ?></span>
          <p style="color:#b7c6e2;margin:8px 0 0;"><?php echo htmlspecialchars($p['description']); ?></p>
          <div class="meta">
            <span>$<?php echo number_format((float)$p['price'],2); ?></span>
            <a class="btn-ghost" href="customer/shop.php">Details</a>
          </div>
          <div class="actions">
            <form method="post" action="customer/cart.php">
              <input type="hidden" name="product_id" value="<?php echo (int)$p['product_id']; ?>">
              <input type="hidden" name="quantity" value="1">
              <button class="btn" type="submit" name="add_to_cart">Add to cart</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <h3 class="section-title">Lookbook</h3>
  <div class="slider" data-slides='["assets/images/look1.jpg","assets/images/look2.jpg","assets/images/look3.jpg"]'>
    <img id="slideImg" src="assets/images/look1.jpg" alt="Lookbook">
    <div class="slider-controls">
      <button id="prevBtn">Prev</button>
      <button id="nextBtn">Next</button>
    </div>
    <div style="margin-top:6px;color:#8fa0bf;font-size:12px">Slider is client-side only (no server).</div>
  </div>

  <h3 class="section-title">About VIT Store</h3>
  <div class="card">
    <div class="card-body" style="color:#b7c6e2">
      The idea for VIT Store started in 2025 when a group of students noticed how hard it was to find affordable, durable gear on campus.
      What began as a small pop-up grew into a trusted space for study-ready essentials.
      The mission: reliable gear, fair prices, and student-first service.
    </div>
  </div>

  <h3 class="section-title">Contact us</h3>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <div class="card"><div class="card-body">
      <form class="form">
        <input placeholder="Your name" required>
        <input type="email" placeholder="you@example.com" required>
        <input placeholder="+61 4xx xxx xxx">
        <select><option>Support</option><option>Sales</option><option>Other</option></select>
        <textarea rows="4" placeholder="How can we help?"></textarea>
        <button class="btn" type="button">Send</button>
      </form>
    </div></div>
    <div class="card"><div class="card-body" style="color:#b7c6e2">
      <ul>
        <li>Student-focused: practical gear for study and daily use.</li>
        <li>Responsive, accessible design with clear navigation and filters.</li>
        <li>This demo ties into the dynamic shop pages built in PHP/MySQLi.</li>
      </ul>
    </div></div>
  </div>
</div>

<div class="footer">© <?php echo date('Y'); ?> VIT Store</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
