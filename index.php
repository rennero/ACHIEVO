<?php
declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/services/CompetitionService.php';

$activePage = 'home';
$categories = CompetitionService::getCategories();
$groupedCompetitions = CompetitionService::getGroupedByCategory();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="ACHIEVO — Find Your Next Achievement. Discover national technology, academic, and innovation competitions across Indonesia for high school and university students.">
  <meta name="theme-color" content="#080808">
  <title>ACHIEVO — Find Your Next Achievement.</title>
  <link rel="icon" type="image/svg+xml" href="<?= e(asset('images/logo/achievo-mark.svg')) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="<?= e(asset('css/variables.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/navbar.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/hero.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/cards.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/categories.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/animations.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/responsive.css')) ?>">

  <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body>
  <?php include __DIR__ . '/includes/navbar.php'; ?>

  <main>
    <section class="hero" aria-labelledby="heroHeading">
      <canvas class="hero__particles" id="pixelParticles" aria-hidden="true"></canvas>

      <div class="container hero__inner">
        <h1 class="hero__title" id="heroHeading">
          Find Your Next <span class="hero__title-accent">Achievement.</span>
        </h1>

        <p class="hero__desc">
          Discover national technology competitions, explore opportunities, and take your skills to the next level.
        </p>

        <?php include __DIR__ . '/includes/search-bar.php'; ?>
      </div>
    </section>

    <nav class="category-jump-strip" aria-label="Jump to competition categories">
      <div class="container category-jump-strip__wrap">
        <button
          type="button"
          class="category-strip-btn category-strip-btn--prev"
          id="categoryStripPrev"
          aria-label="Scroll categories left"
        >
          <i data-lucide="chevron-left"></i>
        </button>

        <div class="category-jump-strip__inner" id="categoryStripTrack">
          <?php foreach ($categories as $catIdx => $cat): ?>
            <a
              href="#cat-<?= e($cat['slug']) ?>"
              class="jump-pill <?= $catIdx === 0 ? 'is-active' : '' ?>"
              data-target-section="cat-<?= e($cat['slug']) ?>"
            >
              <i data-lucide="<?= e($cat['icon']) ?>"></i>
              <span><?= e($cat['name']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>

        <button
          type="button"
          class="category-strip-btn category-strip-btn--next"
          id="categoryStripNext"
          aria-label="Scroll categories right"
        >
          <i data-lucide="chevron-right"></i>
        </button>
      </div>
    </nav>

    <div id="categories">
      <?php foreach ($categories as $category): ?>
        <?php
          $competitions = $groupedCompetitions[$category['slug']] ?? [];
          include __DIR__ . '/includes/category-section.php';
        ?>
      <?php endforeach; ?>
    </div>

    <section class="cta-section reveal" aria-labelledby="ctaHeading">
      <div class="container">
        <div class="cta-box">
          <span class="cta-box__corner cta-box__corner--tl" aria-hidden="true"></span>
          <span class="cta-box__corner cta-box__corner--tr" aria-hidden="true"></span>
          <span class="cta-box__corner cta-box__corner--bl" aria-hidden="true"></span>
          <span class="cta-box__corner cta-box__corner--br" aria-hidden="true"></span>

          <span class="pixel-label pixel-label--bright">
            <span class="pixel-dot pixel-pulse"></span>
            READY TO COMPETE?
          </span>

          <h2 class="cta-title glow-text" id="ctaHeading">
            Your Next Achievement Starts Here.
          </h2>

          <p class="cta-subtitle">
            Browse every active national technology competition across 10 specialized disciplines and go directly to the official organizer portal.
          </p>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="<?= e(asset('js/main.js')) ?>" defer></script>
  <script src="<?= e(asset('js/carousel.js')) ?>" defer></script>
  <script src="<?= e(asset('js/search.js')) ?>" defer></script>
  <script src="<?= e(asset('js/animations.js')) ?>" defer></script>
</body>
</html>
