<?php

$text  = $text ?? "Badge";
$color = $color ?? "primary";

?>

<span class="emu-badge emu-badge-<?= e($color) ?>">

    <?= e($text) ?>

</span>