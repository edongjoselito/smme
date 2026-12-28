<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * The page behind every error page. Styles are in assets/error.css.
 *
 * $status_code, $heading, $message (HTML), and $detail (HTML, developers only).
 * It must work when almost nothing else does, so it uses no helper or database.
 */
$base  = htmlspecialchars((string) config_item('base_url'), ENT_QUOTES, 'UTF-8');
$admin = preg_match('~/(admin|auth|settings)(/|$)~i', (string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH)) === 1;
$retry = in_array((int) $status_code, array(429, 500, 503), TRUE);

// The shield stands in for the first zero of the number: 4(0)4.
$logo  = '<span class="error__shield"><img src="'.$base.'assets/smme-logo.svg" alt="" width="136" height="136" /></span>';
$code  = preg_replace('/0/', $logo, (string) (int) $status_code, 1, $has_zero);
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex" />
  <meta name="theme-color" content="#123b4a" />
  <title><?= $heading ?> — SDO Davao Oriental SMME Portal</title>
  <link rel="icon" href="<?= $base ?>favicon.ico?v=1" sizes="32x32" />
  <link rel="icon" href="<?= $base ?>assets/favicon.svg?v=1" type="image/svg+xml" />
  <link rel="apple-touch-icon" href="<?= $base ?>assets/apple-touch-icon.png?v=1" />
  <link rel="stylesheet" href="<?= $base ?>assets/error.css?v=3" />
</head>
<body class="error">
  <main class="error__in">
    <?= $has_zero ? '' : $logo ?>

    <p class="error__code" aria-hidden="true"><?= $code ?></p>
    <h1><?= $heading ?></h1>
    <div class="error__text"><?= $message ?></div>
    <div class="error__links">
<?php if ($retry): ?>
      <a class="error__main" href="">Try again</a>
<?php elseif ($admin): ?>
      <a class="error__main" href="<?= $base ?>admin">Back to the admin</a>
<?php endif; ?>
      <a<?= $retry || $admin ? '' : ' class="error__main"' ?> href="<?= $base ?>">Go to the home page</a>
<?php if ( ! $retry && ! $admin): ?>
      <a href="<?= $base ?>faq">Browse the FAQs</a>
<?php endif; ?>
    </div>
<?php if ( ! empty($detail)): ?>
    <div class="debug">
      <h2>For the developer</h2>
      <?= $detail ?>

    </div>
<?php endif; ?>
  </main>
  <svg class="error__wave" aria-hidden="true" viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0,55 C260,130 430,10 720,55 C1000,98 1170,5 1440,55 L1440,110 L0,110 Z"/></svg>
  <svg class="error__wave" aria-hidden="true" viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0,55 C260,130 430,10 720,55 C1000,98 1170,5 1440,55 L1440,110 L0,110 Z"/></svg>
</body>
</html>
