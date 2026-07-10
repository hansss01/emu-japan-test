<?php

$type = $type ?? "success";

$message = $message ?? "";

?>

<div class="alert alert-<?= $type; ?>">

<?= e($message); ?>

</div>