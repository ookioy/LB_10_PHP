<?php
require_once 'logic/db.php';
require_once 'logic/auth.php';

$pageTitle = 'Галерея';

$images = [];
$res = $mysqli->query("SELECT stored_name, caption, uploaded_at FROM media_files WHERE file_type='image' ORDER BY uploaded_at DESC");
if ($res) { while ($r = $res->fetch_assoc()) $images[] = $r; }

require 'blocks/header.php';
?>

<main class="page-main">
  <div class="container">

    <div class="page-hero">
      <p class="section-title">Галерея</p>
      <h2>Фотографії та документи</h2>
      <p class="lead">Зображення, завантажені адміністратором сайту.</p>
    </div>

    <?php if (empty($images)): ?>
      <div class="card text-center" style="padding:60px;">
        <p class="text-dim" style="font-size:1.1rem;">Галерея поки що порожня.</p>
        <p class="text-dim mt-8" style="font-size:.9rem;">Адміністратор ще не завантажив жодного фото.</p>
        <?php if (isAdminLoggedIn()): ?>
          <a href="/LB_10/admin/upload.php" class="btn btn-primary mt-16">Завантажити фото</a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="gallery-grid">
        <?php foreach ($images as $img): ?>
        <div class="gallery-item">
          <img src="/LB_10/uploads/images/<?php echo htmlspecialchars($img['stored_name']); ?>"
               alt="<?php echo htmlspecialchars($img['caption'] ?? ''); ?>"
               loading="lazy">
          <?php if ($img['caption']): ?>
            <div class="caption"><?php echo htmlspecialchars($img['caption']); ?></div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</main>

<?php require 'blocks/footer.php'; ?>
