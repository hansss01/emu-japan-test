<?php

$pageTemplate = 'dashboard';

ob_start();

if (!empty($showHero)) {
    include __DIR__ . '/dashboard/hero.php';
}

if (!empty($showLearningMenu)) {
    include __DIR__ . '/dashboard/learning-menu.php';
}

if (!empty($showCommunity)) {
    include __DIR__ . '/dashboard/community.php';
}

$content = ob_get_clean();

include template('base.php');