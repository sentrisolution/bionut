<?php defined('ROOT') || exit; ?>
<section class="page-hero" style="min-height:60vh;display:flex;align-items:center"><div class="wrap">
  <span class="eyebrow">404</span><h1><?= e(t('not_found_h')) ?></h1><p class="lead" style="margin-bottom:32px"><?= e(t('not_found_p')) ?></p>
  <a class="btn btn-primary" href="<?= e(url('home')) ?>"><?= e(t('back_home')) ?> <?= si('arrow') ?></a>
</div></section>
