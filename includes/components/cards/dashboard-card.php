<?php
/**
 * ==========================================================
 * EMU Japan Web
 * Component : Dashboard Card
 * ==========================================================
 */

$title       = $title ?? "Menu";
$description = $description ?? "";
$icon        = $icon ?? "bi-grid";
$image       = $image ?? "";
$url         = $url ?? "#";
$type        = $type ?? "icon"; // icon | image
$badge       = $badge ?? "";
?>

<a href="<?= e($url); ?>" class="emu-dashboard-card">

    <?php if($type=="image"): ?>

        <div class="dashboard-image">

            <img src="<?= e($image); ?>" alt="<?= e($title); ?>">

        </div>

    <?php else: ?>

        <div class="dashboard-icon">

            <i class="bi <?= e($icon); ?>"></i>

        </div>

    <?php endif; ?>

    <div class="dashboard-body">

        <?php if($badge!=""): ?>

            <span class="dashboard-badge">

                <?= e($badge); ?>

            </span>

        <?php endif; ?>

        <h3><?= e($title); ?></h3>

        <p><?= e($description); ?></p>

    </div>

</a>