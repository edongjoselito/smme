<?php defined('BASEPATH') OR exit('No direct script access allowed');
$fields = array(
	'name'        => array('Name', 60, 'Short label for the topic buttons, such as SMEA.', TRUE),
	'heading'     => array('Heading', 160, 'The large title above the group’s questions on the FAQ page.', TRUE),
	'description' => array('Description', 400, 'One or two sentences under the heading. Optional.', FALSE),
);
$action = $group->id ? 'admin/groups/'.$group->id.'/edit' : 'admin/groups/new';
?>
    <div class="narrow">
      <h1><?= html_escape($title) ?></h1>
      <?= form_open($action, array('class' => 'form', 'data-guard' => '')) ?>
<?php foreach ($fields as $name => list($label, $max, $hint, $required)): $error = isset($errors[$name]) ? $errors[$name] : ''; $attrs = 'id="'.$name.'" name="'.$name.'" maxlength="'.$max.'" aria-describedby="'.$name.'-help"'.($required ? ' required' : '').($error ? ' aria-invalid="true"' : ''); ?>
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
        <div class="actions">
          <button class="btn btn--primary" type="submit"><?= $group->id ? 'Save group' : 'Add group' ?></button>
          <a class="btn" href="<?= site_url('admin').($group->id ? '#group-'.$group->id : '') ?>">Cancel</a>
        </div>
      <?= form_close() ?>

<?php if ($group->id): ?>
      <section class="aside">
        <h2>Delete group</h2>
<?php if ($group->page !== NULL): ?>
        <p>This group also feeds the FAQ section on its program page, so it cannot be deleted. Hide or delete its questions instead.</p>
<?php elseif ($questions > 0): ?>
        <p>Move or delete its <?= $questions === 1 ? 'question' : $questions.' questions' ?> first, then you can delete the group.</p>
<?php else: ?>
        <p>This group is empty and can be deleted.</p>
        <?= form_open('admin/groups/'.$group->id.'/delete', array('data-confirm' => 'Delete this group?', 'data-confirm-text' => $group->name)) ?>
          <button class="btn btn--danger" type="submit">Delete group</button>
        <?= form_close() ?>
<?php endif; ?>
      </section>
<?php endif; ?>
    </div>
