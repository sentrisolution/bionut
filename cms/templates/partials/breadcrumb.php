<?php
defined('ROOT') || exit;
/** @var array $trail [[href, label], ...] */
?>
<nav aria-label="Breadcrumb"><ol class="breadcrumb">
  <li><a href="<?= e(url('home')) ?>"><?= e(t('home')) ?></a></li>
  <?php foreach ($trail as $i => [$href, $label]): ?>
    <?php if ($i < count($trail) - 1): ?><li><a href="<?= e($href) ?>"><?= e($label) ?></a></li><?php else: ?><li aria-current="page"><?= e($label) ?></li><?php endif; ?>
  <?php endforeach; ?>
</ol></nav>
