<?php defined('BASEPATH') OR exit('No direct script access allowed');
$pages = array('smea' => 'SMEA', 'sbm' => 'SBM', 'siif' => 'SIIF', 'sgc' => 'SGC');
$total = count($faqs);
$ids   = array_column($menu, 'id');
$live  = in_array('1', array_column($faqs, 'is_published'));
?>
    <div id="faq-panel">
      <nav class="tabs" aria-label="FAQ groups">
<?php foreach ($menu as $item): ?>
        <a href="<?= site_url('admin/groups/'.$item->id) ?>"<?= $item->id === $group->id ? ' aria-current="page"' : '' ?>><span><?= html_escape($item->name) ?></span> <span class="count"><?= $item->questions ?></span></a>
<?php endforeach; ?>
<?php if ($can_edit): ?>
        <a data-modal href="<?= site_url('admin/groups/new') ?>"><?= icon('plus') ?>Add group</a>
<?php endif; ?>
      </nav>

      <div class="head head--group">
        <div class="head__title">
          <h1><?= html_escape($group->name) ?></h1>
          <p>Shown on <?php if ($live): ?><a href="<?= site_url('faq/'.$group->slug) ?>" target="_blank" rel="noopener">its own FAQ page</a><?php else: ?>its own FAQ page<?php endif; ?><?= isset($pages[$group->page]) ? ' and the '.$pages[$group->page].' page' : '' ?></p>
        </div>
<?php if ($can_edit): ?>
<?php $this->load->view('admin/move_buttons', array('action' => 'admin/groups/'.$group->id.'/move', 'label' => $group->name, 'first' => $ids[0] === $group->id, 'last' => end($ids) === $group->id, 'in_menu' => TRUE)); ?>
        <a class="link" data-modal href="<?= site_url('admin/groups/'.$group->id.'/edit') ?>"><?= icon('pencil') ?>Edit group</a>
        <a class="btn btn--primary" data-modal href="<?= site_url('admin/faqs/new?group='.$group->id) ?>"><?= icon('plus') ?>Add question</a>
<?php endif; ?>
      </div>

<?php if ( ! $faqs): ?>
      <p class="empty">No questions yet, so visitors do not see this group on the site.<?php if ($can_edit): ?> <a data-modal href="<?= site_url('admin/faqs/new?group='.$group->id) ?>">Add the first question</a>.<?php endif; ?></p>
<?php else: ?>
<?php if ($can_edit && $total > 1): ?>
      <p class="hint group-hint">Hold and drag a question, or type a new number, to change the order.</p>
<?php endif; ?>
      <ol class="list"<?= $can_edit && $total > 1 ? ' id="faq-list"' : '' ?>>
<?php foreach ($faqs as $i => $faq) $this->load->view('admin/faq_row', array('faq' => $faq, 'number' => $i + 1, 'total' => $total)); ?>
      </ol>
<?php endif; ?>
    </div>
