<?php
require_once __DIR__ . '/../admin/includes/db.php';
require_once __DIR__ . '/../admin/includes/init_db.php';

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$bouquets = $pdo->query("SELECT * FROM bouquets")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Online Flora Business</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: linear-gradient(to right, #ffe4e1, #e0ffff);
      color: #333;
    }
    header { background: #ff69b4; color: white; text-align: center; padding: 20px; font-size: 28px; font-weight: bold; }
    nav { background: #ffb6c1; padding: 10px; text-align: center; }
    nav a { margin: 0 15px; text-decoration: none; font-weight: bold; color: #333; }
    .container { padding: 20px; }
    .category, .bouquet { background: white; padding: 15px; margin: 15px; border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2); display: inline-block; width: 250px; text-align: center; }
    .category img, .bouquet img { width: 100%; height: 180px; border-radius: 10px; }
    .whatsapp-btn { display: inline-block; margin-top: 10px; background: #25d366; color: white;
      padding: 10px 15px; border-radius: 8px; text-decoration: none; font-weight: bold; }
    .whatsapp-btn:hover { background: #20b954; }
    footer { background: #ff69b4; color: white; text-align: center; padding: 15px; margin-top: 20px; }
  </style>
</head>
<body>

<header>🌸 Welcome to Rose Flora Pvt (Ltd) 🌸</header>

<nav>
  <a href="#home">Home</a>
  <a href="#categories">Flower Categories</a>
  <a href="#bouquets">Bouquets</a>
  <a href="#contact">Contact</a>
</nav>

<div class="container" id="home" align="center">
  <h1>Fresh Flowers, Fresh Smiles 🌹</h1>
  <p>We bring you the most beautiful flowers and bouquets to brighten your special moments.</p>
</div>

<nav><b>Flower Categories</b></nav>

<div class="container" id="categories" align="center">
  <?php foreach ($categories as $cat): ?>
    <div class="category">
      <img src="images/default.jpg" alt="<?php echo htmlspecialchars($cat['name']); ?>">
      <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
    </div>
  <?php endforeach; ?>
</div>

<nav><b>Bouquets</b></nav>

<div class="container" id="bouquets" align="center">
  <?php foreach ($bouquets as $b): ?>
    <div class="bouquet">
      <img src="images/<?php echo htmlspecialchars($b['image'] ?: 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($b['title'] ?: $b['name']); ?>">
      <h3><?php echo htmlspecialchars($b['title'] ?: $b['name']); ?></h3>
      <p><?php echo htmlspecialchars($b['description']); ?></p>
      <p><b>Rs. <?php echo number_format($b['price'], 2); ?></b></p>
      <a class="whatsapp-btn" href="https://wa.me/94767317636?text=Hi! I want to buy the <?php echo urlencode($b['title'] ?: $b['name']); ?>">Order via WhatsApp</a>
    </div>
  <?php endforeach; ?>
</div>

<footer>🌼 © 2025 Rose Flora Pvt (Ltd) 🌼</footer>
</body>
</html>
