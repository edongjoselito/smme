<?php defined('BASEPATH') OR exit('No direct script access allowed');
// Groups sit side by side as tabs, so theirs point left and right.
$steps = $sideways
	? array('up' => array('left', 'chevron-left'), 'down' => array('right', 'chevron-right'))
	: array('up' => array('up', 'chevron-up'), 'down' => array('down', 'chevron-down'));
?>
<?= form_open($action, array('class' => 'move')) ?>
<?php foreach ($steps as $direction => list($word, $icon)): ?>
  <button type="submit" name="direction" value="<?= $direction ?>" aria-label="Move “<?= html_escape($label) ?>” <?= $word ?>" title="Move <?= $word ?>"<?= ($direction === 'up' ? $first : $last) ? ' disabled' : '' ?>><?= icon($icon) ?></button>
<?php endforeach; ?>
<?= form_close() ?>
