<?php
/**
 * ==========================================================
 * EMU Japan Web
 * Component : Accordion
 * ==========================================================
 */

$id       = $id ?? uniqid('accordion_');
$title    = $title ?? "Accordion";
$content  = $content ?? "";
$icon     = $icon ?? "bi-folder";
$expanded = $expanded ?? false;
?>

<div class="emu-accordion">

    <button
        class="emu-accordion-header <?= $expanded ? 'active' : '' ?>"
        data-target="<?= $id ?>">

        <div class="d-flex align-items-center gap-2">

            <i class="bi <?= e($icon) ?>"></i>

            <span><?= e($title) ?></span>

        </div>

        <i class="bi bi-chevron-down accordion-arrow"></i>

    </button>

    <div
        id="<?= $id ?>"
        class="emu-accordion-body <?= $expanded ? 'show' : '' ?>">

        <?= $content ?>

    </div>

</div>