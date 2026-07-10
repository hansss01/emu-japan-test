<?php
/**
 * ==========================================================
 * EMU Japan Web
 * Component : Select
 * ==========================================================
 */

$name     = $name ?? "";
$label    = $label ?? "";
$options  = $options ?? [];
$selected = $selected ?? "";
?>

<div class="emu-form-group">

    <?php if($label!=""): ?>

        <label><?= e($label) ?></label>

    <?php endif; ?>

    <select
        name="<?= e($name) ?>"
        class="emu-input">

        <?php foreach($options as $value=>$text): ?>

            <option
                value="<?= e($value) ?>"
                <?= ($selected==$value)?'selected':'' ?>>

                <?= e($text) ?>

            </option>

        <?php endforeach; ?>

    </select>

</div>