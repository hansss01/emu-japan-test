<?php
/**
 * ==========================================================
 * EMU Japan Web
 * Component : Lesson Card
 * ==========================================================
 */

$title       = $title ?? "Lesson";
$description = $description ?? "";
$image       = $image ?? asset('images/default/lesson.png');
$url         = $url ?? "#";
$level       = $level ?? "N5";
$total       = $total ?? "";
$icon        = $icon ?? "bi-book";
?>

<a href="<?= e($url) ?>" class="lesson-card">

    <div class="lesson-card-image">

        <img src="<?= e($image) ?>" alt="<?= e($title) ?>">

    </div>

    <div class="lesson-card-body">

        <?php
        $level = $level;
        include component('utilities/level-badge.php');
        ?>

        <h3><?= e($title) ?></h3>

        <p><?= e($description) ?></p>

        <?php if($total!=""): ?>

        <div class="lesson-card-footer">

            <i class="bi <?= e($icon) ?>"></i>

            <span><?= e($total) ?></span>

        </div>

        <?php endif; ?>

    </div>

</a>