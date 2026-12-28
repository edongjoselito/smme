<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$base = config_item('base_url');
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex" />
  <title><?php echo $heading; ?> — SDO Davao Oriental SMME Portal</title>
  <link rel="stylesheet" href="<?php echo $base; ?>assets/error.css" />
</head>
<body>
  <main>
    <img src="<?php echo $base; ?>assets/smme-logo.svg" alt="SMME" width="56" height="56" />
    <h1><?php echo $heading; ?></h1>
    <?php echo $message; ?>

    <a href="<?php echo $base; ?>">Go to the SMME Portal home page</a>
  </main>
</body>
</html>
