<?php

$title=$title ?? "";

$value=$value ?? "0";

$icon=$icon ?? "bi-bar-chart";

$color=$color ?? "primary";

?>

<div class="statistic-card">

<div class="statistic-icon <?= e($color); ?>">

<i class="bi <?= e($icon); ?>"></i>

</div>

<div>

<h3><?= e($value); ?></h3>

<p><?= e($title); ?></p>

</div>

</div>