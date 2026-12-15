<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../services/CompetitionService.php';

$activePage = 'about';
$categories = CompetitionService::getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#080808">
  <title>About — ACHIEVO</title>
  <link rel="icon" type="image/svg+xml" href="<?= e(asset('images/logo/achievo-mark.svg')) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Press+Start+2P&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= e(asset('css/variables.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/navbar.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/detail.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/animations.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/responsive.css')) ?>">

  <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>

  <main>
    <section class="page-hero">
      <div class="container page-hero__inner">
        <span class="pixel-label pixel-label--bright">
          <span class="pixel-dot pixel-pulse"></span>
          ABOUT ACHIEVO // PLATFORM BRIEF
        </span>
        <h1 class="page-hero__title glow-text">Find Your Next Achievement.</h1>
        <p class="page-hero__desc">
          ACHIEVO is a national technology, academic, and innovation competition discovery platform built for Indonesian high school and university students — designed for instant discovery with zero sign-up friction.
        </p>
      </div>
    </section>

    <section class="catalog-section">
      <div class="container">
        <div class="detail-panel reveal">
          <h2 class="detail-panel__title">
            <i data-lucide="compass" aria-hidden="true"></i>
            <span>Why ACHIEVO Exists</span>
          </h2>
          <div class="detail-prose">
            <p>
              Every semester, hundreds of prestigious technology competitions, hackathons, CTF arenas, UI/UX sprints, and scientific writing olympiads are hosted by universities, ministries, and innovation communities across Indonesia. Yet students frequently miss opportunities because announcements are scattered across disconnected feeds and posters.
            </p>
            <p>
              ACHIEVO brings these opportunities together into one focused, distraction-free monochrome index. Visitors can search immediately, browse all 10 technology disciplines, inspect clear eligibility details, and jump directly to the official organizer registration portal.
            </p>
          </div>
        </div>

        <div class="about-grid stagger-group is-visible">
          <article class="about-feature-card stagger-item" style="--stagger-index: 0;">
            <div class="about-feature-card__icon">
              <i data-lucide="zap" width="20" height="20"></i>
            </div>
            <span class="pixel-label">01 // ZERO FRICTION</span>
            <h3 class="about-feature-card__title">No Public Account Required</h3>
            <p class="about-feature-card__desc">
              ACHIEVO is completely open for discovery. Students never need to create an account or log in just to search competitions or access official registration links.
            </p>
          </article>

          <article class="about-feature-card stagger-item" style="--stagger-index: 1;">
            <div class="about-feature-card__icon">
              <i data-lucide="shield-check" width="20" height="20"></i>
            </div>
            <span class="pixel-label">02 // DIRECT SOURCES</span>
            <h3 class="about-feature-card__title">Verified Organizer Portals</h3>
            <p class="about-feature-card__desc">
              Every listing links transparently to both its original announcement source and the official organizer registration URL so you always register safely.
            </p>
          </article>

          <article class="about-feature-card stagger-item" style="--stagger-index: 2;">
            <div class="about-feature-card__icon">
              <i data-lucide="clock" width="20" height="20"></i>
            </div>
            <span class="pixel-label">03 // ALWAYS FRESH</span>
            <h3 class="about-feature-card__title">60-Day Freshness Lifecycle</h3>
            <p class="about-feature-card__desc">
              Competitions follow a strict 60-day active retention policy to keep the index clean, current, and free from outdated or expired event clutter.
            </p>
          </article>
        </div>
      </div>
    </section>

    <section class="cta-section reveal">
      <div class="container">
        <div class="cta-box">
          <span class="cta-box__corner cta-box__corner--tl" aria-hidden="true"></span>
          <span class="cta-box__corner cta-box__corner--tr" aria-hidden="true"></span>
          <span class="cta-box__corner cta-box__corner--bl" aria-hidden="true"></span>
          <span class="cta-box__corner cta-box__corner--br" aria-hidden="true"></span>

          <span class="pixel-label pixel-label--bright">START EXPLORING</span>
          <h2 class="cta-title glow-text">Your Next Achievement Starts Here.</h2>
          <p class="cta-subtitle">
            Discover active national technology competitions across all 10 categories right now.
          </p>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>

  <script src="<?= e(asset('js/main.js')) ?>" defer></script>
  <script src="<?= e(asset('js/animations.js')) ?>" defer></script>
</body>
</html>
