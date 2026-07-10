<?php

$title = $title ?? "";

$subtitle = $subtitle ?? "";

?>

<div class="section-title">

<h2>

<?= e($title); ?>

</h2>

<?php if($subtitle!=""):?>

<p>

<?= e($subtitle);?>

</p>

<?php endif;?>

</div>