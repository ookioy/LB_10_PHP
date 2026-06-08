<?php
require_once '../logic/db.php';
require_once '../logic/auth.php';
require_once '../logic/upload.php';
requireAdmin();

$pageTitle = 'Завантаження файлів';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['upload_file'])) {
    $caption = trim($_POST['caption'] ?? '');
    $result  = handleFileUpload($mysqli, $_FILES['upload_file'], $caption, $_SESSION['admin_username']);
    $class   = $result['ok'] ? 'msg-success' : 'msg-error';
    $msg     = '<div class="msg ' . $class . '">' . $result['msg'] . '</div>';
}

require 'blocks/header.php';
?>

<?php echo $msg; ?>

<p class="text-dim" style="margin-bottom:24px;">Завантажуйте фотографії (JPEG, PNG, GIF, WebP) або текстові документи (TXT, PDF). Файли будуть збережені на сервері та відображатимуться у галереї або розділі творів.</p>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;align-items:start;">

  <div class="card">
    <p class="section-title">Завантажити файл</p>
    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label>Файл (зображення або текст)</label>
        <input type="file" name="upload_file" accept="image/*,.txt,.pdf" required>
        <p style="font-size:.8rem;color:var(--text-dim);margin-top:4px;">Дозволені формати: JPEG, PNG, GIF, WebP, TXT, PDF</p>
      </div>
      <div class="form-group">
        <label>Підпис / назва файлу</label>
        <input type="text" name="caption" maxlength="500" placeholder="Наприклад: Портрет Дмитра Донцова, 1930 р.">
      </div>
      <button type="submit" class="btn btn-primary">Завантажити</button>
    </form>
  </div>

  <div class="card">
    <p class="section-title">Правила завантаження</p>
    <ul style="list-style:none;font-size:.9rem;color:var(--text-dim);line-height:2.2;">
      <li>✦ Зображення відображаються у галереї</li>
      <li>✦ Текстові файли — у розділі «Твори»</li>
      <li>✦ Максимальний розмір: 5 МБ</li>
      <li>✦ Назвіть файл зрозуміло для відвідувачів</li>
    </ul>
    <hr class="divider">
    <a href="/LB_10/admin/media.php" class="btn btn-outline">Переглянути всі файли</a>
  </div>

</div>

<?php require 'blocks/footer.php'; ?>
