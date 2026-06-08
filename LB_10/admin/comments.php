<?php
require_once '../logic/db.php';
require_once '../logic/auth.php';
requireAdmin();

$pageTitle = 'Модерація коментарів';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'approve') {
        $mysqli->query("UPDATE comments SET approved = 1 WHERE id = $id");
    } elseif ($action === 'delete') {
        $mysqli->query("DELETE FROM comments WHERE id = $id");
    }
    header('Location: comments.php');
    exit;
}

$pending = [];
$res = $mysqli->query("SELECT id, author, content, created_at FROM comments WHERE approved = 0 ORDER BY created_at DESC");
if ($res) { while ($r = $res->fetch_assoc()) $pending[] = $r; }

$approved = [];
$res = $mysqli->query("SELECT id, author, content, created_at FROM comments WHERE approved = 1 ORDER BY created_at DESC LIMIT 20");
if ($res) { while ($r = $res->fetch_assoc()) $approved[] = $r; }

require 'blocks/header.php';
?>

<?php if (!empty($pending)): ?>
  <div class="msg msg-info">На модерації: <strong><?php echo count($pending); ?></strong> коментар(ів)</div>

  <p class="section-title">Очікують схвалення</p>
  <?php foreach ($pending as $c): ?>
  <div class="card" style="margin-bottom:16px;">
    <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
      <strong><?php echo htmlspecialchars($c['author']); ?></strong>
      <span class="text-dim" style="font-size:.8rem;"><?php echo date('d.m.Y H:i', strtotime($c['created_at'])); ?></span>
    </div>
    <p style="color:var(--text-dim);margin-bottom:14px;"><?php echo nl2br(htmlspecialchars($c['content'])); ?></p>
    <div style="display:flex;gap:10px;">
      <form method="POST" style="display:inline;">
        <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
        <input type="hidden" name="action" value="approve">
        <button class="btn btn-primary" style="font-size:.72rem;padding:6px 14px;">✓ Схвалити</button>
      </form>
      <form method="POST" onsubmit="return confirm('Видалити?');" style="display:inline;">
        <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
        <input type="hidden" name="action" value="delete">
        <button class="btn btn-danger" style="font-size:.72rem;padding:6px 14px;">✕ Видалити</button>
      </form>
    </div>
  </div>
  <?php endforeach; ?>

  <hr class="divider">
<?php else: ?>
  <div class="msg msg-success">Нових коментарів на модерації немає.</div>
<?php endif; ?>

<p class="section-title">Схвалені коментарі (останні 20)</p>
<?php if (empty($approved)): ?>
  <p class="text-dim">Немає схвалених коментарів.</p>
<?php else: ?>
  <?php foreach ($approved as $c): ?>
  <div class="card" style="margin-bottom:12px;display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
    <div>
      <strong><?php echo htmlspecialchars($c['author']); ?></strong>
      <span class="text-dim" style="font-size:.8rem;margin-left:10px;"><?php echo date('d.m.Y', strtotime($c['created_at'])); ?></span>
      <p style="font-size:.88rem;color:var(--text-dim);margin-top:4px;"><?php echo nl2br(htmlspecialchars(mb_strimwidth($c['content'], 0, 120, '…'))); ?></p>
    </div>
    <form method="POST" onsubmit="return confirm('Видалити?');">
      <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
      <input type="hidden" name="action" value="delete">
      <button class="btn btn-danger" style="font-size:.68rem;padding:4px 10px;">✕</button>
    </form>
  </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php require 'blocks/footer.php'; ?>
