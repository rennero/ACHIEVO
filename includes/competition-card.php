<?php
declare(strict_types=1);
$variantClass = (($cardVariant ?? 'default') === 'featured') ? ' comp-card--featured' : '';
$staggerIdx = (int) ($cardIndex ?? 0);
$detailHref = url('detail.php?slug=' . urlencode((string) $competition['slug']));
?>
<a
  href="<?= e($detailHref) ?>"
  class="comp-card stagger-item<?= $variantClass ?>"
  style="--stagger-index: <?= $staggerIdx ?>;"
  data-comp-title="<?= e(strtolower((string) $competition['title'])) ?>"
  data-comp-org="<?= e(strtolower((string) $competition['organizer'])) ?>"
  data-comp-category="<?= e((string) $competition['category_slug']) ?>"
  data-comp-format="<?= e((string) $competition['format']) ?>"
>
  <div class="comp-card__media">
    <img
      src="<?= e(asset((string) $competition['poster'])) ?>"
      alt="<?= e((string) $competition['title']) ?> poster"
      class="comp-card__poster"
      loading="lazy"
      width="640"
      height="400"
    >
    <div class="comp-card__vignette" aria-hidden="true"></div>

    <div class="comp-card__badges">
      <span class="comp-badge comp-badge--category"><?= e((string) $competition['category_name']) ?></span>
      <span class="comp-badge comp-badge--format"><?= e((string) $competition['format']) ?></span>
    </div>

    <?php if (($cardVariant ?? 'default') === 'featured'): ?>
      <span class="comp-badge--featured">FEATURED</span>
    <?php endif; ?>
  </div>

  <div class="comp-card__body">
    <h3 class="comp-card__title"><?= e((string) $competition['title']) ?></h3>

    <p class="comp-card__organizer">
      <i data-lucide="building-2" aria-hidden="true"></i>
      <span><?= e((string) $competition['organizer']) ?></span>
    </p>

    <div class="comp-card__footer">
      <span class="comp-card__deadline">
        <i data-lucide="calendar-clock" aria-hidden="true"></i>
        <span>Deadline: <strong><?= e(format_deadline((string) $competition['deadline'])) ?></strong></span>
      </span>
      <span class="comp-card__cta" aria-hidden="true">
        <i data-lucide="arrow-up-right"></i>
      </span>
    </div>
  </div>
</a>
