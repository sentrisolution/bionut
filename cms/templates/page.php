<?php
defined('ROOT') || exit;
/** @var array $pg @var array $trail */
$title = tr($pg, 'title');
$info = [];
foreach (lines_to_array(tr($pg, 'doc_info')) as $line) {
    $parts = array_map('trim', explode(':', $line, 2));
    if ($parts[0] !== '') $info[] = [$parts[0], $parts[1] ?? ''];
}
?>
<section class="article-hero page-doc-hero">
  <div class="wrap">
    <?php require ROOT . '/templates/partials/breadcrumb.php'; ?>
    <?php if (tr($pg, 'eyebrow')): ?><span class="eyebrow"><?= e(tr($pg, 'eyebrow')) ?></span><?php endif; ?>
    <h1><?= e($title) ?></h1>
    <?php if (tr($pg, 'lead')): ?><p class="lead"><?= e(tr($pg, 'lead')) ?></p><?php endif; ?>
  </div>
</section>
<section class="section">
  <div class="wrap doc-layout">
    <div class="prose doc-body"><?= tr($pg, 'body') ?></div>
    <?php if ($info || $pg['file']): ?>
    <aside class="doc-aside">
      <?php if ($info): ?><dl class="doc-info">
        <?php foreach ($info as [$k, $v]): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach; ?>
      </dl><?php endif; ?>
      <div class="doc-actions">
        <?php if ($pg['file']): ?><a class="btn btn-primary" href="<?= e(media_url($pg['file'])) ?>" target="_blank" rel="noopener"><?= si('download') ?> <?= e(t('doc_download')) ?></a><?php endif; ?>
        <button class="btn btn-outline js-print" type="button"><?= e(t('doc_print')) ?></button>
      </div>
    </aside>
    <?php endif; ?>
  </div>
</section>
<?php require ROOT . '/templates/partials/cta.php'; ?>
