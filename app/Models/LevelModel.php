<?php

class LevelModel extends Model
{
    public function getAll()
    {
        $result = $this->query("
            SELECT *
            FROM levels
            WHERE status = 1
            ORDER BY sort_order
        ");

        return $this->all($result);
    }

    public function find($id)
    {
        $id = (int)$id;

        $result = $this->query("
            SELECT *
            FROM levels
            WHERE id = {$id}
            LIMIT 1
        ");

        return $this->one($result);
    }
}