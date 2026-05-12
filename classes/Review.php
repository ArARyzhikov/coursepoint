<?php
require_once __DIR__ . '/../config/db.php';

class Review {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function create($applicationId, $userId, $text) {
        // Проверяем, что заявка принадлежит пользователю и завершена
        $stmt = $this->db->prepare(
            "SELECT id FROM applications WHERE id = ? AND user_id = ? AND status = 'done'"
        );
        $stmt->execute([$applicationId, $userId]);
        if (!$stmt->fetch()) {
            return ['success' => false, 'message' => 'Отзыв можно оставить только после завершения курса'];
        }

        // Проверяем, нет ли уже отзыва
        $stmt = $this->db->prepare("SELECT id FROM reviews WHERE application_id = ?");
        $stmt->execute([$applicationId]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Вы уже оставили отзыв на этот курс'];
        }

        $stmt = $this->db->prepare(
            "INSERT INTO reviews (application_id, user_id, review_text) VALUES (?, ?, ?)"
        );
        $stmt->execute([$applicationId, $userId, $text]);
        return ['success' => true, 'message' => 'Отзыв успешно сохранён'];
    }
}
