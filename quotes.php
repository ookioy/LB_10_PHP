<?php
require_once 'logic/db.php';
require_once 'logic/auth.php';

$pageTitle = 'Цитати';

$quotes = [];
$res = $mysqli->query("SELECT text, source, is_featured FROM quotes ORDER BY is_featured DESC, id ASC");
if ($res) { while ($r = $res->fetch_assoc()) $quotes[] = $r; }

require 'blocks/header.php';
?>

<main class="page-main">
  <div class="container">

    <div class="page-hero">
      <p class="section-title">Цитати</p>
      <h2>Слово Донцова</h2>
      <p class="lead">Влучні думки, афоризми й програмні висловлювання ідеолога — у першоджерелах.</p>
    </div>

    <div style="max-width:720px;margin:0 auto;">
      <?php if (empty($quotes)): ?>
        <p class="text-dim">Цитат ще немає.</p>
      <?php else: ?>
        <?php foreach ($quotes as $q): ?>
        <div class="quote-block" style="margin-bottom:28px;<?php echo $q['is_featured'] ? 'border-left-width:5px;' : ''; ?>">
          <?php if ($q['is_featured']): ?>
            <p style="font-family:var(--font-label);font-size:.65rem;letter-spacing:.18em;text-transform:uppercase;color:var(--gold);margin-bottom:8px;">★ Ключова цитата</p>
          <?php endif; ?>
          <blockquote>«<?php echo htmlspecialchars($q['text']); ?>»</blockquote>
          <?php if ($q['source']): ?>
            <cite>— <?php echo htmlspecialchars($q['source']); ?></cite>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</main>

<?php require 'blocks/footer.php'; ?>
