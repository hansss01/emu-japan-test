<?php

$front = $front ?? "学校";

$back = $back ?? "Sekolah";

$romaji = $romaji ?? "Gakkou";

?>

<div class="flashcard">

    <div class="flashcard-inner">

        <div class="flashcard-front">

            <h2><?= e($front) ?></h2>

            <small><?= e($romaji) ?></small>

        </div>

        <div class="flashcard-back">

            <h3><?= e($back) ?></h3>

        </div>

    </div>

</div>