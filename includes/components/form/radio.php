<?php

$name=$name ?? "";

$options=$options ?? [];

$selected=$selected ?? "";

?>

<div class="emu-radio-group">

<?php foreach($options as $value=>$text): ?>

<label>

<input

type="radio"

name="<?= e($name) ?>"

value="<?= e($value) ?>"

<?= ($selected==$value)?'checked':'' ?>

>

<span><?= e($text) ?></span>

</label>

<?php endforeach; ?>

</div>