<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php if ($faqs): ?>
        <div class="accordion reveal reveal--delay">
<?php foreach ($faqs as $i => $faq): ?>
          <article class="accordion-item<?= $i === 0 ? ' is-open' : '' ?>">
            <button class="accordion-trigger" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
              <span><?= html_escape($faq->question) ?></span>
              <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
            </button>
            <div class="accordion-panel"<?= $i === 0 ? '' : ' hidden' ?>>
              <?= faq_answer_html($faq->answer) ?>

            </div>
          </article>
<?php endforeach; ?>
        </div>
<?php else: ?>
        <p class="empty-state">No questions have been posted here yet. Please contact the SMME Section for assistance.</p>
<?php endif; ?>
