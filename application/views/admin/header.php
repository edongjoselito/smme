<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow, noarchive" />
  <meta name="theme-color" content="#123b4a" />
  <title><?= html_escape($title) ?> — SMME Admin</title>
  <link rel="icon" href="<?= base_url('favicon.ico') ?>?v=1" sizes="32x32" />
  <link rel="icon" href="<?= base_url('assets/favicon.svg') ?>?v=1" type="image/svg+xml" />
  <link rel="apple-touch-icon" href="<?= base_url('assets/apple-touch-icon.png') ?>?v=1" />
  <link rel="preload" href="<?= base_url('assets/fonts/sora/sora-latin.woff2') ?>" as="font" type="font/woff2" crossorigin />
  <link rel="stylesheet" href="<?= base_url('assets/sileo.css') ?>?v=1" />
  <link rel="stylesheet" href="<?= base_url('assets/admin.css') ?>?v=9" />
  <script src="<?= base_url('assets/admin.js') ?>?v=8" defer blocking="render"></script>
</head>
<body data-notices="<?= base_url('assets/sileo.min.js') ?>?v=1">
<?php $this->load->view('admin/icons'); ?>
<?php if ($admin): ?>
  <a class="skip-link" href="#main">Skip to main content</a>
  <div class="shell" data-signed-out="<?= site_url('admin/login') ?>">
    <header class="top">
      <a class="brand" href="<?= site_url('admin') ?>">
        <img src="<?= base_url('assets/smme-logo.svg') ?>" alt="" width="40" height="40" />
        <span><strong>SMME Admin</strong><small>SDO Davao Oriental</small></span>
      </a>
<?php if ($query !== NULL): ?>
      <form class="search" action="<?= site_url('admin/search') ?>" method="get" role="search">
        <label class="sr-only" for="faq-search">Search the questions and answers of every group</label>
        <?= icon('search') ?>
        <input type="search" id="faq-search" name="q" value="<?= html_escape($query) ?>" maxlength="100" placeholder="Search all questions and answers" autocomplete="off" />
      </form>
<?php endif; ?>
      <a class="who" href="<?= site_url('admin/account') ?>" title="Your profile">
        <span class="who__text"><strong><?= html_escape((string) $admin->full_name !== '' ? $admin->full_name : $admin->username) ?></strong><small><?= $admin->role === 'super_admin' ? 'Super Admin' : 'Admin' ?></small></span>
        <?= avatar($admin) ?>

      </a>
    </header>

    <nav class="side" aria-label="Admin">
      <a class="side__item<?= $section === 'faqs' ? ' side__item--here' : '' ?>" href="<?= site_url('admin') ?>">
        <?= icon('message-circle-question-mark') ?>
        FAQs
      </a>
      <div class="submenu" role="group" aria-label="FAQ groups">
<?php foreach ($menu as $item): ?>
        <a class="side__item side__item--sub" href="<?= site_url('admin/groups/'.$item->id) ?>" title="<?= html_escape($item->name) ?>"<?= (int) $item->id === (int) $open_group ? ' aria-current="page"' : '' ?>><span class="submenu__name"><?= html_escape($item->name) ?></span> <span class="count"><?= $item->questions ?><span class="sr-only"> questions</span></span></a>
<?php endforeach; ?>
<?php if ($can_edit): ?>
        <a class="side__item side__item--sub" data-modal href="<?= site_url('admin/groups/new') ?>"><?= icon('plus') ?>Add group</a>
<?php endif; ?>
      </div>
<?php if ($admin->role === 'super_admin'): ?>
      <a class="side__item" href="<?= site_url('admin/settings') ?>"<?= $section === 'settings' ? ' aria-current="page"' : '' ?>>
        <?= icon('settings-2') ?>
        Settings
      </a>
<?php endif; ?>
      <a class="side__item" href="<?= site_url('admin/account') ?>"<?= $section === 'account' ? ' aria-current="page"' : '' ?>>
        <?= icon('circle-user-round') ?>
        Account
      </a>
      <a class="side__item side__item--end" href="<?= site_url('faq') ?>" target="_blank" rel="noopener">
        <?= icon('external-link') ?>
        View site
      </a>
      <?= form_open('admin/logout', array('data-confirm' => 'Sign out?', 'data-confirm-note' => 'You will need your password to open the admin again.', 'data-confirm-yes' => 'Sign out', 'data-confirm-icon' => 'log-out')) ?>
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
<?php /* assets/admin.js turns every data-notice into a notice at the top. */ ?>
<?php if ($notice): ?>
    <p class="message message--ok" role="status" data-notice="success"><?= icon('circle-check') ?><span><?= html_escape($notice) ?></span></p>
<?php endif; ?>
<?php if ($alert): ?>
    <p class="message message--error" role="alert" data-notice="error"><?= icon('circle-alert') ?><span><?= html_escape($alert) ?></span></p>
<?php endif; ?>
