<?php
if (!isset($pageTitle)) {
    $pageTitle = APP_NAME;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= $pageTitle; ?></title>

    <!-- Bootstrap --><link rel="stylesheet" href="<?= asset('css/style.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/layout.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/navigation.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/cards.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/forms.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/utilities.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/feedback.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/modal.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/dashboard.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/responsive.css'); ?>">
<link rel="stylesheet" href="<?= asset('css/templates/list.css') ?>">
    <link rel="stylesheet"
          href="<?= BASE_URL ?>assets/bootstrap/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Style -->
    <link rel="stylesheet"
          href="<?= BASE_URL ?>assets/css/style.css">

    <!-- Responsive -->
    <link rel="stylesheet"
          href="<?= BASE_URL ?>assets/css/responsive.css">

</head>

<body>