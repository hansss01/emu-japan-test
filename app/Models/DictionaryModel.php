<?php

class DictionaryModel extends Model
{
    public function find($id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM dictionary
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function getAll()
    {
        $sql = "
            SELECT
                d.*,
                dc.name AS category_name
            FROM dictionary d

            LEFT JOIN dictionary_categories dc
                ON dc.id = d.category_id

            WHERE d.status = 1

            ORDER BY d.romaji ASC
        ";

        return $this->all(
            $this->query($sql)
        );
    }

    public function search($keyword = '', $category = '', $level = 'N5', $sort = 'ASC')
    {
        $keyword = $this->db->real_escape_string($keyword);

        $sql = "
            SELECT
                d.*,
                dc.name AS category_name
            FROM dictionary d

            LEFT JOIN dictionary_categories dc
                ON dc.id = d.category_id

            WHERE d.status = 1
        ";

        if ($level != '') {
            $sql .= " AND d.level='{$level}' ";
        }

        if ($category != '') {
            $sql .= " AND d.category_id='{$category}' ";
        }

        if ($keyword != '') {
            $sql .= "
                AND (
                    d.romaji LIKE '%{$keyword}%'
                    OR d.writing LIKE '%{$keyword}%'
                    OR d.reading LIKE '%{$keyword}%'
                    OR d.meaning LIKE '%{$keyword}%'
                )
            ";
        }

        $sql .= " ORDER BY d.romaji {$sort}";

        return $this->all(
            $this->query($sql)
        );
    }

    public function random($level = 'N5')
    {
        $stmt = $this->db->prepare("
            SELECT
                d.*,
                dc.name AS category_name
            FROM dictionary d

            LEFT JOIN dictionary_categories dc
                ON dc.id = d.category_id

            WHERE d.status = 1
            AND d.level = ?

            ORDER BY RAND()

            LIMIT 1
        ");

        $stmt->bind_param("s", $level);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}