<?php
/**
 * ==========================================================
 * EMU Japan Web
 * Component : Textarea
 * ==========================================================
 */

$name        = $name ?? "";
$value       = $value ?? "";
$placeholder = $placeholder ?? "";
$label       = $label ?? "";
$rows        = $rows ?? 5;
?>

<div class="emu-form-group">

    <?php if ($label != "") : ?>
        <label><?= e($label) ?></label>
    <?php endif; ?>

    <textarea
        name="<?= e($name) ?>"
        rows="<?= e($rows) ?>"
        class="emu-input"
        placeholder="<?= e($placeholder) ?>"><?= e($value) ?></textarea>

</div>