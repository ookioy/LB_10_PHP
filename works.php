<?php
require_once 'logic/db.php';
require_once 'logic/auth.php';

$pageTitle = 'Твори та праці';

$filterCat = trim($_GET['cat'] ?? '');
$works = [];

if ($filterCat !== '') {
    $stmt = $mysqli->prepare("SELECT * FROM works WHERE category = ? ORDER BY sort_order ASC");
    $stmt->bind_param('s', $filterCat);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $mysqli->query("SELECT * FROM works ORDER BY sort_order ASC");
}
if ($res) { while ($row = $res->fetch_assoc()) $works[] = $row; }

// Categories for filter
$cats = [];
$catRes = $mysqli->query("SELECT DISTINCT category FROM works ORDER BY category");
if ($catRes) { while ($r = $catRes->fetch_row()) $cats[] = $r[0]; }

require 'blocks/header.php';
?>

<main class="page-main">
  <div class="container">

    <div class="page-hero">
      <p class="section-title">Бібліографія</p>
      <h2>Твори та праці Дмитра Донцова</h2>
      <p class="lead">Від програмних книжок до гострої публіцистики — повний список творів з анотаціями.</p>
    </div>

    <!-- Filter -->
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:32px;">
      <a href="works.php" class="btn <?php echo $filterCat==='' ? 'btn-primary' : 'btn-outline'; ?>">Усі</a>
      <?php foreach ($cats as $cat): ?>
        <a href="works.php?cat=<?php echo urlencode($cat); ?>"
           class="btn <?php echo $filterCat===$cat ? 'btn-primary' : 'btn-outline'; ?>">
          <?php echo htmlspecialchars($cat); ?>
        </a>
      <?php endforeach; ?>
    </div>

    <table class="styled-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Назва твору</th>
          <th>Рік</th>
          <th>Категорія</th>
          <th>Опис</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($works)): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--text-dim);padding:24px;">Твори не знайдено.</td></tr>
        <?php else: ?>
          <?php foreach ($works as $i => $w): ?>
          <tr>
            <td class="text-dim"><?php echo $i + 1; ?></td>
            <td><strong><?php echo htmlspecialchars($w['title']); ?></strong></td>
            <td class="text-gold"><?php echo htmlspecialchars($w['year_written']); ?></td>
            <td><span style="font-family:var(--font-label);font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;color:var(--text-dim);"><?php echo htmlspecialchars($w['category']); ?></span></td>
            <td style="color:var(--text-dim);font-size:.9rem;"><?php echo htmlspecialchars($w['description'] ?? ''); ?></td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <!-- Texts from media -->
    <?php
    $texts = [];
    $txtRes = $mysqli->query("SELECT original_name, stored_name, caption, uploaded_at FROM media_files WHERE file_type='text' ORDER BY uploaded_at DESC");
    if ($txtRes) { while ($r = $txtRes->fetch_assoc()) $texts[] = $r; }
    ?>

    <?php if (!empty($texts)): ?>
    <hr class="ornament">
    <p class="section-title">Завантажені документи</p>
    <div class="card-grid">
      <?php foreach ($texts as $t): ?>
      <div class="card">
        <p style="font-family:var(--font-label);font-size:.7rem;letter-spacing:.15em;text-transform:uppercase;color:var(--gold);margin-bottom:8px;">Документ</p>
        <p style="font-weight:600;margin-bottom:4px;"><?php echo htmlspecialchars($t['caption'] ?: $t['original_name']); ?></p>
        <p class="text-dim" style="font-size:.85rem;"><?php echo htmlspecialchars($t['original_name']); ?></p>
        <a href="/LB_10/uploads/texts/<?php echo htmlspecialchars($t['stored_name']); ?>" target="_blank" class="btn btn-outline mt-16" style="font-size:.7rem;padding:6px 14px;">Відкрити</a>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

  </div>
</main>

<?php require 'blocks/footer.php'; ?>
