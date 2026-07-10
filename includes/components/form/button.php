<?php
/**
 * ==========================================================
 * EMU Japan Web
 * Component : Button
 * ==========================================================
 */

$text = $text ?? "Button";
$type = $type ?? "primary";
$icon = $icon ?? "";
$link = $link ?? "#";
$size = $size ?? "";
$block = $block ?? false;

$class = "emu-btn emu-btn-$type";

if ($size != "") {
    $class .= " emu-btn-$size";
}

if ($block) {
    $class .= " w-100";
}
?>

<a href="<?= e($link) ?>" class="<?= $class ?>">

    <?php if($icon!=""): ?>

        <i class="bi <?= e($icon) ?>"></i>

    <?php endif; ?>

    <?= e($text) ?>

</a>