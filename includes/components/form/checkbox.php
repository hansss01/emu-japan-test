<?php

$name    = $name ?? "";
$value   = $value ?? "1";
$label   = $label ?? "";
$checked = $checked ?? false;

?>

<div class="emu-checkbox">

<label>

<input

type="checkbox"

name="<?= e($name) ?>"

value="<?= e($value) ?>"

<?= $checked?'checked':'' ?>

>

<span><?= e($label) ?></span>

</label>

</div>