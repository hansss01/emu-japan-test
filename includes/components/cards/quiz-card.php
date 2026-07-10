<?php

$title=$title ?? "Quiz Hiragana";

$total=$total ?? 20;

$level=$level ?? "N5";

$difficulty=$difficulty ?? "Mudah";

$url=$url ?? "#";

?>

<a href="<?= e($url) ?>" class="quiz-card">

<div class="quiz-header">

<h3><?= e($title) ?></h3>

<span><?= e($level) ?></span>

</div>

<div class="quiz-info">

<div>

<i class="bi bi-list-check"></i>

<?= e($total) ?> Soal

</div>

<div>

<i class="bi bi-speedometer2"></i>

<?= e($difficulty) ?>

</div>

</div>

<div class="quiz-footer">

Mulai Quiz →

</div>

</a>