<?php

$title=$title ?? "";

$description=$description ?? "";

$icon=$icon ?? "bi-star";

?>

<div class="feature-card">

<div class="feature-icon">

<i class="bi <?= e($icon); ?>"></i>

</div>

<h4><?= e($title); ?></h4>

<p><?= e($description); ?></p>

</div>