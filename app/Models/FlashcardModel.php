<?php

class FlashcardModel extends Model
{
    protected string $table = 'flashcards';

    /**
     * Mengambil daftar flashcard sesuai filter.
     */
    public function getCards(
        int $userId,
        string $level = 'ALL',
        string $status = 'all',
        bool $shuffle = false
    ): array
    {
        $sql = "
            SELECT
                f.*,
                l.name AS level_name,
                l.slug AS level_slug,
                COALESCE(p.is_completed,0) AS is_completed
            FROM flashcards f

            INNER JOIN levels l
                ON l.id = f.level_id

            LEFT JOIN user_learning_progress p
                ON p.item_id = f.id
                AND p.user_id = ?
                AND p.module = 'flashcard'
        ";

        $params = [$userId];
        $types  = "i";

        $where = [];

        if (strtoupper($level) !== 'ALL') {
            $where[] = "UPPER(l.slug)=UPPER(?)";
            $params[] = $level;
            $types .= "s";
        }

        if ($status === "learned") {
            $where[] = "COALESCE(p.is_completed,0)=1";
        }

        if ($status === "unlearned") {
            $where[] = "COALESCE(p.is_completed,0)=0";
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        if ($shuffle) {
            $sql .= " ORDER BY RAND()";
        } else {
            $sql .= " ORDER BY f.sort_order ASC,f.id ASC";
        }

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param($types, ...$params);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Mengambil contoh penggunaan kanji.
     */
    public function getExamples(int $flashcardId): array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM flashcard_examples
            WHERE flashcard_id=?
            ORDER BY sort_order,id
        ");

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("i", $flashcardId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Statistik progress.
     */
    public function getProgressStats(
        int $userId,
        string $level = 'ALL'
    ): array
    {
        $sql = "
            SELECT
                COUNT(f.id) AS total_cards,
                SUM(
                    CASE
                        WHEN p.is_completed=1 THEN 1
                        ELSE 0
                    END
                ) AS learned_count

            FROM flashcards f

            INNER JOIN levels l
                ON l.id=f.level_id

            LEFT JOIN user_learning_progress p
                ON p.item_id=f.id
                AND p.user_id=?
                AND p.module='flashcard'
        ";

        $params = [$userId];
        $types = "i";

        if (strtoupper($level) !== "ALL") {

            $sql .= " WHERE UPPER(l.slug)=UPPER(?)";

            $params[] = $level;
            $types .= "s";
        }

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return [
                'learned_count' => 0,
                'total_cards' => 0,
                'progress_percent' => 0
            ];
        }

        $stmt->bind_param($types, ...$params);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        $total = (int)($row['total_cards'] ?? 0);
        $learned = (int)($row['learned_count'] ?? 0);

        return [
            'learned_count' => $learned,
            'total_cards' => $total,
            'progress_percent' => $total > 0
                ? round(($learned / $total) * 100)
                : 0
        ];
    }

    /**
     * Pencarian Kanji.
     */
    public function search(string $keyword): array
    {
        $keyword = "%" . $keyword . "%";

        $stmt = $this->db->prepare("
            SELECT
                f.*,
                l.name,
                l.slug

            FROM flashcards f

            INNER JOIN levels l
                ON l.id=f.level_id

            WHERE
                f.kanji LIKE ?
                OR f.meaning LIKE ?
                OR f.hiragana LIKE ?

            ORDER BY
                l.sort_order,
                f.sort_order
        ");

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param(
            "sss",
            $keyword,
            $keyword,
            $keyword
        );

        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Getter koneksi database.
     */
    public function getDbConnection()
    {
        return $this->db;
    }/**
 * Mengambil semua ID flashcard berdasarkan level
 */
public function getItemIdsByLevel(string $level): array
{
    // Menggunakan JOIN ke tabel levels berdasarkan slug atau name
    $stmt = $this->db->prepare("
        SELECT f.id 
        FROM flashcards f
        INNER JOIN levels l ON f.level_id = l.id
        WHERE UPPER(l.slug) = UPPER(?) OR UPPER(l.name) = UPPER(?)
    ");
    $stmt->bind_param("ss", $level, $level);
    $stmt->execute();
    $result = $stmt->get_result();

    $ids = [];
    while ($row = $result->fetch_assoc()) {
        $ids[] = (int)$row['id'];
    }

    return $ids;
}
}