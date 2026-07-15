<?php

require 'bootstrap.php';

$material = new MaterialController();

echo "<pre>";

print_r(

    $material->materials(2)

);

echo "</pre>";