<?php
require_once __DIR__ . '/../config/db.php';

class User {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function register($login, $password, $fullName, $phone, $email) {
        // Проверка уникальности логина
        $stmt = $this->db->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Этот логин уже занят'];
        }

        // Проверка уникальности email
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Этот email уже используется'];
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            "INSERT INTO users (login, password, full_name, phone, email) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$login, $hash, $fullName, $phone, $email]);

        return ['success' => true, 'message' => 'Пользователь успешно зарегистрирован'];
    }

    // Авторизация
    public function login($login, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Неверный логин или пароль'];
        }

        // Сохраняем сессию
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_name']  = $user['full_name'];
        $_SESSION['user_role']  = $user['role'];

        return ['success' => true, 'role' => $user['role']];
    }

    // Выход
    public static function logout() {
        session_destroy();
        header('Location: /Ryzhikovphp/coursepoint/login.php');
        exit;
    }

    // Проверка авторизации
    public static function requireAuth() {
        if (empty($_SESSION['user_id'])) {
            header('Location: /Ryzhikovphp/coursepoint/login.php');
            exit;
        }
    }

    public static function requireAdmin() {
        self::requireAuth();
        if ($_SESSION['user_role'] !== 'admin') {
            header('Location: /Ryzhikovphp/coursepoint/orders.php');
            exit;
        }
    }

    public static function isLoggedIn() {
        return !empty($_SESSION['user_id']);
    }

    public static function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
}
