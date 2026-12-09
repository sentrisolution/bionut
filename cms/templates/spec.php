<?php
defined('ROOT') || exit;
/** @var array $p  Bionut blankında çap üçün məhsul spesifikasiyası */
$l = lang();
$name = tr($p, 'name');
$sections = spec_sections($p);
$info = spec_info($p);
$logo = setting('logo', false, 'assets/brand/bionut-logo.png');
$docNo = 'BN-SPEC-' . strtoupper(substr(preg_replace('/[^a-z0-9]/', '', $p['slug']), 0, 14));
?><!doctype html>
<html lang="<?= $l ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= e($name . ' | ' . t('spec_doc') . ' | Bionut') ?></title>
<link rel="icon" href="<?= e(media_url(setting('favicon', false, $logo))) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700&display=swap">
<style>
  @page { size: A4; margin: 0; }
  * { box-sizing: border-box; }
  html { background: #E8DFD0; }
  body { margin: 0; font: 400 10pt/1.45 Inter, Arial, sans-serif; color: #2C1810; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  .toolbar { position: sticky; top: 0; z-index: 2; display: flex; gap: 10px; justify-content: center; padding: 14px; background: #2C1810; }
  .toolbar button, .toolbar a { font: 600 13px Inter, sans-serif; border: 1px solid #C59B5F; background: #C59B5F; color: #2C1810; padding: 10px 18px; cursor: pointer; text-decoration: none; display: inline-flex; gap: 8px; align-items: center; }
  .toolbar a { background: transparent; color: #FAF7F2; border-color: rgba(250,247,242,.3); }
  .toolbar svg { width: 16px; height: 16px; }
  .sheet { width: 210mm; min-height: 297mm; margin: 24px auto; background: #fff; display: flex; flex-direction: column; box-shadow: 0 20px 50px -20px rgba(44,24,16,.35); }
  .head { display: flex; align-items: center; gap: 14px; padding: 12mm 14mm 8mm; background: #FAF7F2; border-bottom: 2px solid #C59B5F; }
  .head img { width: 17mm; height: auto; }
  .head .brand strong { display: block; font: 700 15pt/1 Montserrat, sans-serif; letter-spacing: .08em; }
  .head .brand span { font-size: 8pt; color: #6b5a50; }
  .head .doc { margin-left: auto; text-align: right; font-size: 7.5pt; color: #6b5a50; line-height: 1.6; }
  .head .doc b { display: block; color: #8A6532; letter-spacing: .14em; font-size: 7.5pt; }
  .body { padding: 9mm 14mm 6mm; flex: 1; }
  h1 { font: 700 18pt/1.15 Montserrat, sans-serif; margin: 0 0 3mm; }
  .lead { color: #5a4a40; margin: 0 0 6mm; max-width: 165mm; }
  .info { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; border: 1px solid #E3D9C9; margin: 0 0 6mm; }
  .info div { padding: 2.5mm 3.5mm; border-right: 1px solid #E3D9C9; }
  .info div:last-child { border-right: 0; }
  .info dt { font-size: 6.8pt; letter-spacing: .12em; text-transform: uppercase; color: #8A6532; font-weight: 700; }
  .info dd { margin: 0; font-weight: 600; }
  .cap { font-size: 7pt; letter-spacing: .16em; text-transform: uppercase; color: #8A6532; font-weight: 700; margin: 0 0 2mm; }
  table { width: 100%; border-collapse: collapse; font-size: 8.4pt; }
  th, td { text-align: left; vertical-align: top; padding: 1.7mm 2.4mm; border-bottom: 1px solid #EDE5D8; }
  thead th { background: #2C1810; color: #FAF7F2; font-size: 7pt; letter-spacing: .1em; text-transform: uppercase; font-weight: 700; border: 0; }
  tbody th { font-weight: 600; width: 34%; }
  td:last-child { color: #6b5a50; white-space: nowrap; }
  tr.grp th { background: #F3EDE3; color: #2C1810; font-size: 7.2pt; letter-spacing: .12em; text-transform: uppercase; padding-top: 2.2mm; }
  .simple th { width: 32%; color: #6b5a50; font-weight: 500; }
  .simple td { font-weight: 600; white-space: normal; color: #2C1810; }
  tr { page-break-inside: avoid; }
  .note { margin-top: 5mm; font-size: 7.5pt; color: #7a6a60; }
  .foot { background: #2D4F36; color: #E9E6DF; padding: 6mm 14mm; font-size: 7.6pt; line-height: 1.6; }
  .foot strong { color: #FAF7F2; font-size: 8.4pt; display: block; }
  .foot .c { color: #C59B5F; }
  @media print { html { background: #fff; } .toolbar { display: none; } .sheet { margin: 0; box-shadow: none; } }
  @media screen and (max-width: 840px) { .sheet { width: 100%; margin: 0; min-height: 0; } .body { overflow-x: auto; padding: 6mm 4mm; } .head { padding: 6mm 4mm; } table { font-size: 9pt; } tbody th { width: auto; } .info { grid-template-columns: 1fr 1fr; } td:last-child { white-space: normal; } }
</style>
</head>
<body>
<div class="toolbar">
  <button type="button" onclick="window.print()"><?= si('print') ?> <?= e(t('print_spec')) ?></button>
  <a href="<?= e(url('products', $p['slug'])) ?>"><?= e($name) ?></a>
</div>
<div class="sheet">
  <header class="head">
    <img src="<?= e(media_url($logo)) ?>" alt="Bionut">
    <div class="brand"><strong>BIONUT</strong><span><?= e(plain(setting('home_h1', true))) ?></span></div>
    <div class="doc"><b><?= e(up(t('spec_doc'))) ?></b><?= e($docNo) ?><br><?= date('d.m.Y') ?></div>
  </header>
  <div class="body">
    <h1><?= e($name) ?></h1>
    <p class="lead"><?= e(tr($p, 'long') ?: tr($p, 'short')) ?></p>
    <?php if ($info): ?>
      <dl class="info"><?php foreach ($info as [$k, $v]): ?><div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div><?php endforeach; ?></dl>
    <?php endif; ?>
    <?php if ($sections): ?>
      <table>
        <thead><tr><th><?= e(t('spec_param')) ?></th><th><?= e(t('spec_result')) ?></th><th><?= e(t('spec_norm')) ?></th><th><?= e(t('spec_method')) ?></th></tr></thead>
        <?php foreach ($sections as $sec): ?><tbody>
          <?php if ($sec['title'] !== ''): ?><tr class="grp"><th colspan="4"><?= e($sec['title']) ?></th></tr><?php endif; ?>
          <?php foreach ($sec['rows'] as $r): ?><tr><th><?= e($r[0] ?? '') ?></th><td><?= e($r[1] ?? '') ?></td><td><?= e($r[2] ?? '') ?></td><td><?= e($r[3] ?? '') ?></td></tr><?php endforeach; ?>
        </tbody><?php endforeach; ?>
      </table>
    <?php else: ?>
      <p class="cap"><?= e(t('spec_table')) ?></p>
      <table class="simple">
        <?php foreach (product_rows($p) as [$k, $v]): ?><tr><th><?= e($k) ?></th><td><?= e($v) ?></td></tr><?php endforeach; ?>
        <?php if ($apps = lines_to_array(tr($p, 'apps'))): ?><tr><th><?= e(t('applications')) ?></th><td><?= e(implode(', ', $apps)) ?></td></tr><?php endif; ?>
        <tr><th><?= e(setting('moq_title', true)) ?></th><td><?= e(setting('moq', true)) ?></td></tr>
      </table>
    <?php endif; ?>
    <?php if (setting('spec_note', true)): ?><p class="note"><?= e(setting('spec_note', true)) ?></p><?php endif; ?>
  </div>
  <footer class="foot">
    <strong><?= e(setting('legal_name', true)) ?></strong>
    <?= e(setting('address', true)) ?><br>
    <?= e(implode('  |  ', phones())) ?>  |  <?= e(main_email()) ?>  |  bionut.az<br>
    <span class="c"><?= e(setting('copyright')) ?></span>
  </footer>
</div>
</body>
</html>
