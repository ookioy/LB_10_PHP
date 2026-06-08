<?php
require_once '../logic/db.php';
require_once '../logic/auth.php';
requireAdmin();

$pageTitle = 'Керування цитатами';
$msg = '';

// Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $text     = trim($_POST['text'] ?? '');
    $source   = trim($_POST['source'] ?? '');
    $featured = isset($_POST['is_featured']) ? 1 : 0;
    if ($text !== '') {
        $stmt = $mysqli->prepare("INSERT INTO quotes (text, source, is_featured) VALUES (?, ?, ?)");
        $stmt->bind_param('ssi', $text, $source, $featured);
        $stmt->execute();
        $stmt->close();
        $msg = '<div class="msg msg-success">Цитату додано.</div>';
    }
}

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)$_POST['id'];
    $mysqli->query("DELETE FROM quotes WHERE id = $id");
    $msg = '<div class="msg msg-info">Цитату видалено.</div>';
}

$quotes = [];
$res = $mysqli->query("SELECT id, text, source, is_featured FROM quotes ORDER BY is_featured DESC, id ASC");
if ($res) { while ($r = $res->fetch_assoc()) $quotes[] = $r; }

require 'blocks/header.php';
?>

<?php echo $msg; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;align-items:start;">

  <div class="card">
    <p class="section-title">Додати цитату</p>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="form-group">
        <label>Текст цитати</label>
        <textarea name="text" required placeholder="Текст без лапок..."></textarea>
      </div>
      <div class="form-group">
        <label>Джерело</label>
        <input type="text" name="source" placeholder="Наприклад: Націоналізм, 1926">
      </div>
      <div class="form-group" style="display:flex;align-items:center;gap:10px;">
        <input type="checkbox" name="is_featured" id="feat" style="width:auto;">
        <label for="feat" style="font-size:.85rem;text-transform:none;letter-spacing:normal;color:var(--text);">Ключова цитата</label>
      </div>
      <button type="submit" class="btn btn-primary">Додати</button>
    </form>
  </div>

  <div>
    <p class="section-title">Всі цитати (<?php echo count($quotes); ?>)</p>
    <?php foreach ($quotes as $q): ?>
    <div class="card" style="margin-bottom:12px;display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
      <div style="flex:1;">
        <?php if ($q['is_featured']): ?>
          <span style="font-family:var(--font-label);font-size:.65rem;color:var(--gold);letter-spacing:.1em;text-transform:uppercase;">★ Ключова · </span>
        <?php endif; ?>
        <p style="font-size:.9rem;font-style:italic;">«<?php echo htmlspecialchars(mb_strimwidth($q['text'], 0, 100, '…')); ?>»</p>
        <?php if ($q['source']): ?>
          <p style="font-size:.78rem;color:var(--text-dim);"><?php echo htmlspecialchars($q['source']); ?></p>
        <?php endif; ?>
      </div>
      <form method="POST" onsubmit="return confirm('Видалити цю цитату?');">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?php echo $q['id']; ?>">
        <button type="submit" class="btn btn-danger" style="font-size:.68rem;padding:5px 10px;white-space:nowrap;">✕</button>
      </form>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require 'blocks/footer.php'; ?>
