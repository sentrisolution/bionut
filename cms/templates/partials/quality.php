<?php
defined('ROOT') || exit;
/** @var array $quality @var bool $light */
?>
<div class="quality-grid<?= !empty($light) ? ' light-quality' : '' ?>">
  <?php foreach ($quality as $i => $q): ?><div class="q-item reveal reveal-d<?= $i % 3 ?>"><span class="ico"><?= si($q['icon'] ?: 'lab') ?></span><div><h3><?= e(tr($q, 'title')) ?></h3><p><?= e(tr($q, 'text')) ?></p></div></div><?php endforeach; ?>
</div>
