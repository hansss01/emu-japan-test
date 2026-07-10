<?php

$title=$title ?? "Komunitas";

$description=$description ?? "";

$link=$link ?? "#";

?>

<div class="community-card">

<h3><?= e($title); ?></h3>

<p><?= e($description); ?></p>

<a href="<?= e($link); ?>" class="emu-btn emu-btn-primary">

Gabung Sekarang

</a>

</div>