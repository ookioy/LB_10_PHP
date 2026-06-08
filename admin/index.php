<?php
require_once '../logic/db.php';
require_once '../logic/auth.php';
requireAdmin();

$pageTitle = 'Дашборд';

$stats = [
    'Цитат'          => $mysqli->query("SELECT COUNT(*) FROM quotes")->fetch_row()[0] ?? 0,
    'Творів'         => $mysqli->query("SELECT COUNT(*) FROM works")->fetch_row()[0] ?? 0,
    'Фото'           => $mysqli->query("SELECT COUNT(*) FROM media_files WHERE file_type='image'")->fetch_row()[0] ?? 0,
    'Документів'     => $mysqli->query("SELECT COUNT(*) FROM media_files WHERE file_type='text'")->fetch_row()[0] ?? 0,
    'Коментарів'     => $mysqli->query("SELECT COUNT(*) FROM comments")->fetch_row()[0] ?? 0,
    'На модерації'   => $mysqli->query("SELECT COUNT(*) FROM comments WHERE approved=0")->fetch_row()[0] ?? 0,
];

$recentMedia = [];
$res = $mysqli->query("SELECT original_name, file_type, caption, uploaded_at FROM media_files ORDER BY uploaded_at DESC LIMIT 5");
if ($res) { while ($r = $res->fetch_assoc()) $recentMedia[] = $r; }

require 'blocks/header.php';
?>

<div class="stat-strip" style="margin-bottom:32px;">
  <?php foreach ($stats as $label => $val): ?>
  <div class="stat-item">
    <div class="stat-number"><?php echo $val; ?></div>
    <div class="stat-label"><?php echo $label; ?></div>
  </div>
  <?php endforeach; ?>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
  <div class="card">
    <p class="section-title">Швидкі дії</p>
    <div style="display:flex;flex-direction:column;gap:10px;">
      <a href="/LB_10/admin/upload.php"   class="btn btn-primary">+ Завантажити файл</a>
      <a href="/LB_10/admin/quotes.php"   class="btn btn-outline">+ Додати цитату</a>
      <a href="/LB_10/admin/comments.php" class="btn btn-outline">Модерація коментарів</a>
    </div>
  </div>

  <div class="card">
    <p class="section-title">Останні завантаження</p>
    <?php if (empty($recentMedia)): ?>
      <p class="text-dim">Немає файлів.</p>
    <?php else: ?>
      <ul style="list-style:none;font-size:.9rem;">
        <?php foreach ($recentMedia as $m): ?>
        <li style="padding:6px 0;border-bottom:1px solid rgba(255,255,255,.05);display:flex;justify-content:space-between;">
          <span><?php echo htmlspecialchars($m['original_name']); ?></span>
          <span class="text-dim" style="font-size:.78rem;"><?php echo $m['file_type']; ?></span>
        </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>

<?php require 'blocks/footer.php'; ?>
