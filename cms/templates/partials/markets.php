<?php
defined('ROOT') || exit;
/** @var array $markets */
?>
<section class="section section-cream" id="markets">
  <div class="wrap markets">
    <div class="reveal">
      <span class="eyebrow"><?= e(setting('markets_eyebrow', true)) ?></span>
      <h2><?= hl(setting('markets_h', true)) ?></h2>
      <p class="lead" style="margin-top:20px"><?= e(setting('markets_p', true)) ?></p>
      <ul class="market-list">
        <?php foreach ($markets as $mk): ?><li><button type="button" data-code="<?= e($mk['code']) ?>"><span><?= e(tr($mk, 'name')) ?></span><span><?= e($mk['code']) ?></span></button></li><?php endforeach; ?>
      </ul>
      <div class="origin-note"><i></i><?= e(setting('markets_origin', true)) ?></div>
    </div>
    <div class="reveal reveal-d1"><?= world_map($markets) ?></div>
  </div>
</section>
