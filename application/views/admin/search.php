<?php defined('BASEPATH') OR exit('No direct script access allowed');
$matches = array_sum(array_map(function ($group) { return count($group->faqs); }, $groups));
?>
    <div id="faq-panel">
      <div class="head"><h1>Search</h1></div>
<?php if ($query === ''): ?>
      <p class="empty">Type a word in the search box to look through every group.</p>
<?php elseif ( ! $groups): ?>
      <p class="empty" role="status">No question matches “<?= html_escape($query) ?>”.</p>
<?php else: ?>
      <p class="hint" role="status"><?= $matches === 1 ? '1 question matches' : $matches.' questions match' ?> “<?= html_escape($query) ?>”.</p>
<?php foreach ($groups as $group): ?>
      <section class="found" aria-labelledby="found-<?= $group->id ?>">
        <h2 id="found-<?= $group->id ?>"><a href="<?= site_url('admin/groups/'.$group->id) ?>"><?= html_escape($group->name) ?></a></h2>
        <ul class="list">
<?php foreach ($group->faqs as $faq) $this->load->view('admin/faq_row', array('faq' => $faq, 'number' => NULL, 'total' => 0)); ?>
        </ul>
      </section>
<?php endforeach; ?>
<?php endif; ?>
    </div>
