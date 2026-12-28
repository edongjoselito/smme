<?php defined('BASEPATH') OR exit('No direct script access allowed');
// Shown inside a modal on a group's page, or as a page of its own without scripts.
$fields = array(
	'name'        => array('Name', 60, 'Short label for the menus, such as SMEA.', TRUE),
	'heading'     => array('Heading', 160, 'The large title at the top of the group’s FAQ page.', TRUE),
	'description' => array('Description', 400, 'One or two sentences under the heading. Optional.', FALSE),
);
$action    = $group->id ? 'admin/groups/'.$group->id.'/edit' : 'admin/groups/new';
$deletable = $group->id && $group->page === NULL && $questions === 0;
?>
    <div class="editform">
      <div class="head"><h1 id="form-title"><?= html_escape($title) ?></h1></div>
      <?= form_open($action, array('class' => 'form', 'data-guard' => '')) ?>
        <div class="editform__fields">
<?php foreach ($fields as $name => list($label, $max, $hint, $required)): $error = isset($errors[$name]) ? $errors[$name] : ''; $attrs = 'id="'.$name.'" name="'.$name.'" maxlength="'.$max.'" autocomplete="off" aria-describedby="'.$name.'-help"'.($required ? ' required' : '').($error ? ' aria-invalid="true"' : ''); ?>
          <div class="field<?= $error ? ' field--error' : '' ?>">
            <label for="<?= $name ?>"><?= $label ?></label>
<?php if ($name === 'description'): ?>
            <textarea <?= $attrs ?> rows="3"><?= html_escape($group->$name) ?></textarea>
<?php else: ?>
            <input type="text" <?= $attrs ?> value="<?= html_escape($group->$name) ?>" />
<?php endif; ?>
            <p class="help" id="<?= $name ?>-help"><?= html_escape($error ?: $hint) ?></p>
          </div>
<?php endforeach; ?>
<?php if ( ! $group->id) $this->load->view('admin/position_field'); ?>
<?php if ($group->id && ! $deletable): ?>
          <p class="note"><?= icon('circle-alert') ?><span><?= $group->page !== NULL
            ? 'This group also feeds the FAQ section on its program page, so it cannot be deleted. Hide or delete its questions instead.'
            : 'To delete this group, move or delete its '.($questions === 1 ? 'question' : $questions.' questions').' first.' ?></span></p>
<?php endif; ?>
        </div>

        <div class="actions">
<?php if ($deletable): ?>
          <button class="link link--danger actions__start" type="submit" form="group-delete"><?= icon('trash-2') ?>Delete group</button>
<?php endif; ?>
          <a class="btn" data-close href="<?= site_url($back) ?>">Cancel</a>
          <button class="btn btn--primary" type="submit"><?= $group->id ? 'Save group' : 'Add group' ?></button>
        </div>
      <?= form_close() ?>
<?php if ($deletable): ?>
      <?= form_open('admin/groups/'.$group->id.'/delete', array('id' => 'group-delete', 'data-confirm' => 'Delete this group?', 'data-confirm-text' => html_escape($group->name), 'data-confirm-note' => 'It has no questions. This can’t be undone.', 'data-confirm-yes' => 'Delete group')) ?><?= form_close() ?>
<?php endif; ?>
    </div>
