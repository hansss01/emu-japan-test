<?php

$pageTemplate='detail';

ob_start();

?>

<div class="container py-5">

<h1>

<?= e($material['title']); ?>

</h1>

<hr>

<?php foreach($sections as $section): ?>

<div class="mb-4">

<h4>

<?= e($section['title']); ?>

</h4>

<p>

<?= nl2br($section['content']); ?>

</p>

</div>

<?php endforeach; ?>

</div>

<?php

$content=ob_get_clean();

include template('base.php');