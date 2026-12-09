<?php
defined('ROOT') || exit;
/** @var array $certs @var array $quality @var array $trail */
$eyebrow = setting('certs_page_eyebrow', true);
$h1 = setting('certs_page_h1', true);
$lead = setting('certs_page_lead', true);
require ROOT . '/templates/partials/page-hero.php';
?>
<section class="section"><div class="wrap">
  <?php foreach ($certs as $c): ?>
  <article class="cert-detail reveal" id="<?= e(cert_anchor($c)) ?>">
    <div class="cert-logo cert-logo-lg"><?= $c['logo'] ? '<img src="' . e(media_url($c['logo'])) . '" alt="' . e($c['code']) . '" loading="lazy" decoding="async">' : '<span>' . e($c['code']) . '</span>' ?></div>
    <div>
      <h2><?= e(tr($c, 'name')) ?></h2>
      <p><?= e(tr($c, 'desc')) ?></p>
      <dl class="cert-meta">
        <div><dt><?= e(t('cert_number')) ?></dt><dd><?= e($c['number'] ?: t('upon_request')) ?></dd></div>
        <div><dt><?= e(t('cert_issuer')) ?></dt><dd><?= e($c['issuer'] ?: t('upon_request')) ?></dd></div>
        <div><dt><?= e(t('cert_valid')) ?></dt><dd><?= e($c['valid'] ?: t('upon_request')) ?></dd></div>
      </dl>
      <div class="cert-actions">
        <?php if ($c['pdf']): ?>
          <a class="btn btn-primary" href="<?= e(media_url($c['pdf'])) ?>" target="_blank" rel="noopener" aria-label="<?= e(tr($c, 'name') . ': ' . t('cert_view') . ' (PDF, ' . t('new_tab') . ')') ?>"><?= si('download') ?> <?= e(t('cert_view')) ?></a>
        <?php else: ?>
          <a class="btn btn-primary" href="<?= e(url('contact', null, null, ['cert' => $c['code']])) ?>"><?= e(t('cert_request')) ?> <?= si('arrow') ?></a>
        <?php endif; ?>
      </div>
    </div>
  </article>
  <?php endforeach; ?>
  <?php $policies = array_filter(pages_all(), fn($x) => (int)$x['on_certs']); if ($policies): ?>
  <div class="policy-band reveal">
    <h2 class="policy-band-h"><?= e(t('policies')) ?></h2>
    <div class="policy-cards">
      <?php foreach ($policies as $pc): ?>
      <a class="policy-card" href="<?= e(page_url($pc['slug'])) ?>">
        <?php if (tr($pc, 'eyebrow')): ?><span class="eyebrow"><?= e(tr($pc, 'eyebrow')) ?></span><?php endif; ?>
        <h3><?= e(tr($pc, 'title')) ?></h3>
        <?php if (tr($pc, 'lead')): ?><p><?= e(tr($pc, 'lead')) ?></p><?php endif; ?>
        <span class="link-arrow"><?= e(t('read_more')) ?> <?= si('arrow') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div></section>
<?php if ($quality): ?>
<section class="section section-cream">
  <div class="wrap">
    <div class="section-head reveal"><div><span class="eyebrow"><?= e(setting('quality_eyebrow', true)) ?></span><h2><?= hl(setting('quality_page_h', true)) ?></h2></div></div>
    <?php $light = true; require ROOT . '/templates/partials/quality.php'; ?>
  </div>
</section>
<?php endif; ?>
<?php require ROOT . '/templates/partials/cta.php'; ?>
