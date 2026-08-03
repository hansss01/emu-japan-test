<?php

class KanjiModel extends Model
{
    /**
     * Ambil daftar kanji berdasarkan level JLPT dan pencarian
     */
    public function getFilteredKanji($level = 'N5', $search = '')
    {
        $sql = "SELECT * FROM kanji WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($level) && strtoupper($level) !== 'ALL') {
            $sql .= " AND UPPER(jlpt_level) = UPPER(?)";
            $params[] = $level;
            $types .= "s";
        }

        if (!empty($search)) {
            $sql .= " AND (kanji LIKE ? OR meaning LIKE ?)";
            $searchParam = "%" . $search . "%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $types .= "ss";
        }

        $stmt = $this->db->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Ambil contoh kalimat berdasarkan ID Kanji
     */
    public function getExamples($kanjiId)
    {
        $stmt = $this->db->prepare("SELECT * FROM kanji_examples WHERE kanji_id = ?");
        $stmt->bind_param("i", $kanjiId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Ambil array berisi ID Kanji yang sudah dipelajari user (is_completed = 1) untuk modul 'flashcard'
     */
    public function getLearnedKanjiIds($userId)
    {
        $stmt = $this->db->prepare("
            SELECT item_id 
            FROM user_learning_progress 
            WHERE user_id = ? AND module = 'flashcard' AND is_completed = 1
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        
        return array_column($result, 'item_id');
    }

    /**
     * Hitung total seluruh kanji secara absolut
     */
    public function getTotalCount()
    {
        $result = $this->db->query("SELECT COUNT(*) as total FROM kanji");
        $row = $result->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }

    /**
     * Hitung total kanji berdasarkan level JLPT tertentu secara absolut
     */
    public function getCountByLevel($level)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM kanji WHERE UPPER(jlpt_level) = UPPER(?)");
        $stmt->bind_param("s", $level);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }

    /**
     * Getter aman untuk mengambil koneksi database dari model
     */
    public function getDbConnection()
    {
        return $this->db ?? null;
    }
}