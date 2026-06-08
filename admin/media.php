<?php
require_once '../logic/db.php';
require_once '../logic/auth.php';
requireAdmin();

$pageTitle = 'Медіафайли';

// Delete action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    $stmt = $mysqli->prepare("SELECT stored_name, file_type FROM media_files WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        $dir  = $row['file_type'] === 'image' ? '../uploads/images/' : '../uploads/texts/';
        $path = $dir . $row['stored_name'];
        if (file_exists($path)) unlink($path);

        $stmt = $mysqli->prepare("DELETE FROM media_files WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: media.php');
    exit;
}

$files = [];
$res = $mysqli->query("SELECT id, original_name, stored_name, file_type, caption, uploaded_at FROM media_files ORDER BY uploaded_at DESC");
if ($res) { while ($r = $res->fetch_assoc()) $files[] = $r; }

require 'blocks/header.php';
?>

<?php if (empty($files)): ?>
  <p class="text-dim">Медіафайлів ще немає. <a href="upload.php">Завантажити</a></p>
<?php else: ?>
  <p class="text-dim" style="margin-bottom:16px;">Знайдено файлів: <strong><?php echo count($files); ?></strong></p>
  <table class="styled-table">
    <thead>
      <tr>
        <th>Прев'ю</th>
        <th>Назва</th>
        <th>Тип</th>
        <th>Підпис</th>
        <th>Дата</th>
        <th>Дія</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($files as $f): ?>
      <tr>
        <td>
          <?php if ($f['file_type'] === 'image'): ?>
            <img src="/LB_10/uploads/images/<?php echo htmlspecialchars($f['stored_name']); ?>"
                 style="width:60px;height:50px;object-fit:cover;border-radius:2px;">
          <?php else: ?>
            <span style="font-size:1.8rem;">📄</span>
          <?php endif; ?>
        </td>
        <td style="font-size:.88rem;"><?php echo htmlspecialchars($f['original_name']); ?></td>
        <td><span style="font-family:var(--font-label);font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);"><?php echo $f['file_type']; ?></span></td>
        <td style="font-size:.85rem;color:var(--text-dim);"><?php echo htmlspecialchars($f['caption'] ?? '—'); ?></td>
        <td style="font-size:.82rem;color:var(--text-dim);"><?php echo date('d.m.Y', strtotime($f['uploaded_at'])); ?></td>
        <td>
          <form method="POST" onsubmit="return confirm('Видалити цей файл?');" style="display:inline;">
            <input type="hidden" name="delete_id" value="<?php echo $f['id']; ?>">
            <button type="submit" class="btn btn-danger" style="font-size:.68rem;padding:5px 10px;">Видалити</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php require 'blocks/footer.php'; ?>
