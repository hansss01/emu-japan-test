<?php

require_once '../../bootstrap.php';

$pageTitle = "EMU UI";
$pageHeading = "EMU Japan UI Library";
$pageDescription = "Kumpulan seluruh komponen.";

ob_start();

include component('layout/page-header.php');

include root('pages/ui/buttons.php');
include root('pages/ui/forms.php');
include root('pages/ui/cards.php');
include root('pages/ui/feedback.php');
include root('pages/ui/navigation.php');
include root('pages/ui/utilities.php');

$content = ob_get_clean();

include template('base.php');