<?php
defined('ROOT') || exit;
/** @var array $a */
$href = url('insights', $a['slug']);
?>
<article class="insight-card reveal">
  <a class="ic-media" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true"><?= pic($a['image'], tr($a, 'title'), ['sizes' => '(max-width: 800px) 100vw, 620px']) ?></a>
  <div class="ic-body">
    <div class="ic-meta"><?php if (tr($a, 'tag')): ?><span class="tag"><?= e(tr($a, 'tag')) ?></span><?php endif; ?><span><?= e(format_date($a['published_at'])) ?></span><span><?= article_read_min($a) ?> <?= e(t('min_read')) ?></span></div>
    <h3><a href="<?= e($href) ?>"><?= e(tr($a, 'title')) ?></a></h3>
    <p><?= e(tr($a, 'excerpt')) ?></p>
    <a class="link-arrow" href="<?= e($href) ?>"><?= e(t('read_more')) ?> <?= si('arrow') ?></a>
  </div>
</article>
