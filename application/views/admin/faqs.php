<?php defined('BASEPATH') OR exit('No direct script access allowed');
$pages = array('smea' => 'SMEA', 'sbm' => 'SBM', 'siif' => 'SIIF', 'sgc' => 'SGC');
$last_group = count($groups) - 1;
?>
    <div class="page__head">
      <h1>FAQs</h1>
      <label class="search">
        <span class="sr-only">Search questions and answers</span>
        <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.9-3.9"/></svg>
        <input type="search" id="faq-search" placeholder="Search questions and answers" autocomplete="off" />
      </label>
      <a class="btn" href="<?= site_url('admin/groups/new') ?>">Add group</a>
      <a class="btn btn--primary" href="<?= site_url('admin/faqs/new') ?>">Add question</a>
    </div>

    <div class="board">
      <nav class="rail" aria-label="FAQ groups">
<?php foreach ($groups as $group): ?>
        <a href="#group-<?= $group->id ?>"><span><?= html_escape($group->name) ?></span> <span class="count"><?= count($group->faqs) ?></span></a>
<?php endforeach; ?>
      </nav>

      <div class="groups">
<?php if ( ! $groups): ?>
        <p class="empty">There are no groups yet. <a href="<?= site_url('admin/groups/new') ?>">Add a group</a> first, then add questions to it.</p>
<?php endif; ?>
<?php foreach ($groups as $g => $group): ?>
        <section class="group" id="group-<?= $group->id ?>" aria-labelledby="group-<?= $group->id ?>-name">
          <header class="group__head">
<?php $this->load->view('admin/move_buttons', array('action' => 'admin/groups/'.$group->id.'/move', 'label' => $group->name, 'first' => $g === 0, 'last' => $g === $last_group)); ?>
            <div class="group__title">
              <h2 id="group-<?= $group->id ?>-name"><?= html_escape($group->name) ?></h2>
              <p><?= isset($pages[$group->page]) ? 'Shown on the FAQ page and the '.$pages[$group->page].' page' : 'Shown on the FAQ page' ?></p>
            </div>
            <a class="link" href="<?= site_url('admin/groups/'.$group->id.'/edit') ?>">Edit group</a>
            <a class="link" href="<?= site_url('admin/faqs/new?group='.$group->id) ?>">Add question<span class="sr-only"> to <?= html_escape($group->name) ?></span></a>
          </header>
<?php if ( ! $group->faqs): ?>
          <p class="empty">No questions yet, so visitors do not see this group on the FAQ page. <a href="<?= site_url('admin/faqs/new?group='.$group->id) ?>">Add the first question</a>.</p>
<?php else: $last = count($group->faqs) - 1; ?>
          <ol class="list">
<?php foreach ($group->faqs as $i => $faq): $url = 'admin/faqs/'.$faq->id; ?>
            <li class="row<?= $faq->is_published ? '' : ' row--hidden' ?>" id="faq-<?= $faq->id ?>">
<?php $this->load->view('admin/move_buttons', array('action' => $url.'/move', 'label' => $faq->question, 'first' => $i === 0, 'last' => $i === $last)); ?>
              <details class="row__body">
                <summary><span class="row__question"><?= html_escape($faq->question) ?></span><?php if ( ! $faq->is_published): ?> <span class="tag">Hidden</span><?php endif; ?></summary>
                <div class="answer"><?= faq_answer_html($faq->answer) ?></div>
              </details>
              <div class="row__actions">
                <a class="link" href="<?= site_url($url.'/edit') ?>">Edit<span class="sr-only"> “<?= html_escape($faq->question) ?>”</span></a>
                <?= form_open($url.'/publish') ?>
                  <button class="link" type="submit"><?= $faq->is_published ? 'Hide' : 'Show' ?><span class="sr-only"> “<?= html_escape($faq->question) ?>”</span></button>
                <?= form_close() ?>
                <?= form_open($url.'/delete', array('data-confirm' => 'Delete this question?', 'data-confirm-text' => $faq->question)) ?>
                  <button class="link link--danger" type="submit">Delete<span class="sr-only"> “<?= html_escape($faq->question) ?>”</span></button>
                <?= form_close() ?>
              </div>
            </li>
<?php endforeach; ?>
          </ol>
<?php endif; ?>
        </section>
<?php endforeach; ?>
        <p class="empty" id="no-match" hidden>No question matches your search.</p>
      </div>
    </div>
