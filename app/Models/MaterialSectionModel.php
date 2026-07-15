<?php

class MaterialSectionModel extends Model
{
    /**
     * Mengambil semua section berdasarkan ID Material dengan aman menggunakan Prepared Statements
     */
    public function getByMaterial(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT * 
             FROM material_sections 
             WHERE material_id = ? 
             ORDER BY sort_order ASC"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Mengambil satu data section berdasarkan ID dengan aman
     */
    public function find(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT * 
             FROM material_sections 
             WHERE id = ? 
             LIMIT 1"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}