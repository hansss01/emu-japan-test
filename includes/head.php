<?php
if (!isset($pageTitle)) {
    $pageTitle = APP_NAME;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?></title>


    <!-- Bootstrap -->

    <link
        rel="stylesheet"
        href="<?= asset('bootstrap/css/bootstrap.min.css') ?>">


    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">


    <!-- Global -->

    <link
        rel="stylesheet"
        href="<?= asset('css/style.css') ?>">


    <!-- Components -->

    <link
        rel="stylesheet"
        href="<?= asset('css/components/layout.css') ?>">

    <link
        rel="stylesheet"
        href="<?= asset('css/components/cards.css') ?>">

    <link
        rel="stylesheet"
        href="<?= asset('css/components/form.css') ?>">

    <link
        rel="stylesheet"
        href="<?= asset('css/components/navigation.css') ?>">

    <link
        rel="stylesheet"
        href="<?= asset('css/components/feedback.css') ?>">
    <link
        rel="stylesheet"
        href="<?= asset('css/components/score.css') ?>">

    <link
        rel="stylesheet"
        href="<?= asset('css/components/utilities.css') ?>">


    <!-- Template Umum -->

    <link
        rel="stylesheet"
        href="<?= asset('css/templates/list.css') ?>">

    <link
        rel="stylesheet"
        href="<?= asset('css/templates/detail.css') ?>">


    <!-- Template Khusus -->

    <?php if (isset($pageTemplate)): ?>

        <?php if ($pageTemplate === 'flashcard'): ?>

            <link
                rel="stylesheet"
                href="<?= asset('css/templates/flashcard.css') ?>">

        <?php elseif ($pageTemplate === 'dictionary'): ?>

            <link
                rel="stylesheet"
                href="<?= asset('css/templates/dictionary.css') ?>">

        <?php elseif ($pageTemplate === 'quiz'): ?>

            <link
                rel="stylesheet"
                href="<?= asset('css/templates/quiz.css') ?>">

        <?php elseif ($pageTemplate === 'conversation'): ?>

            <link
                rel="stylesheet"
                href="<?= asset('css/templates/conversation.css') ?>">

        <?php elseif ($pageTemplate === 'character'): ?>

            <link
                rel="stylesheet"
                href="<?= asset('css/templates/character.css') ?>">

        <?php elseif ($pageTemplate === 'auth'): ?>

            <link
                rel="stylesheet"
                href="<?= asset('css/templates/auth.css') ?>">

        <?php elseif ($pageTemplate === 'admin'): ?>

            <link
                rel="stylesheet"
                href="<?= asset('css/templates/admin.css') ?>">

        <?php elseif ($pageTemplate === 'error'): ?>

            <link
                rel="stylesheet"
                href="<?= asset('css/templates/error.css') ?>">

        <?php elseif ($pageTemplate === 'material-detail'): ?>

            <link
                rel="stylesheet"
                href="<?= asset('css/templates/material.css') ?>?v=<?= time() ?>">

        <?php endif; ?>

    <?php endif; ?>


    <!-- Responsive -->

    <link
        rel="stylesheet"
        href="<?= asset('css/responsive.css') ?>">

</head>

<body>