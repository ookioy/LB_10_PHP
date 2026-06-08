<?php
$currentPage = basename($_SERVER['PHP_SELF']);

$navLinks = [
    'index.php'           => 'Головна',
    'biography.php'       => 'Біографія',
    'works.php'           => 'Твори',
    'quotes.php'          => 'Цитати',
    'gallery.php'         => 'Галерея',
    'comments.php'        => 'Коментарі',
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle ?? 'Дмитро Донцов'); ?> | Дмитро Донцов</title>
  <link rel="stylesheet" href="/LB_10_PHP/style.css">
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <div class="header-emblem">ДД</div>
    <div class="header-text">
      <h1>Дмитро Донцов</h1>
      <div class="subtitle">Ідеолог · Публіцист · Мислитель</div>
      <span class="years">1883 — 1973</span>
    </div>
  </div>
</header>

<nav class="site-nav">
  <ul>
    <?php foreach ($navLinks as $href => $label): ?>
      <?php $active = ($currentPage === $href) ? 'active' : ''; ?>
      <li><a href="/LB_10_PHP/<?php echo $href; ?>" class="<?php echo $active; ?>"><?php echo $label; ?></a></li>
    <?php endforeach; ?>
    <li>
      <a href="/LB_10_PHP/admin/index.php" class="<?php echo (strpos($currentPage, 'admin') !== false) ? 'active' : ''; ?>">
        Адмін
        <?php if (isAdminLoggedIn()): ?>
          <span class="admin-badge">●</span>
        <?php endif; ?>
      </a>
    </li>
  </ul>
</nav>
