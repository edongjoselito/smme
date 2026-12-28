<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
  </main>
<?php if ($admin): ?>
  <dialog class="confirm" id="confirm" aria-labelledby="confirm-title">
    <h2 id="confirm-title"></h2>
    <p id="confirm-text"></p>
    <div class="actions">
      <button class="btn btn--danger" type="button" data-confirm-yes>Delete</button>
      <button class="btn" type="button" data-confirm-no>Keep it</button>
    </div>
  </dialog>
<?php endif; ?>
  <script src="<?= base_url('assets/admin.js') ?>?v=1"></script>
</body>
</html>
