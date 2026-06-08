<?php
require_once 'logic/db.php';
require_once 'logic/auth.php';

$pageTitle = 'Коментарі';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author  = trim($_POST['author'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($author === '' || $content === '') {
        $msg = '<div class="msg msg-error">Будь ласка, заповніть усі поля.</div>';
    } else {
        $stmt = $mysqli->prepare("INSERT INTO comments (author, content) VALUES (?, ?)");
        $stmt->bind_param('ss', $author, $content);
        $stmt->execute();
        $stmt->close();
        $msg = '<div class="msg msg-success">Ваш коментар надіслано і чекає модерації. Дякуємо!</div>';
    }
}

$comments = [];
$res = $mysqli->query("SELECT author, content, created_at FROM comments WHERE approved = 1 ORDER BY created_at DESC");
if ($res) { while ($r = $res->fetch_assoc()) $comments[] = $r; }

require 'blocks/header.php';
?>

<main class="page-main">
  <div class="container">

    <div class="page-hero">
      <p class="section-title">Коментарі</p>
      <h2>Ваші думки</h2>
      <p class="lead">Залиште відгук або поділіться своєю думкою про Дмитра Донцова та його спадщину.</p>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;">

      <!-- Form -->
      <div>
        <p class="section-title">Написати коментар</p>
        <?php echo $msg; ?>
        <form method="POST" action="">
          <div class="form-group">
            <label>Ваше ім'я</label>
            <input type="text" name="author" required maxlength="100">
          </div>
          <div class="form-group">
            <label>Коментар</label>
            <textarea name="content" required maxlength="1000" placeholder="Ваші думки про Дмитра Донцова..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Надіслати</button>
        </form>
      </div>

      <!-- Comments list -->
      <div>
        <p class="section-title">Схвалені коментарі (<?php echo count($comments); ?>)</p>
        <?php if (empty($comments)): ?>
          <p class="text-dim">Коментарів ще немає. Будьте першим!</p>
        <?php else: ?>
          <?php foreach ($comments as $c): ?>
          <div class="card" style="margin-bottom:16px;">
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
              <strong><?php echo htmlspecialchars($c['author']); ?></strong>
              <span class="text-dim" style="font-size:.8rem;"><?php echo date('d.m.Y H:i', strtotime($c['created_at'])); ?></span>
            </div>
            <p style="font-size:.95rem;color:var(--text-dim);"><?php echo nl2br(htmlspecialchars($c['content'])); ?></p>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

    </div>

  </div>
</main>

<?php require 'blocks/footer.php'; ?>
