<?php
// includes/header.php — подключается вверху каждой страницы
// $pageTitle — заголовок страницы (задаётся до подключения)
// $activePage — активный пункт меню ('orders', 'new-order', 'admin')
$pageTitle = $pageTitle ?? 'CoursePoint';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> — CoursePoint</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/style.css">
<script>
(function(){
  const KEY='cp_theme';
  function apply(dark){ document.documentElement.classList.toggle('dark',dark); }
  const saved=localStorage.getItem(KEY);
  apply(saved?saved==='dark':window.matchMedia('(prefers-color-scheme:dark)').matches);
  window.toggleTheme=function(){
    const d=document.documentElement.classList.contains('dark');
    localStorage.setItem(KEY,!d?'dark':'light'); apply(!d);
    document.getElementById('themeBtn').textContent=!d?'☀️':'🌙';
  };
})();
</script>
</head>
<body>
<nav>
  <a href="/index.php" class="logo">Course<span>Point</span></a>
  <div class="nav-links">
    <?php if (User::isLoggedIn()): ?>
      <a href="/orders.php" class="<?= $activePage==='orders'?'active':'' ?>">Мои заявки</a>
      <a href="/new-order.php" class="<?= $activePage==='new-order'?'active':'' ?>">Новая заявка</a>
      <?php if (User::isAdmin()): ?>
        <a href="/admin.php" class="<?= $activePage==='admin'?'active':'' ?>">Админ</a>
      <?php endif; ?>
      <a href="/logout.php" class="nav-logout">Выйти (<?= htmlspecialchars($_SESSION['user_login']) ?>)</a>
    <?php else: ?>
      <a href="/login.php">Войти</a>
      <a href="/register.php" class="btn-cta">Регистрация</a>
    <?php endif; ?>
    <button class="theme-btn" id="themeBtn" onclick="toggleTheme()" title="Сменить тему">🌙</button>
  </div>
</nav>
