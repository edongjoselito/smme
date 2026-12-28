<?php defined('BASEPATH') OR exit('No direct script access allowed');
// One question in a list. $number is its place in the group, or NULL in search
// results, where there is no order to change.
$url  = 'admin/faqs/'.$faq->id;
$name = html_escape($faq->question);
$movable = $can_edit && $number !== NULL && $total > 1;
?>
        <li class="row<?= $faq->is_published ? '' : ' row--hidden' ?>" id="faq-<?= $faq->id ?>">
<?php if ($movable): ?>
          <span class="grip" title="Drag to change the order" aria-hidden="true"><?= icon('grip-vertical') ?></span>
          <?= form_open($url.'/move', array('class' => 'place')) ?>
            <input type="text" name="to" value="<?= $number ?>" inputmode="numeric" pattern="[1-9][0-9]*" maxlength="6" required autocomplete="off" title="Type a new number to move this question" aria-label="Number of “<?= $name ?>” in the list" />
          <?= form_close() ?>
<?php elseif ($number !== NULL): ?>
          <span class="row__number" aria-hidden="true"><?= $number ?></span>
<?php endif; ?>
          <details class="row__body">
            <summary><?= icon('chevron-right') ?><span class="row__question"><?= $name ?></span><?php if ( ! $faq->is_published): ?> <span class="tag">Hidden</span><?php endif; ?></summary>
            <div class="answer"><?= faq_answer_html($faq->answer) ?></div>
          </details>
          <p class="row__preview" aria-hidden="true"><?= html_escape(faq_answer_text($faq->answer, 280)) ?></p>
<?php if ($movable) $this->load->view('admin/move_buttons', array('action' => $url.'/move', 'label' => $faq->question, 'first' => $number === 1, 'last' => $number === $total, 'in_menu' => FALSE)); ?>
<?php if ($can_edit): ?>
          <div class="row__actions">
            <a class="link" data-modal href="<?= site_url($url.'/edit') ?>"><?= icon('pencil') ?>Edit<span class="sr-only"> “<?= $name ?>”</span></a>
            <?= form_open($url.'/publish') ?>
              <button class="link" type="submit"><?= icon($faq->is_published ? 'eye-off' : 'eye').($faq->is_published ? 'Hide' : 'Show') ?><span class="sr-only"> “<?= $name ?>”</span></button>
            <?= form_close() ?>
            <?= form_open($url.'/delete', array('data-confirm' => 'Delete this question?', 'data-confirm-text' => html_escape($faq->question), 'data-confirm-yes' => 'Delete question',
              'data-confirm-note' => $faq->is_published ? 'This can’t be undone. To take it off the site but keep it here, use Hide instead.' : 'This can’t be undone.')) ?>
              <button class="link link--danger" type="submit"><?= icon('trash-2') ?>Delete<span class="sr-only"> “<?= $name ?>”</span></button>
            <?= form_close() ?>
          </div>
<?php endif; ?>
        </li>
