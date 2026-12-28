<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
    <div class="head">
      <h1>FAQs</h1>
<?php if ($can_edit): ?>
      <a class="btn btn--primary" data-modal href="<?= site_url('admin/groups/new') ?>"><?= icon('folder-plus') ?>Add group</a>
<?php endif; ?>
    </div>
    <p class="empty">There are no groups yet.<?= $can_edit ? ' Add a group first, then add questions to it.' : '' ?></p>
