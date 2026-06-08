<?php
$currentAdmin = basename($_SERVER['PHP_SELF']);
$adminNav = [
    'index.php'    => 'Дашборд',
    'upload.php'   => 'Завантаження файлів',
    'media.php'    => 'Медіафайли',
    'quotes.php'   => 'Цитати',
    'comments.php' => 'Коментарі',
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle ?? 'Адмін'); ?> | Адмін — Дмитро Донцов</title>
  <link rel="stylesheet" href="/LB_10/style.css">
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <div class="header-emblem" style="font-size:1rem;width:56px;height:56px;">АП</div>
    <div class="header-text">
      <h1 style="font-size:1.4rem;">Адмін-панель <span class="admin-badge">admin</span></h1>
      <div class="subtitle">Сайт: Дмитро Донцов · <?php echo htmlspecialchars($_SESSION['admin_username'] ?? ''); ?></div>
    </div>
    <div style="margin-left:auto;display:flex;gap:12px;align-items:center;">
      <a href="/LB_10/index.php" class="btn btn-outline" style="font-size:.7rem;padding:6px 14px;">← Сайт</a>
      <a href="/LB_10/admin/logout.php" class="btn btn-danger" style="font-size:.7rem;padding:6px 14px;">Вийти</a>
    </div>
  </div>
</header>

<div class="container" style="padding-top:40px;padding-bottom:80px;">
  <div class="admin-grid">
    <aside class="admin-sidebar">
      <p style="font-family:var(--font-label);font-size:.65rem;letter-spacing:.2em;text-transform:uppercase;color:var(--text-dim);margin-bottom:12px;">Навігація</p>
      <ul>
        <?php foreach ($adminNav as $href => $label): ?>
          <li><a href="/LB_10/admin/<?php echo $href; ?>" class="<?php echo $currentAdmin===$href?'active':''; ?>"><?php echo $label; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </aside>
    <div class="admin-content">
      <h2 class="block-title"><?php echo htmlspecialchars($pageTitle ?? 'Адмін'); ?></h2>
