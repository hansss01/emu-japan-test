<?php

$name=$name ?? "";
$value=$value ?? "";
$placeholder=$placeholder ?? "";
$type=$type ?? "text";
$label=$label ?? "";

?>

<div class="emu-form-group">

<?php if($label!=""): ?>

<label>

<?= e($label) ?>

</label>

<?php endif; ?>

<input

type="<?= e($type) ?>"

name="<?= e($name) ?>"

value="<?= e($value) ?>"

placeholder="<?= e($placeholder) ?>"

class="emu-input"

>

</div>