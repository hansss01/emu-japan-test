<?php

$current = $current ?? 1;
$total   = $total ?? 1;

if($total<=1) return;

?>

<nav class="emu-pagination">

<ul>

<?php for($i=1;$i<=$total;$i++): ?>

<li>

<a

href="?page=<?= $i ?>"

class="<?= $current==$i?'active':'' ?>">

<?= $i ?>

</a>

</li>

<?php endfor; ?>

</ul>

</nav>