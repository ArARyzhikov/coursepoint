<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Application.php';
require_once __DIR__ . '/classes/Review.php';

User::requireAuth();

$reviewMsg = '';

// Обработка отзыва
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_text'])) {
    $appId = (int)($_POST['application_id'] ?? 0);
    $text  = trim($_POST['review_text'] ?? '');
    if ($text) {
        $rev = new Review();
        $result = $rev->create($appId, (int)$_SESSION['user_id'], $text);
        $reviewMsg = $result['message'];
    }
}

$app = new Application();
$orders = $app->getByUser((int)$_SESSION['user_id']);

$statusLabel = ['new' => 'Новая', 'learning' => 'Идёт обучение', 'done' => 'Обучение завершено'];
$statusClass = ['new' => 'b-new', 'learning' => 'b-learn', 'done' => 'b-done'];
$payLabel    = ['cash' => '💵 Наличными', 'transfer' => '📱 Перевод по телефону'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Мои заявки — CoursePoint</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/Ryzhikovphp/coursepoint/assets/style.css">
<script>(function(){const K='cp_theme';function a(d){document.documentElement.classList.toggle('dark',d);}const s=localStorage.getItem(K);a(s?s==='dark':matchMedia('(prefers-color-scheme:dark)').matches);window.toggleTheme=function(){const d=document.documentElement.classList.contains('dark');localStorage.setItem(K,!d?'dark':'light');a(!d);document.getElementById('themeBtn').textContent=!d?'☀️':'🌙';};})()</script>
</head>
<body>
<nav>
  <a href="/Ryzhikovphp/coursepoint/index.php" class="logo">Course<span>Point</span></a>
  <div class="nav-links">
    <a href="/Ryzhikovphp/coursepoint/orders.php" class="active">Мои заявки</a>
    <a href="/Ryzhikovphp/coursepoint/new-order.php">Новая заявка</a>
    <a href="/Ryzhikovphp/coursepoint/logout.php" class="nav-logout">Выйти (<?= htmlspecialchars($_SESSION['user_login']) ?>)</a>
    <button class="theme-btn" id="themeBtn" onclick="toggleTheme()">🌙</button>
  </div>
</nav>
<main style="max-width:720px;margin:0 auto;padding:44px 24px;">
  <div class="page-title">Мои заявки</div>
  <div class="page-sub">Список всех ваших заявок на обучение</div>
  <a href="/Ryzhikovphp/coursepoint/new-order.php" class="new-order-btn">+ Подать новую заявку</a>

  <?php if ($reviewMsg): ?>
    <div class="success-box show" style="margin-bottom:16px">✅ <?= htmlspecialchars($reviewMsg) ?></div>
  <?php endif; ?>

  <?php if (empty($orders)): ?>
    <div class="card" style="text-align:center;padding:48px 24px;color:var(--muted)">
      <div style="font-size:48px;margin-bottom:16px">📋</div>
      <p style="margin-bottom:20px">У вас пока нет заявок</p>
      <a href="/Ryzhikovphp/coursepoint/new-order.php" class="btn" style="display:inline-block;width:auto;padding:12px 28px;text-decoration:none">Подать заявку</a>
    </div>
  <?php else: ?>
    <?php foreach ($orders as $o): ?>
    <div class="order-card">
      <div class="order-top">
        <div class="order-course"><?= htmlspecialchars($o['course_name']) ?></div>
        <span class="badge <?= $statusClass[$o['status']] ?>"><?= $statusLabel[$o['status']] ?></span>
      </div>
      <div class="order-meta">
        <span>📅 <?= date('d.m.Y', strtotime($o['start_date'])) ?></span>
        <span><?= $payLabel[$o['payment']] ?></span>
      </div>
      <hr class="divider">
      <?php if ($o['status'] !== 'done'): ?>
        <div class="review-locked">🔒 Отзыв доступен только после завершения курса</div>
      <?php elseif ($o['review_text']): ?>
        <div class="existing-review">«<?= htmlspecialchars($o['review_text']) ?>»</div>
      <?php else: ?>
        <div class="review-label">Оставьте отзыв о курсе:</div>
        <form method="POST">
          <input type="hidden" name="application_id" value="<?= $o['id'] ?>">
          <textarea name="review_text" placeholder="Напишите ваши впечатления..."></textarea>
          <button type="submit" class="btn-review">Отправить отзыв</button>
        </form>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</main>
<footer>© 2025 CoursePoint</footer>
</body>
</html>
