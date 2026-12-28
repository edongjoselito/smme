<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= html_escape($description) ?>" />
  <meta name="theme-color" content="#123b4a" />
  <title><?= html_escape($title) ?></title>
  <link rel="icon" href="<?= base_url('favicon.ico') ?>?v=1" sizes="32x32" />
  <link rel="icon" href="<?= base_url('assets/favicon.svg') ?>?v=1" type="image/svg+xml" />
  <link rel="apple-touch-icon" href="<?= base_url('assets/apple-touch-icon.png') ?>?v=1" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/styles.css') ?>?v=7" />
  <noscript><link rel="stylesheet" href="<?= base_url('assets/noscript.css') ?>" /></noscript>
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <div class="top-alert" role="status">
    <div class="container top-alert__inner">
      <span class="pulse-dot" aria-hidden="true"></span>
      <strong>Performance and Quality Assurance Hub</strong>
      <span>Transform reliable evidence into timely action and continuous school improvement.</span>
      <a href="https://depedmis.com" target="_blank" rel="noopener noreferrer">Submit a report</a>
    </div>
  </div>

  <header class="site-header" id="top">
    <div class="container nav-wrap">
      <a class="brand" href="<?= $active === 'home' ? '#home' : site_url() ?>" aria-label="SDO Davao Oriental SMME home">
        <img src="<?= base_url('assets/smme-logo.svg') ?>" alt="School Management Monitoring and Evaluation logo" />
        <span class="brand__text">
          <strong>SDO Davao Oriental</strong>
          <small>SMME Portal</small>
        </span>
      </a>

<?php $this->load->view('templates/nav'); ?>
    </div>
  </header>

