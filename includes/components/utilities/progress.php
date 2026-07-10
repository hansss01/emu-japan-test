<?php

$value = $value ?? 0;

?>

<div class="emu-progress">

<div
class="emu-progress-bar"

style="width:<?= intval($value) ?>%">

</div>

</div>

<div class="mt-2 small">

<?= intval($value) ?>%

</div>