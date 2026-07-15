<?php

class MaterialCategoryModel extends Model
{
    /**
     * Semua kategori + jumlah materi
     */
    public function getAll()
    {
        $sql = "
            SELECT
                mc.*,
                l.name AS level_name,
                COUNT(m.id) AS total_material
            FROM material_categories mc

            INNER JOIN levels l
                ON l.id = mc.level_id

            LEFT JOIN materials m
                ON m.material_category_id = mc.id

            WHERE mc.status = 1

            GROUP BY mc.id

            ORDER BY mc.sort_order ASC
        ";

        return $this->all(
            $this->query($sql)
        );
    }

    /**
     * Detail kategori
     */
    public function find($id)
    {
        $id = (int)$id;

        $result = $this->query("
            SELECT *
            FROM material_categories
            WHERE id={$id}
            LIMIT 1
        ");

        return $this->one($result);
    }
}