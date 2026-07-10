<?php

$menus=$menus ?? [];

?>

<ul class="emu-sidebar">

<?php foreach($menus as $menu): ?>

<li>

<a

href="<?= e($menu['url']) ?>"

class="<?= $menu['active']?'active':'' ?>">

<i class="bi <?= e($menu['icon']) ?>"></i>

<?= e($menu['title']) ?>

</a>

</li>

<?php endforeach; ?>

</ul>