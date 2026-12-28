<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php if ($admin): ?>
      </div>
    </main>
  </div>
  <dialog class="modal" id="form-modal" aria-labelledby="form-title" data-signed-out="<?= site_url('admin/login') ?>">
    <div class="modal__panel" tabindex="-1">
      <button class="modal__close" type="button" data-close aria-label="Close" title="Close"><?= icon('x') ?></button>
      <div class="modal__form" id="form-modal-body"></div>
    </div>
  </dialog>
  <dialog class="modal modal--ask" id="confirm" role="alertdialog" aria-labelledby="confirm-title" aria-describedby="confirm-text confirm-note">
    <div class="modal__panel" tabindex="-1">
      <span class="modal__icon"><?= icon('trash-2') ?></span>
      <h2 id="confirm-title"></h2>
      <p class="modal__name" id="confirm-text"></p>
      <p class="modal__note" id="confirm-note"></p>
      <div class="actions">
        <button class="btn" type="button" id="confirm-no"></button>
        <button class="btn btn--danger" type="button" id="confirm-yes"></button>
      </div>
    </div>
  </dialog>
<?php else: ?>
      </div>
    </main>
  </div>
<?php endif; ?>
</body>
</html>
