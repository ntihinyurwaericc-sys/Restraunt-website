<?php
require_once __DIR__ . '/includes/db_connect.php';
$featured = [];
$result = $conn->query("SELECT id, item_name, category, description, price, image FROM menu_items ORDER BY id DESC LIMIT 3");
if ($result) { while ($row = $result->fetch_assoc()) { $featured[] = $row; } }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eric's Kitchen | Home</title><link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main>
  <section class="hero">
    <div class="hero-content">
      <p class="eyebrow">FRESH • LOCAL • DELICIOUS</p>
      <h1>Good food brings<br><span>people together.</span></h1>
      <p>Welcome to Eric's Kitchen, where every meal is prepared with care and served with a smile.</p>
      <a class="btn" href="menu.php">Explore our menu</a>
    </div>
  </section>
  <section class="section intro">
    <p class="eyebrow">WELCOME TO ERIC'S KITCHEN</p>
    <h2>A place for memorable meals</h2>
    <p class="narrow">Enjoy freshly prepared dishes, friendly service and a comfortable atmosphere. Whether you are meeting friends or sharing a family meal, there is always a seat for you.</p>
  </section>
  <section class="section soft">
    <div class="section-heading"><div><p class="eyebrow">FROM OUR KITCHEN</p><h2>Featured meals</h2></div><a class="text-link" href="menu.php">View full menu →</a></div>
    <div class="cards">
      <?php if ($featured): foreach ($featured as $item): ?>
        <article class="food-card">
          <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['item_name']) ?>" onerror="this.src='images/food-placeholder.svg'">
          <div class="food-info"><span class="tag"><?= htmlspecialchars($item['category']) ?></span><h3><?= htmlspecialchars($item['item_name']) ?></h3><p><?= htmlspecialchars($item['description']) ?></p><strong><?= number_format((float)$item['price'], 0) ?> RWF</strong></div>
        </article>
      <?php endforeach; else: ?>
        <p class="notice">Featured meals will appear here after menu items are added to the database.</p>
      <?php endif; ?>
    </div>
  </section>
  <section class="cta section"><div><p class="eyebrow">YOUR TABLE IS WAITING</p><h2>Make your next meal special.</h2></div><a class="btn btn-light" href="reservation.php">Book a table</a></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body></html>