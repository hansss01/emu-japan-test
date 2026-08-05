<?php

$pageTemplate = 'dashboard';

if ($showHero) {
    include __DIR__.'/dashboard/hero.php';
}

if ($showLearningMenu) {
    include __DIR__.'/dashboard/learning-menu.php';
}

if ($showCommunity) {
    include __DIR__.'/dashboard/community.php';
}