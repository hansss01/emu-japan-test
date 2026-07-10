<?php

$tabs=$tabs ?? [];

?>

<div class="emu-tabs">

<?php foreach($tabs as $tab): ?>

<button

class="emu-tab <?= $tab['active']?'active':'' ?>">

<?= e($tab['title']) ?>

</button>

<?php endforeach; ?>

</div>