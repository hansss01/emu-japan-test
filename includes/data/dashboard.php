<?php

$pageTemplate = 'dashboard';

ob_start();

if (!empty($showHero)) {
    include __DIR__.'/dashboard/hero.php';
}

if (!empty($showAnnouncement)) {
    include __DIR__.'/dashboard/announcement.php';
}

if (!empty($showLearningMenu)) {
    include __DIR__.'/dashboard/learning-menu.php';
}

if (!empty($showStatistics)) {
    include __DIR__.'/dashboard/statistics.php';
}

if (!empty($showCommunity)) {
    include __DIR__.'/dashboard/community.php';
}

if (!empty($showCTA)) {
    include __DIR__.'/dashboard/cta.php';
}

$content = ob_get_clean();

include template('base.php');