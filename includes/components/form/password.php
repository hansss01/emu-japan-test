<?php

$name=$name ?? "";

$label=$label ?? "";

$placeholder=$placeholder ?? "";

?>

<div class="emu-form-group">

<?php if($label!=""): ?>

<label><?= e($label) ?></label>

<?php endif; ?>

<div class="password-wrapper">

<input

type="password"

name="<?= e($name) ?>"

placeholder="<?= e($placeholder) ?>"

class="emu-input emu-password"

>

<button

type="button"

class="password-toggle">

<i class="bi bi-eye"></i>

</button>

</div>

</div>