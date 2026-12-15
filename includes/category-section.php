<?php
declare(strict_types=1);
$sectionId = 'cat-' . $category['slug'];
$viewAllHref = url('search.php?category=' . urlencode((string) $category['slug']));
?>
<section class="category-section reveal" id="<?= e($sectionId) ?>" aria-labelledby="heading-<?= e($sectionId) ?>">
  <div class="container">
    <div class="section-header">
      <div class="section-header__meta">
        <span class="pixel-label">
          <span class="pixel-dot pixel-dot--dim"></span>
          <?= e((string) $category['index']) ?> // CATEGORY
        </span>
        <h2 class="section-title" id="heading-<?= e($sectionId) ?>"><?= e((string) $category['name']) ?></h2>
        <p class="section-desc"><?= e((string) $category['description']) ?></p>
      </div>

      <div class="section-header__actions">
        <a href="<?= e($viewAllHref) ?>" class="view-all-link">
          <span>View All</span>
          <i data-lucide="arrow-right"></i>
        </a>

        <div class="carousel-controls" aria-label="Scroll <?= e((string) $category['name']) ?> competitions">
          <button type="button" class="carousel-btn" data-carousel-prev="<?= e($sectionId) ?>" aria-label="Previous competitions">
            <i data-lucide="chevron-left"></i>
          </button>
          <button type="button" class="carousel-btn" data-carousel-next="<?= e($sectionId) ?>" aria-label="Next competitions">
            <i data-lucide="chevron-right"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="carousel-wrapper" data-carousel="<?= e($sectionId) ?>">
      <div class="carousel-track stagger-group" tabindex="0" role="region" aria-label="<?= e((string) $category['name']) ?> carousel">
        <?php foreach ($competitions as $idx => $competition): ?>
          <?php
            $cardVariant = 'default';
            $cardIndex = $idx;
            include __DIR__ . '/competition-card.php';
          ?>
        <?php endforeach; ?>
      </div>

      <div class="carousel-progress" role="scrollbar" aria-orientation="horizontal" aria-label="Scroll <?= e((string) $category['name']) ?> competitions">
        <div class="carousel-progress__bar" data-carousel-progress></div>
      </div>
    </div>
  </div>
</section>
