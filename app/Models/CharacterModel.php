<?php

class CharacterModel extends Model
{
    public function getByType(string $type)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM characters
            WHERE type = ?
            AND status = 1
            ORDER BY row_order ASC, column_order ASC
        ");

        $stmt->bind_param("s", $type);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getGrouped(string $type)
    {
        $rows = $this->getByType($type);

        $result = [];

        foreach ($rows as $row) {
            $result[$row['group']][] = $row;
        }

        return $result;
    }
}