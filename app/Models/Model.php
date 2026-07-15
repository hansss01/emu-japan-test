<?php

abstract class Model
{

    protected mysqli $db;

    public function __construct()
    {
        global $conn;

        $this->db = $conn;
    }

}