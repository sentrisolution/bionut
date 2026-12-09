<?php
defined('ROOT') || exit;
/** @var array $counts @var int $unread @var array $messages @var array $missing */
$labels = ['products' => ['Məhsullar', 'box'], 'articles' => ['Məqalələr', 'pen'], 'certificates' => ['Sertifikatlar', 'award'], 'slides' => ['Slaydlar', 'image'], 'steps' => ['Mərhələlər', 'layers'], 'team' => ['Komanda', 'users']];
?>
<div class="cards">
  <a class="stat-card stat-card--accent" href="<?= e(admin_url('messages')) ?>"><?= icon('inbox') ?><div><b><?= $unread ?></b><span>Oxunmamış sorğu</span></div></a>
  <?php foreach ($counts as $k => $n): ?>
    <a class="stat-card" href="<?= e(admin_url('list', ['e' => $k])) ?>"><?= icon($labels[$k][1]) ?><div><b><?= $n ?></b><span><?= e($labels[$k][0]) ?></span></div></a>
  <?php endforeach; ?>
</div>

<div class="grid-2">
  <section class="panel">
    <div class="panel__head"><h2>Son qiymət sorğuları</h2><a href="<?= e(admin_url('messages')) ?>">Hamısı →</a></div>
    <?php if (!$messages): ?><p class="muted">Hələ sorğu yoxdur. Saytdakı formadan göndərilən sorğular burada və <?= e(setting('contact_recipient', false, 'info@bionut.az')) ?> ünvanında görünəcək.</p><?php endif; ?>
    <ul class="msg-list">
      <?php foreach ($messages as $m): ?>
        <li class="<?= $m['is_read'] ? '' : 'is-unread' ?>"><a href="<?= e(admin_url('message', ['id' => $m['id']])) ?>">
          <b><?= e($m['name']) ?><?= $m['company'] ? ' · ' . e($m['company']) : '' ?></b><span><?= e($m['product'] ?: ($m['email'] ?: $m['phone'])) ?></span><small><?= e(date('d.m.Y H:i', strtotime($m['created_at']))) ?> · <?= e(strtoupper($m['lang'])) ?></small>
        </a></li>
      <?php endforeach; ?>
    </ul>
  </section>
  <section class="panel">
    <div class="panel__head"><h2>Tez keçidlər</h2></div>
    <div class="quick">
      <a href="<?= e(admin_url('list', ['e' => 'products'])) ?>"><?= icon('box') ?>Məhsullar və spesifikasiyalar</a>
      <a href="<?= e(admin_url('edit', ['e' => 'articles'])) ?>"><?= icon('plus') ?>Yeni məqalə</a>
      <a href="<?= e(admin_url('settings')) ?>#contact"><?= icon('phone') ?>Əlaqə məlumatları və e-poçt</a>
      <a href="<?= e(admin_url('settings')) ?>#about"><?= icon('file') ?>Haqqımızda səhifəsi</a>
      <a href="<?= e(admin_url('list', ['e' => 'slides'])) ?>"><?= icon('image') ?>Ana səhifə slayderi</a>
      <a href="<?= e(admin_url('list', ['e' => 'certificates'])) ?>"><?= icon('award') ?>Sertifikatlar</a>
      <a href="<?= e(admin_url('translations')) ?>"><?= icon('translate') ?>İnterfeys mətnləri</a>
      <a href="<?= e(admin_url('list', ['e' => 'menu_items'])) ?>"><?= icon('menu') ?>Menyu</a>
    </div>
    <div class="panel__head" style="margin-top:22px"><h2>Tərcümə vəziyyəti</h2></div>
    <p class="muted">Tərcüməsi olmayan məhsul və məqalə: EN <b><?= $missing['en'] ?></b>, RU <b><?= $missing['ru'] ?></b><br><small>Tərcümə boş olduqda həmin dildə Azərbaycan dilindəki mətn göstərilir.</small></p>
  </section>
</div>
