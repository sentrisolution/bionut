<?php
defined('ROOT') || exit;
/** @var string|null $ctaImage @var bool|null $ctaForm */
$img = $ctaImage ?? '' ?: setting('cta_image', false, 'assets/img/forklift-pallet.webp');
$withForm = !empty($ctaForm) && setting('cta_form', false, '1') === '1';
?>
<section class="cta-wrap">
  <div class="wrap">
    <div class="cta reveal">
      <div class="cta-body">
        <span class="eyebrow"><?= e(t('contact_btn')) ?></span>
        <h2><?= hl(setting('cta_h', true)) ?></h2>
        <p><?= e(setting('cta_p', true)) ?></p>
        <?php if ($withForm): ?>
        <form class="cta-form enquiry" method="post" action="<?= e(url('contact')) ?>" novalidate data-required="<?= e(t('f_required')) ?>" data-sending="<?= e(t('f_sending')) ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="_ts" value="<?= time() ?>">
          <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          <div class="field"><label class="sr-only" for="q-name"><?= e(t('f_name')) ?></label><input id="q-name" name="name" type="text" required autocomplete="name" placeholder="<?= e(t('f_name')) ?> *"></div>
          <div class="field"><label class="sr-only" for="q-company"><?= e(t('f_company')) ?></label><input id="q-company" name="company" type="text" required autocomplete="organization" placeholder="<?= e(t('f_company')) ?> *"></div>
          <div class="field full"><label class="sr-only" for="q-email"><?= e(t('f_email')) ?></label><input id="q-email" name="email" type="email" required autocomplete="email" placeholder="<?= e(t('f_email')) ?> *"></div>
          <div class="field full"><label class="sr-only" for="q-message"><?= e(t('f_message')) ?></label><textarea id="q-message" name="message" required rows="3" placeholder="<?= e(t('f_message_ph')) ?>"></textarea></div>
          <p class="form-msg" role="alert"></p>
          <button class="btn btn-accent full" type="submit"><?= e(t('request_quote')) ?> <?= si('arrow') ?></button>
        </form>
        <?php else: ?>
        <div class="cta-actions">
          <a class="btn btn-accent" href="<?= e(url('contact')) ?>"><?= e(t('request_quote')) ?> <?= si('arrow') ?></a>
          <a class="btn btn-outline" href="<?= e(url('products')) ?>"><?= e(t('all_products')) ?></a>
        </div>
        <?php endif; ?>
        <div class="cta-contacts"><?php foreach (phones() as $ph): ?><a href="<?= e(tel($ph)) ?>"><?= si('phone') ?><?= e($ph) ?></a><?php endforeach; ?><a href="mailto:<?= e(main_email()) ?>"><?= si('mail') ?><?= e(main_email()) ?></a></div>
      </div>
      <div class="cta-media"><?= pic($img, 'Bionut', ['sizes' => '(max-width: 860px) 100vw, 50vw']) ?><span class="cta-tag"><?= e(setting('tagline', true)) ?></span></div>
    </div>
  </div>
</section>
