<?php
defined('ROOT') || exit;
/** @var array $state @var array $prefill @var array $products @var array $trail */
$eyebrow = setting('contact_page_eyebrow', true);
$h1 = setting('contact_page_h1', true);
$lead = setting('contact_page_lead', true);
require ROOT . '/templates/partials/page-hero.php';
$old = $state['old'] + $prefill + ['name' => '', 'company' => '', 'email' => '', 'phone' => '', 'country' => '', 'volume' => '', 'product' => '', 'message' => ''];
$field = function (string $id, string $label, string $type = 'text', bool $req = false, string $extra = '') use ($old): string {
    return '<div class="field"><label for="f-' . $id . '">' . e($label) . ($req ? ' <span class="req">*</span>' : '') . '</label>'
        . '<input id="f-' . $id . '" name="' . $id . '" type="' . $type . '" value="' . e($old[$id] ?? '') . '"' . ($req ? ' required' : '') . $extra . '></div>';
};
$recipient = setting('contact_recipient') ?: main_email();
$flashes = flash();
?>
<section class="section section-cream">
  <div class="wrap contact-grid">
    <form class="form" id="enquiry" method="post" action="<?= e(url('contact')) ?>" novalidate data-required="<?= e(t('f_required')) ?>" data-sending="<?= e(t('f_sending')) ?>">
      <h2><?= hl(setting('form_h', true)) ?></h2>
      <?= csrf_field() ?>
      <input type="hidden" name="_ts" value="<?= time() ?>">
      <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="form-grid">
        <?= $field('name', t('f_name'), 'text', true, ' autocomplete="name"') ?>
        <?= $field('company', t('f_company'), 'text', true, ' autocomplete="organization"') ?>
        <?= $field('email', t('f_email'), 'email', true, ' autocomplete="email"') ?>
        <?= $field('phone', t('f_phone'), 'tel', false, ' autocomplete="tel"') ?>
        <?= $field('country', t('f_country'), 'text', false, ' autocomplete="country-name"') ?>
        <?= $field('volume', t('f_volume'), 'text', false, ' inputmode="decimal"') ?>
        <div class="field full"><label for="f-product"><?= e(t('f_product')) ?></label><select id="f-product" name="product">
          <option value=""><?= e(t('f_any')) ?></option>
          <?php foreach ($products as $p): ?><option value="<?= e($p['slug']) ?>"<?= $old['product'] === $p['slug'] ? ' selected' : '' ?>><?= e(tr($p, 'name')) ?></option><?php endforeach; ?>
        </select></div>
        <div class="field full"><label for="f-message"><?= e(t('f_message')) ?> <span class="req">*</span></label><textarea id="f-message" name="message" required placeholder="<?= e(t('f_message_ph')) ?>"><?= e($old['message']) ?></textarea></div>
        <p class="form-msg<?= $flashes ? ' is-ok' : ($state['error'] ? ' is-error' : '') ?>" role="alert"><?= e($flashes ? $flashes[0][1] : $state['error']) ?></p>
      </div>
      <div class="form-foot">
        <button class="btn btn-primary" type="submit"><?= e(t('f_submit')) ?> <?= si('arrow') ?></button>
        <small><?= e(sprintf(t('f_note'), main_email())) ?></small>
      </div>
    </form>
    <aside class="contact-aside">
      <h2><?= e(t('details_h')) ?></h2>
      <ul class="contact-list">
        <li><?= si('pin') ?><div><div class="k"><?= e(t('address')) ?></div><div class="v"><?= e(setting('address', true)) ?></div></div></li>
        <li><?= si('phone') ?><div><div class="k"><?= e(t('phone')) ?></div><div class="v"><?php foreach (phones() as $ph): ?><a href="<?= e(tel($ph)) ?>"><?= e($ph) ?></a><?php endforeach; ?></div></div></li>
        <li><?= si('mail') ?><div><div class="k"><?= e(t('email')) ?></div><div class="v"><?php foreach (emails() as $em): ?><a href="mailto:<?= e($em) ?>"><?= e($em) ?></a><?php endforeach; ?></div></div></li>
        <li><?= si('clock') ?><div><div class="k">GMT+4</div><div class="v"><?= e(setting('hours', true)) ?></div></div></li>
      </ul>
      <p class="muted" style="font-size:.85rem"><?= e(setting('legal_name', true)) ?></p>
    </aside>
  </div>
</section>
<?php if (setting('map_query')): ?>
<div class="map-embed"><iframe src="https://www.google.com/maps?q=<?= e(urlencode(setting('map_query'))) ?>&amp;output=embed" title="<?= e(t('map_title')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
<?php endif; ?>
