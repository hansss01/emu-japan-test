<?php

abstract class Model
{
    protected mysqli $db;

    public function __construct()
    {
        global $conn;

        $this->db = $conn;
    }

    protected function query($sql)
    {
        return mysqli_query($this->db, $sql);
    }

    protected function all($result)
    {
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    protected function one($result)
    {
        return mysqli_fetch_assoc($result);
    }
}