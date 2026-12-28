<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?= form_open($action, array('class' => 'move')) ?>
  <button type="submit" name="direction" value="up" aria-label="Move “<?= html_escape($label) ?>” up" title="Move up"<?= $first ? ' disabled' : '' ?>><svg aria-hidden="true" viewBox="0 0 24 24"><path d="m6 15 6-6 6 6"/></svg></button>
  <button type="submit" name="direction" value="down" aria-label="Move “<?= html_escape($label) ?>” down" title="Move down"<?= $last ? ' disabled' : '' ?>><svg aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></button>
<?= form_close() ?>
