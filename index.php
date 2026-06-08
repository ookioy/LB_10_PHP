<?php
require_once 'logic/db.php';
require_once 'logic/auth.php';

$pageTitle = 'Головна';

// Featured quotes
$quotesRes = $mysqli->query("SELECT text, source FROM quotes WHERE is_featured = 1 ORDER BY RAND() LIMIT 1");
$featuredQuote = $quotesRes ? $quotesRes->fetch_assoc() : null;

// Stats
$worksCount = $mysqli->query("SELECT COUNT(*) FROM works")->fetch_row()[0] ?? 0;
$quotesCount = $mysqli->query("SELECT COUNT(*) FROM quotes")->fetch_row()[0] ?? 0;
$imagesCount = $mysqli->query("SELECT COUNT(*) FROM media_files WHERE file_type='image'")->fetch_row()[0] ?? 0;

// Recent gallery images
$recentImages = [];
$imgRes = $mysqli->query("SELECT stored_name, caption FROM media_files WHERE file_type='image' ORDER BY uploaded_at DESC LIMIT 3");
if ($imgRes) {
    while ($row = $imgRes->fetch_assoc()) $recentImages[] = $row;
}

require 'blocks/header.php';
?>

<main class="page-main">
  <div class="container">

    <div class="home-hero">
      <div class="home-hero-text">
        <p class="section-title">Видатна постать України</p>
        <h2>Пророк вогнем і словом</h2>
        <p>Дмитро Донцов — один із найвпливовіших українських ідеологів XX століття. Його праця «Націоналізм» (1926) стала програмним документом для цілого покоління. Критик «малоросійства», захисник самостійницької ідеї, редактор і трибун.</p>
        <a href="biography.php" class="btn btn-primary">Читати біографію</a>
        &nbsp;
        <a href="works.php" class="btn btn-outline">Твори</a>
      </div>
      <div class="home-hero-portrait">
        <div class="portrait-frame">
          <?php
          $heroImg = null;
          if (!empty($recentImages)) { $heroImg = $recentImages[0]; }
          if ($heroImg):
          ?>
            <img src="/LB_10/uploads/images/<?php echo htmlspecialchars($heroImg['stored_name']); ?>" alt="Дмитро Донцов">
          <?php else: ?>
            <div style="width:100%;height:320px;background:var(--bg3);display:flex;align-items:center;justify-content:center;">
              <span style="font-family:var(--font-head);font-size:5rem;color:var(--gold-dim);">ДД</span>
            </div>
          <?php endif; ?>
        </div>
        <p class="portrait-caption">Дмитро Іванович Донцов · Мислитель</p>
      </div>
    </div>

    <div class="stat-strip">
      <div class="stat-item">
        <div class="stat-number">90</div>
        <div class="stat-label">Років життя</div>
      </div>
      <div class="stat-item">
        <div class="stat-number"><?php echo $worksCount; ?></div>
        <div class="stat-label">Творів у базі</div>
      </div>
      <div class="stat-item">
        <div class="stat-number"><?php echo $quotesCount; ?></div>
        <div class="stat-label">Цитат</div>
      </div>
      <div class="stat-item">
        <div class="stat-number"><?php echo $imagesCount; ?></div>
        <div class="stat-label">Фото в галереї</div>
      </div>
    </div>

    <?php if ($featuredQuote): ?>
    <div class="quote-block mb-32">
      <blockquote>«<?php echo htmlspecialchars($featuredQuote['text']); ?>»</blockquote>
      <?php if ($featuredQuote['source']): ?>
        <cite>— <?php echo htmlspecialchars($featuredQuote['source']); ?></cite>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <hr class="ornament">

    <div class="card-grid">
      <a href="biography.php" class="card" style="display:block;color:inherit;">
        <p class="section-title">Розділ</p>
        <h3 class="sub-title">Біографія</h3>
        <p class="text-dim" style="font-size:.95rem;">Хронологія життя від народження у Мелітополі до смерті в Монреалі.</p>
      </a>
      <a href="works.php" class="card" style="display:block;color:inherit;">
        <p class="section-title">Розділ</p>
        <h3 class="sub-title">Твори та праці</h3>
        <p class="text-dim" style="font-size:.95rem;">Програмні книги, есе та публіцистика — повний список із анотаціями.</p>
      </a>
      <a href="quotes.php" class="card" style="display:block;color:inherit;">
        <p class="section-title">Розділ</p>
        <h3 class="sub-title">Цитати</h3>
        <p class="text-dim" style="font-size:.95rem;">Ключові думки та висловлювання Донцова — влучні і незабутні.</p>
      </a>
      <a href="gallery.php" class="card" style="display:block;color:inherit;">
        <p class="section-title">Розділ</p>
        <h3 class="sub-title">Галерея</h3>
        <p class="text-dim" style="font-size:.95rem;">Фотографії та документи, завантажені адміністратором.</p>
      </a>
      <a href="comments.php" class="card" style="display:block;color:inherit;">
        <p class="section-title">Розділ</p>
        <h3 class="sub-title">Коментарі</h3>
        <p class="text-dim" style="font-size:.95rem;">Залиште свій відгук або думку про особистість Дмитра Донцова.</p>
      </a>
    </div>

  </div>
</main>

<?php require 'blocks/footer.php'; ?>
