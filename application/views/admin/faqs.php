<?php defined('BASEPATH') OR exit('No direct script access allowed');
$pages = array('smea' => 'SMEA', 'sbm' => 'SBM', 'siif' => 'SIIF', 'sgc' => 'SGC');
$last_group = count($groups) - 1;
?>
    <div class="head">
      <h1>FAQs</h1>
      <a class="btn" data-modal href="<?= site_url('admin/groups/new') ?>"><?= icon('folder-plus') ?>Add group</a>
<?php if ($groups): ?>
      <a class="btn btn--primary" id="add-question" data-modal href="<?= site_url('admin/faqs/new?group='.$groups[0]->id) ?>">
        <?= icon('plus') ?>Add question
      </a>
<?php endif; ?>
    </div>

<?php if ( ! $groups): ?>
    <p class="empty">There are no groups yet. <a data-modal href="<?= site_url('admin/groups/new') ?>">Add a group</a> first, then add questions to it.</p>
<?php else: ?>
    <nav class="tabs" aria-label="FAQ groups">
<?php foreach ($groups as $g => $group): ?>
      <a href="#group-<?= $group->id ?>"<?= $g === 0 ? ' aria-current="true"' : '' ?>><span><?= html_escape($group->name) ?></span> <span class="count"><?= count($group->faqs) ?></span></a>
<?php endforeach; ?>
    </nav>
<?php endif; ?>

<?php foreach ($groups as $g => $group): ?>
    <section class="group<?= $g === 0 ? ' is-open' : '' ?>" id="group-<?= $group->id ?>" aria-labelledby="group-<?= $group->id ?>-name">
      <header class="group__head">
        <div class="group__title">
          <h2 id="group-<?= $group->id ?>-name"><?= html_escape($group->name) ?></h2>
          <p><?= isset($pages[$group->page]) ? 'Shown on the FAQ page and the '.$pages[$group->page].' page' : 'Shown on the FAQ page' ?></p>
        </div>
<?php $this->load->view('admin/move_buttons', array('action' => 'admin/groups/'.$group->id.'/move', 'label' => $group->name, 'first' => $g === 0, 'last' => $g === $last_group, 'sideways' => TRUE)); ?>
        <a class="link" data-modal href="<?= site_url('admin/groups/'.$group->id.'/edit') ?>"><?= icon('pencil') ?>Edit group</a>
      </header>
<?php if ( ! $group->faqs): ?>
      <p class="empty">No questions yet, so visitors do not see this group on the FAQ page. <a data-modal href="<?= site_url('admin/faqs/new?group='.$group->id) ?>">Add the first question</a>.</p>
<?php else: $last = count($group->faqs) - 1; ?>
      <ol class="list">
<?php foreach ($group->faqs as $i => $faq): $url = 'admin/faqs/'.$faq->id; ?>
        <li class="row<?= $faq->is_published ? '' : ' row--hidden' ?>" id="faq-<?= $faq->id ?>">
          <span class="row__number" aria-hidden="true"><?= $i + 1 ?></span>
          <details class="row__body">
            <summary><?= icon('chevron-right') ?><span class="row__question"><?= html_escape($faq->question) ?></span><?php if ( ! $faq->is_published): ?> <span class="tag">Hidden</span><?php endif; ?></summary>
            <div class="answer"><?= faq_answer_html($faq->answer) ?></div>
          </details>
          <p class="row__preview" aria-hidden="true"><?= html_escape(faq_answer_text($faq->answer, 280)) ?></p>
<?php $this->load->view('admin/move_buttons', array('action' => $url.'/move', 'label' => $faq->question, 'first' => $i === 0, 'last' => $i === $last, 'sideways' => FALSE)); ?>
          <div class="row__actions">
            <a class="link" data-modal href="<?= site_url($url.'/edit') ?>"><?= icon('pencil') ?>Edit<span class="sr-only"> “<?= html_escape($faq->question) ?>”</span></a>
            <?= form_open($url.'/publish') ?>
              <button class="link" type="submit"><?= icon($faq->is_published ? 'eye-off' : 'eye').($faq->is_published ? 'Hide' : 'Show') ?><span class="sr-only"> “<?= html_escape($faq->question) ?>”</span></button>
            <?= form_close() ?>
            <?= form_open($url.'/delete', array('data-confirm' => 'Delete this question?', 'data-confirm-text' => $faq->question, 'data-confirm-yes' => 'Delete question',
              'data-confirm-note' => $faq->is_published ? 'This can’t be undone. To take it off the site but keep it here, use Hide instead.' : 'This can’t be undone.')) ?>
              <button class="link link--danger" type="submit"><?= icon('trash-2') ?>Delete<span class="sr-only"> “<?= html_escape($faq->question) ?>”</span></button>
            <?= form_close() ?>
          </div>
        </li>
<?php endforeach; ?>
      </ol>
<?php endif; ?>
    </section>
<?php endforeach; ?>
    <p class="empty" id="no-match" role="status" hidden>No question matches your search.</p>
