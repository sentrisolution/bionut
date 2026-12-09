<?php
defined('ROOT') || exit;
/** @var array $trail @var string $eyebrow @var string $h1 @var string $lead */
?>
<section class="page-hero">
  <div class="wrap">
    <?php require ROOT . '/templates/partials/breadcrumb.php'; ?>
    <div class="page-hero-grid">
      <div><span class="eyebrow"><?= e($eyebrow) ?></span><h1><?= hl($h1) ?></h1></div>
      <div><p class="lead"><?= e($lead) ?></p></div>
    </div>
  </div>
</section>
