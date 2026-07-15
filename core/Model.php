<?php

abstract class Model
{
    protected mysqli $db;

    protected string $table = '';

    public function __construct()
    {
        global $conn;

        $this->db = $conn;
    }

    protected function query(string $sql)
    {
        return mysqli_query($this->db, $sql);
    }

    protected function allQuery(string $sql)
    {
        $result = $this->query($sql);

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    protected function firstQuery(string $sql)
    {
        $result = $this->query($sql);

        return mysqli_fetch_assoc($result);
    }

    public function count()
    {
        $sql = "SELECT COUNT(*) total FROM {$this->table}";

        return $this->firstQuery($sql)['total'];
    }

    public function delete($id)
    {
        return $this->query(

            "DELETE FROM {$this->table}

            WHERE id='$id'"

        );
    }
}