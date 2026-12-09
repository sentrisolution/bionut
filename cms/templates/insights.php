<?php
defined('ROOT') || exit;
/** @var array $articles @var array $trail */
$eyebrow = setting('insights_page_eyebrow', true);
$h1 = setting('insights_page_h1', true);
$lead = setting('insights_page_lead', true);
require ROOT . '/templates/partials/page-hero.php';
?>
<section class="section section-cream"><div class="wrap"><div class="insight-grid"><?php foreach ($articles as $a) require ROOT . '/templates/partials/insight-card.php'; ?></div></div></section>
<?php require ROOT . '/templates/partials/cta.php'; ?>
