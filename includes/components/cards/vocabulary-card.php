<?php

$word       = $word ?? "学校";
$reading    = $reading ?? "がっこう";
$romaji     = $romaji ?? "Gakkou";
$meaning    = $meaning ?? "Sekolah";
$type       = $type ?? "Kata Benda";
$level      = $level ?? "N5";
$url        = $url ?? "#";

?>

<a href="<?= e($url) ?>" class="vocabulary-card">

    <div class="vocabulary-top">

        <span class="level-badge">

            <?= e($level) ?>

        </span>

        <span class="type-badge">

            <?= e($type) ?>

        </span>

    </div>

    <div class="vocabulary-word">

        <?= e($word) ?>

    </div>

    <div class="vocabulary-reading">

        <?= e($reading) ?>

    </div>

    <div class="vocabulary-romaji">

        <?= e($romaji) ?>

    </div>

    <div class="vocabulary-meaning">

        <?= e($meaning) ?>

    </div>

</a>