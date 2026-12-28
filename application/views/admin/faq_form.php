<?php defined('BASEPATH') OR exit('No direct script access allowed');
$error = function ($field) use ($errors) { return isset($errors[$field]) ? $errors[$field] : ''; };
$action = $faq->id ? 'admin/faqs/'.$faq->id.'/edit' : 'admin/faqs/new';
?>
    <div class="narrow">
      <h1><?= html_escape($title) ?></h1>
      <?= form_open($action, array('class' => 'form', 'data-guard' => '')) ?>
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

        <div class="field<?= $error('question') ? ' field--error' : '' ?>">
          <label for="question">Question</label>
          <input id="question" name="question" type="text" maxlength="255" value="<?= html_escape($faq->question) ?>" required<?= $error('question') ? ' aria-invalid="true" aria-describedby="question-help"' : '' ?> />
<?php if ($error('question')): ?>
          <p class="help" id="question-help"><?= html_escape($error('question')) ?></p>
<?php endif; ?>
        </div>

        <div class="field<?= $error('answer') ? ' field--error' : '' ?>">
          <label for="answer">Answer</label>
          <div class="editor">
            <div class="editor__tools" role="group" aria-label="Formatting" hidden>
              <button type="button" data-format="bold"><b>Bold</b></button>
              <button type="button" data-format="italic"><i>Italic</i></button>
              <button type="button" data-format="link">Link</button>
              <button type="button" data-format="list">List</button>
            </div>
            <textarea id="answer" name="answer" rows="11" maxlength="5000" required aria-describedby="answer-help"<?= $error('answer') ? ' aria-invalid="true"' : '' ?>><?= html_escape($faq->answer) ?></textarea>
          </div>
          <p class="help" id="answer-help"><?= $error('answer') ? html_escape($error('answer')) : 'Leave a blank line between paragraphs. A link looks like <code>[link text](https://...)</code>.' ?></p>
        </div>

        <label class="check">
          <input type="checkbox" name="is_published" value="1"<?= $faq->is_published ? ' checked' : '' ?> />
          <span>Show this question on the site</span>
        </label>

        <div class="actions">
          <button class="btn btn--primary" type="submit"><?= $faq->id ? 'Save question' : 'Add question' ?></button>
          <a class="btn" href="<?= site_url('admin').($faq->id ? '#faq-'.$faq->id : '') ?>">Cancel</a>
        </div>
      <?= form_close() ?>
    </div>
