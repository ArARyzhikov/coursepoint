<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/classes/User.php';

// Уже авторизован — редирект
if (User::isLoggedIn()) {
    header('Location: /Ryzhikovphp/coursepoint/orders.php'); exit;
}

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $old = compact('login', 'fullName', 'phone', 'email');

    // Валидация
    if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login))
        $errors['login'] = 'Только латиница и цифры, минимум 6 символов';
    if (strlen($password) < 8)
        $errors['password'] = 'Пароль должен содержать минимум 8 символов';
    if (!preg_match('/^[а-яёА-ЯЁ\s]+$/u', $fullName))
        $errors['full_name'] = 'Только кириллица и пробелы';
    if (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone))
        $errors['phone'] = 'Формат: 8(XXX)XXX-XX-XX';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors['email'] = 'Введите корректный email';

    if (empty($errors)) {
        $user = new User();
        $result = $user->register($login, $password, $fullName, $phone, $email);
        if ($result['success']) {
            header('Location: /Ryzhikovphp/coursepoint/login.php?registered=1'); exit;
        } else {
            $errors['general'] = $result['message'];
        }
    }
}

$pageTitle = 'Регистрация';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Регистрация — CoursePoint</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/Ryzhikovphp/coursepoint/assets/style.css">
<script>(function(){const K='cp_theme';function a(d){document.documentElement.classList.toggle('dark',d);}const s=localStorage.getItem(K);a(s?s==='dark':matchMedia('(prefers-color-scheme:dark)').matches);window.toggleTheme=function(){const d=document.documentElement.classList.contains('dark');localStorage.setItem(K,!d?'dark':'light');a(!d);document.getElementById('themeBtn').textContent=!d?'☀️':'🌙';};})()</script>
</head>
<body>
<nav>
  <a href="/Ryzhikovphp/coursepoint/index.php" class="logo">Course<span>Point</span></a>
  <div class="nav-links">
    <a href="/Ryzhikovphp/coursepoint/login.php">Войти</a>
    <button class="theme-btn" id="themeBtn" onclick="toggleTheme()">🌙</button>
  </div>
</nav>
<main style="max-width:460px;margin:0 auto;padding:44px 24px;">
  <div class="card">
    <div class="card-title">Создать аккаунт</div>
    <div class="card-sub">Заполните все поля для регистрации</div>

    <?php if (!empty($errors['general'])): ?>
      <div class="alert show"><?= htmlspecialchars($errors['general']) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="field">
        <label>Логин</label>
        <input type="text" name="login" value="<?= htmlspecialchars($old['login'] ?? '') ?>"
               placeholder="Только a–z, 0–9, от 6 символов"
               class="<?= isset($errors['login']) ? 'err' : '' ?>">
        <?php if (isset($errors['login'])): ?><div class="err-msg show"><?= $errors['login'] ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label>Пароль</label>
        <input type="password" name="password" placeholder="Минимум 8 символов"
               class="<?= isset($errors['password']) ? 'err' : '' ?>">
        <?php if (isset($errors['password'])): ?><div class="err-msg show"><?= $errors['password'] ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label>ФИО</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($old['fullName'] ?? '') ?>"
               placeholder="Иванов Иван Иванович"
               class="<?= isset($errors['full_name']) ? 'err' : '' ?>">
        <?php if (isset($errors['full_name'])): ?><div class="err-msg show"><?= $errors['full_name'] ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label>Телефон</label>
        <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>"
               placeholder="8(XXX)XXX-XX-XX" maxlength="16"
               class="<?= isset($errors['phone']) ? 'err' : '' ?>">
        <?php if (isset($errors['phone'])): ?><div class="err-msg show"><?= $errors['phone'] ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label>Email</label>
        <input type="text" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>"
               placeholder="example@mail.ru"
               class="<?= isset($errors['email']) ? 'err' : '' ?>">
        <?php if (isset($errors['email'])): ?><div class="err-msg show"><?= $errors['email'] ?></div><?php endif; ?>
      </div>
      <button type="submit" class="btn">Создать пользователя</button>
    </form>
    <div class="link-row">Уже есть аккаунт? <a href="/Ryzhikovphp/coursepoint/login.php">Войти</a></div>
  </div>
</main>
<footer>© 2025 CoursePoint</footer>
<script>
document.getElementById('phone').addEventListener('input',function(e){
  let v=e.target.value.replace(/\D/g,''),r='8';
  if(v.length>1)r+='('+v.substring(1,4);
  if(v.length>=4)r+=')'+v.substring(4,7);
  if(v.length>=7)r+='-'+v.substring(7,9);
  if(v.length>=9)r+='-'+v.substring(9,11);
  e.target.value=r;
});
</script>
</body>
</html>
