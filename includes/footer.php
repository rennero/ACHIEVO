<?php
declare(strict_types=1);

$footerCategories = $categories ?? CompetitionService::getCategories();
$firstHalfCategories = array_slice($footerCategories, 0, 5);
$secondHalfCategories = array_slice($footerCategories, 5, 5);
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="<?= e(url('index.php')) ?>" class="brand-logo" aria-label="ACHIEVO Home">
          <span class="brand-logo__mark">
            <img src="<?= e(asset('images/logo/achievo-mark.svg')) ?>" alt="" width="20" height="20">
          </span>
          <span class="brand-logo__text">ACHIEVO</span>
        </a>
        <p class="footer-brand__desc">
          ACHIEVO is Indonesia's national technology, academic, and innovation competition discovery platform built for high school and university students to find verified opportunities and level up their craft.
        </p>
        <div class="footer-brand__tagline">FIND YOUR NEXT ACHIEVEMENT.</div>
      </div>
      <div>
        <h3 class="footer-col__title">Categories 01–05</h3>
        <ul class="footer-links">
          <?php foreach ($firstHalfCategories as $cat): ?>
            <li>
              <a href="<?= e(url('index.php#cat-' . $cat['slug'])) ?>"><?= e($cat['name']) ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h3 class="footer-col__title">Categories 06–10</h3>
        <ul class="footer-links">
          <?php foreach ($secondHalfCategories as $cat): ?>
            <li>
              <a href="<?= e(url('index.php#cat-' . $cat['slug'])) ?>"><?= e($cat['name']) ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h3 class="footer-col__title">Information Sources</h3>
        <ul class="footer-links">
          <li class="footer-source-item">Official University Tech Festivals &amp; Student Associations</li>
          <li class="footer-source-item">Puspresnas &amp; BPTI Kemendikbudristek RI</li>
          <li class="footer-source-item">National Technology &amp; Research Communities</li>
          <li class="footer-source-item">Verified Organizer Registration Portals</li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?= e(APP_YEAR) ?> <strong>ACHIEVO</strong>. National Technology Competition Discovery Platform. All rights reserved.</p>
      <div class="footer-bottom__meta">
        <a href="<?= e(url('index.php')) ?>">Home</a>
        <a href="<?= e(url('pages/about.php')) ?>">About</a>
      </div>
    </div>
  </div>
</footer>
