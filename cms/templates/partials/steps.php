<?php
defined('ROOT') || exit;
/** @var array $steps */
?>
<div class="steps">
  <?php foreach ($steps as $i => $s): ?>
  <div class="step reveal reveal-d<?= $i % 4 ?>">
    <div class="step-media"><?= pic($s['image'], tr($s, 'title'), ['sizes' => '(max-width: 560px) 100vw, (max-width: 1000px) 50vw, 320px']) ?></div>
    <h3><?= e(tr($s, 'title')) ?></h3>
    <div class="step-sub"><?= e(tr($s, 'subtitle')) ?></div>
    <p><?= e(tr($s, 'text')) ?></p>
  </div>
  <?php endforeach; ?>
</div>
