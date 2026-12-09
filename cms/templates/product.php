<?php
defined('ROOT') || exit;
/** @var array $p @var int $index @var array $related @var array $trail */
$name = tr($p, 'name');
$imgs = array_merge([$p['image']], images_of($p['gallery']));
$sections = spec_sections($p);
$info = spec_info($p);
$apps = lines_to_array(tr($p, 'apps'));
?>
<section class="page-hero pd-hero">
  <div class="wrap"><?php require ROOT . '/templates/partials/breadcrumb.php'; ?></div>
</section>
<section class="section section-cream pd-section">
  <div class="wrap pd">
    <div class="pd-gallery">
      <div class="pd-main"><?= pic($p['image'], $name, ['sizes' => '(max-width: 900px) 100vw, 620px', 'priority' => true]) ?></div>
      <?php if (count($imgs) > 1): ?>
      <div class="pd-thumbs">
        <?php foreach ($imgs as $i => $im): ?><button type="button" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" data-alt="<?= e($name) ?>" aria-label="<?= e($name . ' ' . ($i + 1)) ?>"><?= pic($im, '', ['sizes' => '96px']) ?></button><?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <div class="pd-info">
      <span class="eyebrow"><?= e(setting('products_page_eyebrow', true)) ?></span>
      <h1><?= e($name) ?></h1>
      <p class="lead"><?= e(tr($p, 'long')) ?></p>
      <table class="spec-table"><caption><?= e(t('spec_table')) ?></caption>
        <?php foreach (product_rows($p) as [$k, $v]): ?><tr><th scope="row"><?= e($k) ?></th><td><?= e($v) ?></td></tr><?php endforeach; ?>
      </table>
      <?php if ($apps): ?><div class="pd-block"><h2><?= e(t('applications')) ?></h2><ul class="chips"><?php foreach ($apps as $ap): ?><li><?= e($ap) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      <div class="pd-actions">
        <a class="btn btn-primary" href="<?= e(url('contact', null, null, ['product' => $p['slug']])) ?>"><?= e(t('request_quote')) ?> <?= si('arrow') ?></a>
        <a class="btn btn-outline" href="<?= e(spec_href($p)) ?>" target="_blank" rel="noopener"><?= si('download') ?> <?= e(t('download_spec')) ?></a>
      </div>
      <div class="moq"><strong><?= e(setting('moq_title', true)) ?></strong><?= e(setting('moq', true)) ?></div>
    </div>
  </div>
</section>

<?php if ($sections): ?>
<section class="section spec-section" id="specification">
  <div class="wrap">
    <div class="section-head reveal">
      <div><span class="eyebrow"><?= e(t('spec_table')) ?></span><h2><?= hl(t('spec_full')) ?></h2></div>
      <div class="head-actions"><a class="link-arrow" href="<?= e(spec_href($p)) ?>" target="_blank" rel="noopener"><?= e(t('download_spec')) ?> <?= si('arrow') ?></a></div>
    </div>
    <?php if ($info): ?>
    <dl class="spec-info reveal"><?php foreach ($info as [$k, $v]): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach; ?></dl>
    <?php endif; ?>
    <div class="spec-full reveal">
      <table>
        <thead><tr><th scope="col"><?= e(t('spec_param')) ?></th><th scope="col"><?= e(t('spec_result')) ?></th><th scope="col"><?= e(t('spec_norm')) ?></th><th scope="col"><?= e(t('spec_method')) ?></th></tr></thead>
        <?php foreach ($sections as $sec): ?>
          <tbody>
            <?php if ($sec['title'] !== ''): ?><tr class="spec-group"><th colspan="4" scope="colgroup"><?= e($sec['title']) ?></th></tr><?php endif; ?>
            <?php foreach ($sec['rows'] as $r): ?>
              <tr><th scope="row" data-label="<?= e(t('spec_param')) ?>"><?= e($r[0] ?? '') ?></th><td data-label="<?= e(t('spec_result')) ?>"><?= e($r[1] ?? '') ?></td><td data-label="<?= e(t('spec_norm')) ?>"><?= e($r[2] ?? '') ?></td><td data-label="<?= e(t('spec_method')) ?>"><?= e($r[3] ?? '') ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($related): ?>
<section class="section<?= $sections ? ' section-cream' : '' ?>">
  <div class="wrap">
    <div class="section-head reveal"><div><span class="eyebrow"><?= e(setting('products_page_eyebrow', true)) ?></span><h2><?= hl(t('related')) ?></h2></div>
      <div class="head-actions"><a class="link-arrow" href="<?= e(url('products')) ?>"><?= e(t('all_products')) ?> <?= si('arrow') ?></a></div></div>
    <div class="product-grid"><?php
      $allIdx = [];
      foreach (products_all() as $k => $r) $allIdx[$r['id']] = $k;
      foreach ($related as $p) { $i = $allIdx[$p['id']] ?? 0; require ROOT . '/templates/partials/product-card.php'; } ?></div>
  </div>
</section>
<?php endif; ?>
<?php $ctaImage = 'assets/img/warehouse-pallets.webp'; require ROOT . '/templates/partials/cta.php'; ?>
