<?php
declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/services/CompetitionService.php';

$activePage = 'explore';
$slug = trim((string) ($_GET['slug'] ?? ''));
$competition = $slug !== '' ? CompetitionService::findBySlug($slug) : null;
$categories = CompetitionService::getCategories();
$relatedCompetitions = $competition
    ? CompetitionService::getRelated((string) $competition['category_slug'], (string) $competition['slug'], 4)
    : [];

if (!$competition) {
    http_response_code(404);
}

$pageTitle = $competition
    ? $competition['title'] . ' — ACHIEVO'
    : 'Competition Not Found — ACHIEVO';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#080808">
  <title><?= e($pageTitle) ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= e(asset('images/logo/achievo-mark.svg')) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Press+Start+2P&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= e(asset('css/variables.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/navbar.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/cards.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/categories.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/detail.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/animations.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/responsive.css')) ?>">

  <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body>
  <?php include __DIR__ . '/includes/navbar.php'; ?>

  <main class="detail-main">
    <div class="container">
      <?php if (!$competition): ?>
        <div class="empty-state reveal">
          <div class="empty-state__icon">
            <i data-lucide="search-x" width="24" height="24"></i>
          </div>
          <span class="pixel-label">404 // NOT FOUND</span>
          <h1 class="empty-state__title">Competition Not Found</h1>
          <p class="empty-state__desc">
            The competition record you requested may have expired or does not exist in the current index.
          </p>
          <div class="hero__actions">
            <a href="<?= e(url('index.php')) ?>" class="btn btn-primary">
              <span>Back to Home</span>
            </a>
          </div>
        </div>
      <?php else: ?>

        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="<?= e(url('index.php')) ?>">Home</a>
          <span class="breadcrumb__sep">/</span>
          <a href="<?= e(url('index.php#cat-' . urlencode((string) $competition['category_slug']))) ?>">
            <?= e((string) $competition['category_name']) ?>
          </a>
          <span class="breadcrumb__sep">/</span>
          <span class="breadcrumb__current"><?= e((string) $competition['title']) ?></span>
        </nav>

        <div class="detail-layout">
          <div>
            <div class="detail-poster-card reveal">
              <img
                src="<?= e(asset((string) $competition['poster'])) ?>"
                alt="<?= e((string) $competition['title']) ?> official poster"
                width="960"
                height="540"
              >
              <div class="detail-poster-card__badges">
                <span class="comp-badge comp-badge--category"><?= e((string) $competition['category_name']) ?></span>
                <span class="comp-badge comp-badge--format"><?= e((string) $competition['format']) ?></span>
              </div>
            </div>

            <div class="detail-header reveal">
              <span class="pixel-label pixel-label--bright">
                <span class="pixel-dot pixel-pulse"></span>
                <?= e(strtoupper((string) $competition['status'])) ?> // <?= e((string) $competition['level']) ?>
              </span>
              <h1 class="detail-title glow-text"><?= e((string) $competition['title']) ?></h1>
              <p class="detail-organizer">
                <i data-lucide="building-2" aria-hidden="true"></i>
                <span>Organized by <strong><?= e((string) $competition['organizer']) ?></strong></span>
              </p>
            </div>

            <section class="detail-panel reveal" aria-labelledby="descHeading">
              <h2 class="detail-panel__title" id="descHeading">
                <i data-lucide="file-text" aria-hidden="true"></i>
                <span>Competition Overview</span>
              </h2>
              <div class="detail-prose">
                <?php foreach (explode("\n\n", (string) $competition['description']) as $paragraph): ?>
                  <p><?= e($paragraph) ?></p>
                <?php endforeach; ?>
              </div>
            </section>

            <section class="detail-panel reveal" aria-labelledby="prizeHeading">
              <h2 class="detail-panel__title" id="prizeHeading">
                <i data-lucide="trophy" aria-hidden="true"></i>
                <span>Prize &amp; Recognition</span>
              </h2>
              <div class="detail-prose">
                <p><strong style="color: var(--text-primary);"><?= e((string) $competition['prize']) ?></strong></p>
                <p>Official awards, certificates, and any additional finalist benefits are verified and distributed directly by <?= e((string) $competition['organizer']) ?>.</p>
              </div>
            </section>
          </div>

          <aside class="detail-sidebar reveal" aria-label="Competition summary">
            <div class="detail-action-card">
              <div class="detail-meta-list">
                <div class="detail-meta-row">
                  <span class="detail-meta-row__key"><i data-lucide="tag"></i> Category</span>
                  <span class="detail-meta-row__val"><?= e((string) $competition['category_name']) ?></span>
                </div>
                <div class="detail-meta-row">
                  <span class="detail-meta-row__key"><i data-lucide="graduation-cap"></i> Education Level</span>
                  <span class="detail-meta-row__val"><?= e((string) $competition['level']) ?></span>
                </div>
                <div class="detail-meta-row">
                  <span class="detail-meta-row__key"><i data-lucide="globe"></i> Format</span>
                  <span class="detail-meta-row__val"><?= e((string) $competition['format']) ?></span>
                </div>
                <div class="detail-meta-row">
                  <span class="detail-meta-row__key"><i data-lucide="wallet"></i> Registration Fee</span>
                  <span class="detail-meta-row__val"><?= e((string) $competition['fee_label']) ?></span>
                </div>
                <div class="detail-meta-row">
                  <span class="detail-meta-row__key"><i data-lucide="users"></i> Team Size</span>
                  <span class="detail-meta-row__val"><?= e((string) $competition['team_size']) ?></span>
                </div>
              </div>
            </div>

            <div class="detail-source-box">
              <span class="pixel-label">ORIGINAL SOURCE URL</span>
              <a
                href="<?= e((string) $competition['source_url']) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="detail-source-link"
              >
                <i data-lucide="arrow-up-right" width="15" height="15"></i>
                <span><?= e((string) $competition['source_url']) ?></span>
              </a>
              <span class="pixel-label" style="margin-top: 0.55rem;">REGISTRATION PORTAL</span>
              <a
                href="<?= e((string) $competition['registration_url']) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="detail-source-link"
              >
                <i data-lucide="arrow-up-right" width="15" height="15"></i>
                <span><?= e((string) $competition['registration_url']) ?></span>
              </a>
            </div>
          </aside>
        </div>

        <?php if (!empty($relatedCompetitions)): ?>
          <section class="category-section reveal" style="margin-top: 3rem;" aria-labelledby="relatedHeading">
            <div class="section-header">
              <div class="section-header__meta">
                <span class="pixel-label">SIMILAR TRACKS</span>
                <h2 class="section-title" id="relatedHeading">More in <?= e((string) $competition['category_name']) ?></h2>
              </div>
              <div class="section-header__actions">
                <a
                  href="<?= e(url('search.php?category=' . urlencode((string) $competition['category_slug']))) ?>"
                  class="view-all-link"
                >
                  <span>View All</span>
                  <i data-lucide="arrow-right"></i>
                </a>
                <div class="carousel-controls">
                  <button type="button" class="carousel-btn" data-carousel-prev="related" aria-label="Previous related">
                    <i data-lucide="chevron-left"></i>
                  </button>
                  <button type="button" class="carousel-btn" data-carousel-next="related" aria-label="Next related">
                    <i data-lucide="chevron-right"></i>
                  </button>
                </div>
              </div>
            </div>

            <div class="carousel-wrapper" data-carousel="related">
              <div class="carousel-track stagger-group" tabindex="0">
                <?php foreach ($relatedCompetitions as $idx => $rel): ?>
                  <?php
                    $competition = $rel;
                    $cardVariant = 'default';
                    $cardIndex = $idx;
                    include __DIR__ . '/includes/competition-card.php';
                  ?>
                <?php endforeach; ?>
              </div>
              <div class="carousel-progress" role="scrollbar" aria-orientation="horizontal" aria-label="Scroll related competitions">
                <div class="carousel-progress__bar" data-carousel-progress></div>
              </div>
            </div>
          </section>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="<?= e(asset('js/main.js')) ?>" defer></script>
  <script src="<?= e(asset('js/carousel.js')) ?>" defer></script>
  <script src="<?= e(asset('js/filters.js')) ?>" defer></script>
  <script src="<?= e(asset('js/animations.js')) ?>" defer></script>
</body>
</html>
