<?php

class MaterialModel extends Model
{

    public function getAll()
    {
        $result = $this->query("
            SELECT
                m.*,
                mc.name AS category_name
            FROM materials m
            INNER JOIN material_categories mc
                ON mc.id = m.material_category_id
            WHERE m.status = 1
            ORDER BY
                mc.sort_order,
                m.sort_order
        ");

        return $this->all($result);
    }

    public function getByCategory(int $categoryId)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM materials
            WHERE material_category_id = ?
            ORDER BY sort_order ASC
        ");
    
        $stmt->bind_param("i", $categoryId);
    
        $stmt->execute();
    
        return $stmt
                ->get_result()
                ->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id)
    {
        $id = (int)$id;

        $result = $this->query("
            SELECT *
            FROM materials
            WHERE id = {$id}
            LIMIT 1
        ");

        return $this->one($result);
    }

    public function countByCategory($categoryId)
    {
        $categoryId = (int)$categoryId;

        $result = $this->query("
            SELECT COUNT(*) total
            FROM materials
            WHERE material_category_id = {$categoryId}
        ");

        return $this->one($result);
    }

    public function total()
    {
        $result = $this->query("
            SELECT COUNT(*) total
            FROM materials
        ");

        return $this->one($result);
    }
    public function findBySlug(string $slug)
{
    $stmt = $this->db->prepare(

        "SELECT *

         FROM materials

         WHERE slug=?

         LIMIT 1"

    );

    $stmt->bind_param("s",$slug);

    $stmt->execute();

    return $stmt
            ->get_result()
            ->fetch_assoc();
}

}