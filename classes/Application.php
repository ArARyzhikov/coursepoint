<?php
require_once __DIR__ . '/../config/db.php';

class Application {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function create($userId, $courseName, $startDate, $payment) {
        $stmt = $this->db->prepare(
            "INSERT INTO applications (user_id, course_name, start_date, payment) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$userId, $courseName, $startDate, $payment]);
        return ['success' => true, 'message' => 'Заявка успешно отправлена'];
    }

    // Получить заявки текущего пользователя
    public function getByUser($userId) {
        $stmt = $this->db->prepare(
            "SELECT a.*, r.review_text
             FROM applications a
             LEFT JOIN reviews r ON r.application_id = a.id
             WHERE a.user_id = ?
             ORDER BY a.created_at DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    // Получить все заявки (для админа) с фильтром и пагинацией
    public function getAll($status = '', $page = 1, $perPage = 10) {
        $where = $status ? "WHERE a.status = ?" : "";
        $params = $status ? [$status] : [];
        $offset = ($page - 1) * $perPage;

        // Общее кол-во
        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM applications a $where");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        // Данные
        $params[] = $perPage;
        $params[] = $offset;
        $stmt = $this->db->prepare(
            "SELECT a.*, u.login, u.full_name
             FROM applications a
             JOIN users u ON u.id = a.user_id
             $where
             ORDER BY a.created_at DESC
             LIMIT ? OFFSET ?"
        );
        $stmt->execute($params);

        return [
            'items'   => $stmt->fetchAll(),
            'total'   => $total,
            'pages'   => (int)ceil($total / $perPage),
            'current' => $page,
        ];
    }

    // Изменить статус (только для админа)
    public function updateStatus($id, $status) {
        $allowed = ['new', 'learning', 'done'];
        if (!in_array($status, $allowed)) return false;

        $stmt = $this->db->prepare("UPDATE applications SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    // Статистика для админа
    public function getStats() {
        $stmt = $this->db->query(
            "SELECT
                COUNT(*) AS total,
                SUM(status='new') AS new_count,
                SUM(status='learning') AS learning_count,
                SUM(status='done') AS done_count
             FROM applications"
        );
        return $stmt->fetch();
    }
}
