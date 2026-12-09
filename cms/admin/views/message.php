<?php
defined('ROOT') || exit;
/** @var array $msg */
?>
<div class="toolbar"><a class="btn btn--sm btn--ghost" href="<?= e(admin_url('messages')) ?>"><?= icon('arrow-left') ?>Müraciətlər</a></div>
<div class="panel msg-view">
  <dl>
    <dt>Ad</dt><dd><?= e($msg['name']) ?></dd>
    <?php if ($msg['phone']): ?><dt>Telefon</dt><dd><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $msg['phone'])) ?>"><?= e($msg['phone']) ?></a> · <a href="https://wa.me/<?= e(preg_replace('/\D/', '', $msg['phone'])) ?>" target="_blank">WhatsApp</a></dd><?php endif; ?>
    <?php if ($msg['email']): ?><dt>E-poçt</dt><dd><a href="mailto:<?= e($msg['email']) ?>?subject=<?= rawurlencode('Re: ' . ($msg['subject'] ?: 'Bionut')) ?>"><?= e($msg['email']) ?></a> <a class="btn btn--sm btn--line" style="margin-left:8px" href="mailto:<?= e($msg['email']) ?>?subject=<?= rawurlencode('Re: ' . ($msg['subject'] ?: 'Bionut')) ?>">Cavab yaz</a></dd><?php endif; ?>
    <?php if ($msg['company']): ?><dt>Şirkət</dt><dd><?= e($msg['company']) ?></dd><?php endif; ?>
    <?php if ($msg['country']): ?><dt>Ölkə</dt><dd><?= e($msg['country']) ?></dd><?php endif; ?>
    <?php if ($msg['product']): ?><dt>Məhsul</dt><dd><?= e($msg['product']) ?></dd><?php endif; ?>
    <?php if ($msg['volume']): ?><dt>Təxmini həcm (MT)</dt><dd><?= e($msg['volume']) ?></dd><?php endif; ?>
    <?php if ($msg['subject']): ?><dt>Mövzu</dt><dd><?= e($msg['subject']) ?></dd><?php endif; ?>
    <dt>Mesaj</dt><dd class="msg-body"><?= nl2br(e($msg['message'] ?: '')) ?></dd>
    <dt>Tarix</dt><dd><?= e(date('d.m.Y H:i', strtotime($msg['created_at']))) ?></dd>
    <dt>Dil / səhifə</dt><dd><?= e(strtoupper($msg['lang'])) ?> · <small><?= e($msg['source']) ?></small></dd>
    <dt>IP</dt><dd><small><?= e($msg['ip']) ?></small></dd>
  </dl>
  <form method="post" action="<?= e(admin_url('messages')) ?>">
    <?= csrf_field() ?><input type="hidden" name="ids[]" value="<?= (int)$msg['id'] ?>">
    <button class="btn btn--line" name="bulk" value="unread">Oxunmamış et</button>
    <button class="btn btn--ghost btn--danger-text" name="bulk" value="delete" data-confirm="Silinsin?"><?= icon('trash') ?>Sil</button>
  </form>
</div>
