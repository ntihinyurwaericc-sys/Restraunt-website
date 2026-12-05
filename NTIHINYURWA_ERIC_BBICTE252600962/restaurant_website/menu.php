<?php
require_once __DIR__ . '/includes/db_connect.php';
$items = [];
$result = $conn->query("SELECT id, item_name, category, description, price, image FROM menu_items ORDER BY category, item_name");
if ($result) { while ($row = $result->fetch_assoc()) { $items[] = $row; } }
$categories = array_values(array_unique(array_column($items, 'category')));
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Our Menu | Eric's Kitchen</title><link rel="stylesheet" href="css/style.css"><script src="js/script.js" defer></script></head>
<body><?php include __DIR__ . '/includes/header.php'; ?>
<main><section class="page-banner"><p class="eyebrow">MADE FRESH FOR YOU</p><h1>Our Menu</h1><p>Discover something delicious for every appetite.</p></section>
<section class="section">
  <div class="menu-tools"><input type="search" id="menuSearch" placeholder="Search meals..." aria-label="Search meals">
    <div class="filter-list"><button class="filter-btn active" data-category="all">All</button><?php foreach ($categories as $category): ?><button class="filter-btn" data-category="<?= htmlspecialchars(strtolower($category)) ?>"><?= htmlspecialchars($category) ?></button><?php endforeach; ?></div>
  </div>
  <div class="cards menu-grid" id="menuGrid">
  <?php foreach ($items as $item): ?>
    <article class="food-card menu-item" data-name="<?= htmlspecialchars(strtolower($item['item_name'])) ?>" data-category="<?= htmlspecialchars(strtolower($item['category'])) ?>">
      <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['item_name']) ?>" onerror="this.src='images/food-placeholder.svg'">
      <div class="food-info"><span class="tag"><?= htmlspecialchars($item['category']) ?></span><h3><?= htmlspecialchars($item['item_name']) ?></h3><p><?= htmlspecialchars($item['description']) ?></p><strong><?= number_format((float)$item['price'], 0) ?> RWF</strong></div>
    </article>
  <?php endforeach; ?>
  </div>
  <?php if (!$items): ?><p class="notice">No menu items found. Import <code>database/restaurant_db.sql</code> in phpMyAdmin to load the sample menu.</p><?php endif; ?>
  <p id="noResults" class="notice" hidden>No meals match your search.</p>
</section></main>
<?php include __DIR__ . '/includes/footer.php'; ?></body></html>