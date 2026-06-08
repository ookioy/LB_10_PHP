<?php
require_once 'logic/db.php';
require_once 'logic/auth.php';

$pageTitle = 'Біографія';

$items = [];
$res = $mysqli->query("SELECT year_label, title, description FROM biography ORDER BY sort_order ASC");
if ($res) { while ($row = $res->fetch_assoc()) $items[] = $row; }

require 'blocks/header.php';
?>

<main class="page-main">
  <div class="container">

    <div class="page-hero">
      <p class="section-title">Біографія</p>
      <h2>Дмитро Донцов: від Мелітополя до Монреаля</h2>
      <p class="lead">Дев'яносто років боротьби, ідей і слова — хроніка одного з найсуперечливіших і найвпливовіших українських мислителів XX століття.</p>
    </div>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:48px;align-items:start;">

      <div>
        <p class="section-title">Хронологія</p>
        <div class="timeline">
          <?php foreach ($items as $item): ?>
          <div class="timeline-item">
            <div class="timeline-year"><?php echo htmlspecialchars($item['year_label']); ?></div>
            <div class="timeline-title"><?php echo htmlspecialchars($item['title']); ?></div>
            <div class="timeline-desc"><?php echo htmlspecialchars($item['description']); ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div>
        <div class="card" style="margin-bottom:24px;">
          <p class="section-title">Особа</p>
          <table style="width:100%;font-size:.9rem;">
            <tr><td class="text-dim" style="padding:6px 0;width:40%">Народився</td><td>17 (29) серпня 1883</td></tr>
            <tr><td class="text-dim" style="padding:6px 0">Місце</td><td>Мелітополь</td></tr>
            <tr><td class="text-dim" style="padding:6px 0">Помер</td><td>30 березня 1973</td></tr>
            <tr><td class="text-dim" style="padding:6px 0">Місце</td><td>Монреаль, Канада</td></tr>
            <tr><td class="text-dim" style="padding:6px 0">Освіта</td><td>Петербурзький університет</td></tr>
            <tr><td class="text-dim" style="padding:6px 0">Фах</td><td>Публіцист, ідеолог, редактор</td></tr>
          </table>
        </div>

        <div class="quote-block">
          <blockquote>«Нація — це не факт, а завдання.»</blockquote>
          <cite>— Націоналізм, 1926</cite>
        </div>

        <div class="card mt-24">
          <p class="section-title">Ключові ідеї</p>
          <ul style="list-style:none;font-size:.92rem;color:var(--text-dim);line-height:2;">
            <li>✦ Чинний (вольовий) націоналізм</li>
            <li>✦ Критика «малоросійства»</li>
            <li>✦ Самостійницька ідея</li>
            <li>✦ Активізм і жертовність</li>
            <li>✦ Орієнтація на Захід</li>
          </ul>
        </div>
      </div>

    </div>

  </div>
</main>

<?php require 'blocks/footer.php'; ?>
