<?php defined('BASEPATH') OR exit('No direct script access allowed');
// Shown inside a modal on a group's page, or as a page of its own without scripts.
$error = function ($field) use ($errors) { return isset($errors[$field]) ? $errors[$field] : ''; };
$action = $faq->id ? 'admin/faqs/'.$faq->id.'/edit' : 'admin/faqs/new';
$tools  = array('bold' => 'Bold', 'italic' => 'Italic', 'link' => 'Link', 'list' => 'List');
?>
    <div class="editform">
      <div class="head"><h1 id="form-title"><?= html_escape($title) ?></h1></div>
      <?= form_open($action, array('class' => 'form', 'data-guard' => '')) ?>
        <div class="editform__fields">
          <div class="pair<?= $faq->id ? '' : ' pair--three' ?>">
            <div class="field<?= $error('group_id') ? ' field--error' : '' ?>">
              <label for="group_id">Group</label>
              <select id="group_id" name="group_id" required<?= $error('group_id') ? ' aria-invalid="true" aria-describedby="group-help"' : '' ?>>
                <option value="">Choose a group</option>
<?php foreach ($groups as $group): ?>
                <option value="<?= $group->id ?>"<?= (int) $group->id === (int) $faq->group_id ? ' selected' : '' ?>><?= html_escape($group->name) ?></option>
<?php endforeach; ?>
              </select>
<?php if ($error('group_id')): ?>
              <p class="help" id="group-help"><?= html_escape($error('group_id')) ?></p>
<?php endif; ?>
            </div>
<?php if ( ! $faq->id) $this->load->view('admin/position_field'); ?>
            <div class="field">
              <span class="field__label" aria-hidden="true">Visibility</span>
              <label class="toggle">
                Show on the site
                <input type="checkbox" role="switch" name="is_published" value="1"<?= $faq->is_published ? ' checked' : '' ?> />
              </label>
            </div>
          </div>

          <div class="field<?= $error('question') ? ' field--error' : '' ?>">
            <label for="question">Question</label>
            <input id="question" name="question" type="text" maxlength="255" value="<?= html_escape($faq->question) ?>" autocomplete="off" required<?= $error('question') ? ' aria-invalid="true" aria-describedby="question-help"' : '' ?> />
<?php if ($error('question')): ?>
            <p class="help" id="question-help"><?= html_escape($error('question')) ?></p>
<?php endif; ?>
          </div>

          <div class="field<?= $error('answer') ? ' field--error' : '' ?>">
            <label for="answer">Answer</label>
            <div class="editor">
              <div class="editor__tools" role="group" aria-label="Formatting" hidden>
<?php foreach ($tools as $format => $label): ?>
                <button type="button" data-format="<?= $format ?>" aria-label="<?= $label ?>" title="<?= $label ?>"><?= icon($format) ?></button>
<?php endforeach; ?>
              </div>
              <textarea id="answer" name="answer" rows="9" maxlength="5000" required aria-describedby="answer-help"<?= $error('answer') ? ' aria-invalid="true"' : '' ?>><?= html_escape($faq->answer) ?></textarea>
            </div>
            <p class="help" id="answer-help"><?= $error('answer') ? html_escape($error('answer')) : 'Leave a blank line between paragraphs. A link looks like <code>[link text](https://...)</code>.' ?></p>
          </div>
        </div>

        <div class="actions">
          <a class="btn" data-close href="<?= site_url($back) ?>">Cancel</a>
          <button class="btn btn--primary" type="submit"><?= $faq->id ? 'Save question' : 'Add question' ?></button>
        </div>
      <?= form_close() ?>
    </div>
