<?php defined('BASEPATH') OR exit('No direct script access allowed');
$current = in_array($title, array('Account', 'Settings'), TRUE) ? $title : 'FAQs';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow, noarchive" />
  <meta name="theme-color" content="#123b4a" />
  <title><?= html_escape($title) ?> — SMME Admin</title>
  <link rel="preload" href="<?= base_url('assets/fonts/sora/sora-latin.woff2') ?>" as="font" type="font/woff2" crossorigin />
  <link rel="stylesheet" href="<?= base_url('assets/admin.css') ?>?v=6" />
  <script src="<?= base_url('assets/admin.js') ?>?v=5" defer blocking="render"></script>
</head>
<body>
<?php $this->load->view('admin/icons'); ?>
<?php if ($admin): ?>
  <a class="skip-link" href="#main">Skip to main content</a>
  <div class="shell">
    <header class="top">
      <a class="brand" href="<?= site_url('admin') ?>">
        <img src="<?= base_url('assets/smme-logo.svg') ?>" alt="" width="40" height="40" />
        <span><strong>SMME Admin</strong><small>SDO Davao Oriental</small></span>
      </a>
<?php if ($title === 'FAQs'): ?>
      <label class="search">
        <span class="sr-only">Search questions and answers</span>
        <?= icon('search') ?>
        <input type="search" id="faq-search" placeholder="Search questions and answers" autocomplete="off" />
      </label>
<?php endif; ?>
      <p class="who"><strong><?= html_escape($admin->username) ?></strong><small><?= $admin->role === 'super_admin' ? 'Super Admin' : 'Admin' ?></small></p>
    </header>

    <nav class="side" aria-label="Admin">
      <a class="side__item" href="<?= site_url('admin') ?>"<?= $current === 'FAQs' ? ' aria-current="page"' : '' ?>>
        <?= icon('message-circle-question-mark') ?>
        FAQs
      </a>
<?php if ($admin->role === 'super_admin'): ?>
      <a class="side__item" href="<?= site_url('admin/settings') ?>"<?= $current === 'Settings' ? ' aria-current="page"' : '' ?>>
        <?= icon('settings-2') ?>
        Settings
      </a>
<?php endif; ?>
      <a class="side__item" href="<?= site_url('admin/account') ?>"<?= $current === 'Account' ? ' aria-current="page"' : '' ?>>
        <?= icon('circle-user-round') ?>
        Account
      </a>
      <a class="side__item side__item--end" href="<?= site_url('faq') ?>" target="_blank" rel="noopener">
        <?= icon('external-link') ?>
        View site
      </a>
      <?= form_open('admin/logout') ?>
        <button class="side__item" type="submit">
          <?= icon('log-out') ?>
          Sign out
        </button>
      <?= form_close() ?>
    </nav>

    <main id="main" class="sheet" tabindex="-1">
      <div class="sheet__in">
<?php else: ?>
  <div class="gate">
    <div class="gate__brand">
      <img src="<?= base_url('assets/smme-logo.svg') ?>" alt="" width="136" height="136" />
      <p><strong>SMME Portal</strong>SDO Davao Oriental</p>
      <svg class="gate__wave" aria-hidden="true" viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0,55 C260,130 430,10 720,55 C1000,98 1170,5 1440,55 L1440,110 L0,110 Z"/></svg>
      <svg class="gate__wave" aria-hidden="true" viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0,55 C260,130 430,10 720,55 C1000,98 1170,5 1440,55 L1440,110 L0,110 Z"/></svg>
    </div>
    <main id="main" class="gate__panel">
      <div class="gate__form">
<?php endif; ?>
<?php if ($notice): ?>
    <p class="message message--ok" role="status"><?= icon('circle-check') ?><span><?= html_escape($notice) ?></span></p>
<?php endif; ?>
<?php if ($alert): ?>
    <p class="message message--error" role="alert"><?= icon('circle-alert') ?><span><?= html_escape($alert) ?></span></p>
<?php endif; ?>
