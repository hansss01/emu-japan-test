<?php

$pageTemplate = 'list';

ob_start();

include __DIR__.'/list/header.php';

if ($showSearch ?? false) {
    include __DIR__.'/list/search.php';
}

if ($showFilter ?? false) {
    include __DIR__.'/list/filter.php';
}

if (isset($listContent) && file_exists($listContent)) {
    include $listContent;
} else {
    include component('feedback/empty-state.php');
}

include __DIR__.'/list/pagination.php';

$content = ob_get_clean();

include template('base.php');