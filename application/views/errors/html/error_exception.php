<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// Only shown while developing, in the middle of whatever page was being made.
$rows = array('Type' => get_class($exception), 'Message' => $message, 'File' => $exception->getFile().':'.$exception->getLine());
?>
<link rel="stylesheet" href="<?= htmlspecialchars((string) config_item('base_url'), ENT_QUOTES, 'UTF-8') ?>assets/error.css?v=3" />
<div class="debug">
  <h2>The page stopped here</h2>
  <dl>
<?php foreach ($rows as $label => $value): ?>
    <dt><?= $label ?></dt><dd><?= htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>
<?php endforeach; ?>
  </dl>
<?php if (defined('SHOW_DEBUG_BACKTRACE') && SHOW_DEBUG_BACKTRACE === TRUE): ?>
  <h3>How it got there</h3>
  <ol>
<?php foreach ($exception->getTrace() as $step): if ( ! isset($step['file']) OR strpos($step['file'], realpath(BASEPATH)) === 0) continue; ?>
    <li><?= htmlspecialchars($step['function'].'()  '.$step['file'].':'.$step['line'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
<?php endforeach; ?>
  </ol>
<?php endif; ?>
</div>
