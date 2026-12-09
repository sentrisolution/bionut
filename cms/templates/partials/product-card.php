<?php
defined('ROOT') || exit;
/** @var array $p @var int $i */
$href = url('products', $p['slug']);
$pcm = array_filter([trim((string)$p['moisture']) ? t('moisture') . ' ' . trim((string)$p['moisture']) : '', trim((string)$p['sizes']) !== '' ? sizes_text($p) : '']);
?>
<article class="product-card reveal reveal-d<?= $i % 3 ?>">
  <a class="pc-media" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true"><?= pic($p['image'], tr($p, 'name'), ['sizes' => '(max-width: 620px) 100vw, (max-width: 1000px) 50vw, 420px']) ?></a>
  <div class="pc-body">
    <div class="pc-text">
      <h3><a href="<?= e($href) ?>"><?= e(tr($p, 'name')) ?></a></h3>
      <p><?= e(tr($p, 'short')) ?></p>
      <?php if ($pcm): ?><div class="pc-meta"><?php foreach ($pcm as $pcm_i): ?><span><?= e($pcm_i) ?></span><?php endforeach; ?></div><?php endif; ?>
    </div>
    <a class="circ" href="<?= e($href) ?>" aria-label="<?= e(t('view_product') . ': ' . tr($p, 'name')) ?>"><?= si('chev') ?></a>
  </div>
</article>
