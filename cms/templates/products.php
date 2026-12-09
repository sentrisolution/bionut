<?php
defined('ROOT') || exit;
/** @var array $products @var array $trail */
$eyebrow = setting('products_page_eyebrow', true);
$h1 = setting('products_page_h1', true);
$lead = setting('products_page_lead', true);
require ROOT . '/templates/partials/page-hero.php';
?>
<section class="section section-cream"><div class="wrap"><div class="product-grid"><?php foreach ($products as $i => $p) require ROOT . '/templates/partials/product-card.php'; ?></div></div></section>
<section class="section">
  <div class="wrap split">
    <div class="reveal">
      <span class="eyebrow"><?= e(t('spec_table')) ?></span>
      <h2><?= hl(setting('custom_h', true)) ?></h2>
      <p class="lead" style="margin:24px 0 36px"><?= e(setting('custom_p', true)) ?></p>
      <div class="moq" style="margin-bottom:36px"><strong><?= e(setting('moq_title', true)) ?></strong><?= e(setting('moq', true)) ?></div>
      <a class="btn btn-primary" href="<?= e(url('contact')) ?>"><?= e(t('request_quote')) ?> <?= si('arrow') ?></a>
    </div>
    <div class="split-media reveal reveal-d1">
      <div class="m1"><?= pic(setting('custom_image', false, 'assets/img/big-bags-hall.webp'), 'Bionut big bags in warehouse', ['sizes' => '(max-width: 900px) 92vw, 600px']) ?></div>
      <?php if (setting('custom_image2')): ?><div class="m2"><?= pic(setting('custom_image2'), 'Bionut hazelnut kernels and hazelnut flour', ['sizes' => '280px']) ?></div><?php endif; ?>
    </div>
  </div>
</section>
