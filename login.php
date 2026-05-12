<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/classes/User.php';

if (User::isLoggedIn()) {
    header('Location: ' . (User::isAdmin() ? '/Ryzhikovphp/coursepoint/admin.php' : '/Ryzhikovphp/coursepoint/orders.php')); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$login || !$password) {
        $error = 'Заполните все поля';
    } else {
        $user = new User();
        $result = $user->login($login, $password);
        if ($result['success']) {
            header('Location: ' . ($result['role'] === 'admin' ? '/Ryzhikovphp/coursepoint/admin.php' : '/Ryzhikovphp/coursepoint/orders.php')); exit;
        } else {
            $error = $result['message'];
        }
    }
}
$registered = isset($_GET['registered']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Вход — CoursePoint</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/Ryzhikovphp/coursepoint/assets/style.css">
<script>(function(){const K='cp_theme';function a(d){document.documentElement.classList.toggle('dark',d);}const s=localStorage.getItem(K);a(s?s==='dark':matchMedia('(prefers-color-scheme:dark)').matches);window.toggleTheme=function(){const d=document.documentElement.classList.contains('dark');localStorage.setItem(K,!d?'dark':'light');a(!d);document.getElementById('themeBtn').textContent=!d?'☀️':'🌙';};})()</script>
</head>
<body>
<nav>
  <a href="/Ryzhikovphp/coursepoint/index.php" class="logo">Course<span>Point</span></a>
  <div class="nav-links">
    <a href="/Ryzhikovphp/coursepoint/register.php" class="btn-cta">Регистрация</a>
    <button class="theme-btn" id="themeBtn" onclick="toggleTheme()">🌙</button>
  </div>
</nav>
<main style="max-width:420px;margin:0 auto;padding:44px 24px;">
  <div class="card">
    <div class="card-title">Добро пожаловать</div>
    <div class="card-sub">Введите данные для входа в личный кабинет</div>

    <?php if ($registered): ?>
      <div class="success-box show">✅ Регистрация прошла успешно! Войдите в аккаунт.</div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert show"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="field">
        <label>Логин</label>
        <input type="text" name="login" placeholder="Ваш логин" autofocus>
      </div>
      <div class="field">
        <label>Пароль</label>
        <input type="password" name="password" placeholder="Ваш пароль">
      </div>
      <button type="submit" class="btn">Войти</button>
    </form>
    <div class="link-row">Ещё не зарегистрированы? <a href="/Ryzhikovphp/coursepoint/register.php">Регистрация</a></div>
  </div>
</main>
<footer>© 2025 CoursePoint</footer>
</body>
</html>
