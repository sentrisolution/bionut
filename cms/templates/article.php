<?php
defined('ROOT') || exit;
/** @var array $a @var array $others @var array $trail */
$title = tr($a, 'title');
$sources = [];
foreach (lines_to_array($a['sources']) as $line) {
    $parts = array_map('trim', explode('|', $line, 2));
    $sources[] = [$parts[0], $parts[1] ?? ''];
}
$article = $a;
?>
<section class="article-hero">
  <div class="wrap">
    <?php require ROOT . '/templates/partials/breadcrumb.php'; ?>
    <div class="ic-meta"><?php if (tr($a, 'tag')): ?><span class="tag"><?= e(tr($a, 'tag')) ?></span><?php endif; ?><span><?= e(format_date($a['published_at'])) ?></span><span><?= article_read_min($a) ?> <?= e(t('min_read')) ?></span></div>
    <h1><?= e($title) ?></h1>
    <p class="lead"><?= e(tr($a, 'excerpt')) ?></p>
    <?php if ($a['image']): ?><div class="article-cover"><?= pic($a['image'], $title, ['sizes' => '100vw', 'priority' => true]) ?></div><?php endif; ?>
  </div>
</section>
<section class="section">
  <div class="wrap">
    <div class="prose"><?= tr($a, 'body') ?></div>
    <?php if ($sources): ?>
    <div class="sources"><h2><?= e(t('sources')) ?></h2><ol>
      <?php foreach ($sources as [$st, $su]): ?><li><?= e($st) ?><?php if ($su): ?>: <a href="<?= e($su) ?>" target="_blank" rel="noopener"><?= e($su) ?></a><?php endif; ?></li><?php endforeach; ?>
    </ol></div>
    <?php endif; ?>
  </div>
</section>
<?php if ($others): ?>
<section class="section section-cream">
  <div class="wrap">
    <div class="section-head"><div><span class="eyebrow"><?= e(setting('insights_title', true)) ?></span><h2><?= hl(setting('insights_h', true)) ?></h2></div>
      <div class="head-actions"><a class="link-arrow" href="<?= e(url('insights')) ?>"><?= e(t('back_insights')) ?> <?= si('arrow') ?></a></div></div>
    <div class="insight-grid"><?php foreach ($others as $a) require ROOT . '/templates/partials/insight-card.php'; ?></div>
  </div>
</section>
<?php endif; ?>
