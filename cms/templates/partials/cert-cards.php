<?php
defined('ROOT') || exit;
/** @var array $certs */
?>
<div class="cert-row">
  <?php foreach ($certs as $i => $c): [$href, $isDoc] = cert_href($c);
    $label = tr($c, 'name') . ': ' . t('cert_view') . ($isDoc ? ' (PDF, ' . t('new_tab') . ')' : ''); ?>
  <a class="cert-card reveal reveal-d<?= $i % 4 ?>" href="<?= e($href) ?>"<?= $isDoc ? ' target="_blank" rel="noopener"' : '' ?> aria-label="<?= e($label) ?>">
    <div class="cert-logo"><?= $c['logo'] ? '<img src="' . e(media_url($c['logo'])) . '" alt="' . e($c['code']) . '"' . (($d = img_dims($c['logo']))[0] ? ' width="' . $d[0] . '" height="' . $d[1] . '"' : '') . ' loading="lazy" decoding="async">' : '<span>' . e($c['code']) . '</span>' ?></div>
    <h3><?= e(tr($c, 'name')) ?></h3>
    <p><?= e(tr($c, 'desc')) ?></p>
    <span class="link-arrow"><?= e(t('cert_view')) ?> <?= si('arrow') ?></span>
  </a>
  <?php endforeach; ?>
</div>
