<?php defined('BASEPATH') OR exit('No direct script access allowed');
// Where something new goes. $others: the names already in the list, in order.
?>
            <div class="field">
              <label for="position">Position</label>
              <select id="position" name="position">
<?php foreach ($others as $i => $other): ?>
                <option value="<?= $i + 1 ?>"<?= (string) ($i + 1) === $position ? ' selected' : '' ?>><?= $i + 1 ?>. Before “<?= html_escape(mb_strimwidth($other, 0, 70, '…', 'UTF-8')) ?>”</option>
<?php endforeach; ?>
                <option value=""<?= $position === '' ? ' selected' : '' ?>><?= count($others) + 1 ?>. <?= $others ? 'Last' : 'First' ?></option>
              </select>
            </div>
