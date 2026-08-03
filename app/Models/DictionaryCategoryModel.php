<?php

class DictionaryCategoryModel extends Model
{
    public function getAll()
    {
        $sql = "
            SELECT *
            FROM dictionary_categories
            WHERE status = 1
            ORDER BY sort_order ASC
        ";

        return $this->all(
            $this->query($sql)
        );
    }

    public function find($id)
    {
        $id = (int)$id;

        return $this->one(
            $this->query("
                SELECT *
                FROM dictionary_categories
                WHERE id={$id}
                LIMIT 1
            ")
        );
    }
}