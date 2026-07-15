<?php

$slug = $_GET['params'][0] ?? '';

$controller = new MaterialController();

$controller->show($slug);