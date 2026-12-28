<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow, noarchive" />
  <meta name="theme-color" content="#123b4a" />
  <title><?= html_escape($title) ?> — SMME Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/admin.css') ?>?v=1" />
</head>
<body>
<?php if ($admin): ?>
  <a class="skip-link" href="#main">Skip to main content</a>
  <header class="topbar">
    <div class="wrap topbar__inner">
      <a class="topbar__brand" href="<?= site_url('admin') ?>">
        <img src="<?= base_url('assets/smme-logo.svg') ?>" alt="" width="34" height="34" />
        SMME Admin
      </a>
      <nav class="topbar__nav" aria-label="Admin">
        <a href="<?= site_url('admin') ?>"<?= $title === 'Account' ? '' : ' aria-current="page"' ?>>FAQs</a>
        <a href="<?= site_url('admin/account') ?>"<?= $title === 'Account' ? ' aria-current="page"' : '' ?>>Account</a>
        <a href="<?= site_url('faq') ?>" target="_blank" rel="noopener">View site</a>
        <?= form_open('admin/logout') ?>
          <button type="submit">Sign out</button>
        <?= form_close() ?>
      </nav>
    </div>
  </header>
<?php endif; ?>
  <main id="main" class="<?= $admin ? 'wrap page' : 'gate' ?>">
<?php if ($notice): ?>
    <p class="message message--ok" role="status"><?= html_escape($notice) ?></p>
<?php endif; ?>
<?php if ($alert): ?>
    <p class="message message--error" role="alert"><?= html_escape($alert) ?></p>
<?php endif; ?>
