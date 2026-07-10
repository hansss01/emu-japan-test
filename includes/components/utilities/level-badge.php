<?php

$level = strtoupper($level ?? "N5");

$class = strtolower($level);

?>

<span class="level-badge <?= $class ?>">

<?= e($level) ?>

</span>