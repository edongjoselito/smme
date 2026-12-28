<?php defined('BASEPATH') OR exit('No direct script access allowed');
// in_menu: the buttons move a group, which sits in the sidebar on computers and
// in a row of tabs on small screens, so the wording fits both.
$steps = $in_menu ? array('up' => 'earlier in the menu', 'down' => 'later in the menu') : array('up' => 'up', 'down' => 'down');
?>
<?= form_open($action, array('class' => 'move'.($in_menu ? ' move--menu' : ''))) ?>
<?php foreach ($steps as $to => $words): ?>
  <button type="submit" name="to" value="<?= $to ?>" aria-label="Move “<?= html_escape($label) ?>” <?= $words ?>" title="Move <?= $words ?>"<?= ($to === 'up' ? $first : $last) ? ' disabled' : '' ?>><?= icon('chevron-'.$to) ?></button>
<?php endforeach; ?>
<?= form_close() ?>
