<?php
defined('ROOT') || exit;
/** @var array $facts @var array $values @var array $team @var array $markets @var array $trail */
$eyebrow = setting('about_eyebrow', true);
$h1 = setting('about_h1', true);
$lead = setting('about_lead', true);
require ROOT . '/templates/partials/page-hero.php';
$gallery = images_of(setting('about_gallery'));
$mission = setting('about_mission', true);
$vision = setting('about_vision', true);
?>
<div class="banner-img"><?= pic(setting('about_banner', false, 'assets/img/orchard-rows.webp'), 'Hazelnut orchard rows in Gabala', ['sizes' => '100vw', 'priority' => true]) ?></div>

<section class="section">
  <div class="wrap">
    <?php if ($facts): ?>
    <div class="facts" style="margin-bottom:clamp(56px,8vw,96px)">
      <?php foreach ($facts as $i => $f): ?><div class="fact reveal reveal-d<?= $i % 4 ?>"><strong><?= e($f['number']) ?></strong><span><?= e(tr($f, 'label')) ?></span></div><?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="section-head reveal" style="margin-bottom:40px"><div><span class="eyebrow">2005 / <?= date('Y') ?></span><h2><?= hl(setting('about_story_h', true)) ?></h2></div></div>
    <div class="story reveal"><?= setting('about_story', true) ?></div>
  </div>
</section>

<?php if (count($gallery) >= 3): ?>
<section class="section" style="padding-top:0">
  <div class="wrap gallery-strip">
    <figure class="reveal"><?= pic($gallery[0], 'Bionut orchards', ['sizes' => '(max-width: 760px) 100vw, 50vw']) ?></figure>
    <figure class="reveal reveal-d1"><?= pic($gallery[1], 'Bionut orchards', ['sizes' => '(max-width: 760px) 50vw, 25vw']) ?></figure>
    <figure class="reveal reveal-d2"><?= pic($gallery[2], 'Bionut orchards', ['sizes' => '(max-width: 760px) 50vw, 25vw']) ?></figure>
  </div>
</section>
<?php endif; ?>

<?php if ($mission || $vision): ?>
<section class="section section-cream">
  <div class="wrap">
    <div class="section-head reveal"><div><span class="eyebrow">Bionut</span><h2><?= hl(t('mission_vision')) ?></h2></div></div>
    <div class="mv-grid">
      <?php if ($mission): ?><article class="mv-card reveal"><h3><?= e(setting('about_mission_h', true)) ?></h3><p><?= e($mission) ?></p></article><?php endif; ?>
      <?php if ($vision): ?><article class="mv-card reveal reveal-d1"><h3><?= e(setting('about_vision_h', true)) ?></h3><p><?= e($vision) ?></p></article><?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($values): ?>
<section class="section section-choc on-dark">
  <div class="wrap">
    <div class="section-head reveal"><div><span class="eyebrow light">Bionut</span><h2><?= hl(setting('about_values_h', true)) ?></h2></div></div>
    <div class="values values-<?= count($values) ?>">
      <?php foreach ($values as $i => $v): ?><div class="value reveal reveal-d<?= $i % 4 ?>"><h3><?= e(tr($v, 'title')) ?></h3><p><?= e(tr($v, 'text')) ?></p></div><?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($team): ?>
<section class="section<?= ($mission || $vision) ? '' : ' section-cream' ?>">
  <div class="wrap">
    <div class="section-head reveal"><div><span class="eyebrow"><?= e(setting('about_team_eyebrow', true)) ?></span><h2><?= hl(setting('about_team_h', true)) ?></h2></div><p><?= e(setting('legal_name', true)) ?></p></div>
    <div class="team">
      <?php foreach ($team as $m):
        $nm = tr($m, 'name');
        $ini = '';
        foreach (preg_split('/\s+/u', $nm) as $w) $ini .= mb_substr($w, 0, 1);
        ?>
        <div class="member reveal">
          <?php if ($m['photo']): ?><div class="avatar avatar-photo"><?= pic($m['photo'], $nm, ['sizes' => '64px']) ?></div><?php else: ?><div class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($ini, 0, 2))) ?></div><?php endif; ?>
          <div>
            <h3><?= e($nm) ?></h3><div class="role"><?= e(tr($m, 'role')) ?></div>
            <?php if ($m['email']): ?><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a><?php endif; ?>
            <?php if ($m['phone']): ?><a href="<?= e(tel($m['phone'])) ?>"><?= e($m['phone']) ?></a><?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($markets) require ROOT . '/templates/partials/markets.php'; ?>
<?php require ROOT . '/templates/partials/cta.php'; ?>
