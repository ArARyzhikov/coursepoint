<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Application.php';

User::requireAuth();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseName = trim($_POST['course_name'] ?? '');
    $startDate  = trim($_POST['start_date'] ?? '');
    $payment    = $_POST['payment'] ?? 'cash';

    if (!$courseName)
        $errors['course_name'] = 'Укажите название курса';
    if (!preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $startDate))
        $errors['start_date'] = 'Дата в формате ДД.ММ.ГГГГ';
    if (!in_array($payment, ['cash', 'transfer']))
        $errors['payment'] = 'Выберите способ оплаты';

    if (empty($errors)) {
        // Конвертируем дату ДД.ММ.ГГГГ → ГГГГ-ММ-ДД для MySQL
        [$d, $m, $y] = explode('.', $startDate);
        $mysqlDate = "$y-$m-$d";

        $app = new Application();
        $result = $app->create((int)$_SESSION['user_id'], $courseName, $mysqlDate, $payment);
        if ($result['success']) $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Новая заявка — CoursePoint</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/Ryzhikovphp/coursepoint/assets/style.css">
<script>(function(){const K='cp_theme';function a(d){document.documentElement.classList.toggle('dark',d);}const s=localStorage.getItem(K);a(s?s==='dark':matchMedia('(prefers-color-scheme:dark)').matches);window.toggleTheme=function(){const d=document.documentElement.classList.contains('dark');localStorage.setItem(K,!d?'dark':'light');a(!d);document.getElementById('themeBtn').textContent=!d?'☀️':'🌙';};})()</script>
</head>
<body>
<nav>
  <a href="/Ryzhikovphp/coursepoint/index.php" class="logo">Course<span>Point</span></a>
  <div class="nav-links">
    <a href="/Ryzhikovphp/coursepoint/orders.php">Мои заявки</a>
    <a href="/Ryzhikovphp/coursepoint/new-order.php" class="active">Новая заявка</a>
    <a href="/Ryzhikovphp/coursepoint/logout.php" class="nav-logout">Выйти</a>
    <button class="theme-btn" id="themeBtn" onclick="toggleTheme()">🌙</button>
  </div>
</nav>
<main style="max-width:560px;margin:0 auto;padding:44px 24px;">
  <div class="page-title">Новая заявка</div>
  <div class="page-sub">Заполните форму для записи на курс</div>

  <?php if ($success): ?>
    <div class="success-box show">✅ Заявка успешно отправлена на рассмотрение!</div>
  <?php endif; ?>

  <div class="card">
    <form method="POST" novalidate>
      <div class="field">
        <label>Наименование курса</label>
        <input type="text" name="course_name" placeholder="Введите название курса"
               value="<?= htmlspecialchars($_POST['course_name'] ?? '') ?>"
               class="<?= isset($errors['course_name']) ? 'err' : '' ?>">
        <?php if (isset($errors['course_name'])): ?><div class="err-msg show"><?= $errors['course_name'] ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label>Желаемая дата начала обучения</label>
        <input type="text" name="start_date" id="startDate" placeholder="ДД.ММ.ГГГГ" maxlength="10"
               value="<?= htmlspecialchars($_POST['start_date'] ?? '') ?>"
               class="<?= isset($errors['start_date']) ? 'err' : '' ?>">
        <?php if (isset($errors['start_date'])): ?><div class="err-msg show"><?= $errors['start_date'] ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label>Способ оплаты</label>
        <div class="radio-group">
          <label class="radio-opt">
            <input type="radio" name="payment" value="cash" <?= ($_POST['payment'] ?? 'cash') === 'cash' ? 'checked' : '' ?>>
            <span>💵 Наличными</span>
          </label>
          <label class="radio-opt">
            <input type="radio" name="payment" value="transfer" <?= ($_POST['payment'] ?? '') === 'transfer' ? 'checked' : '' ?>>
            <span>📱 Перевод по номеру телефона</span>
          </label>
        </div>
      </div>
      <button type="submit" class="btn">Отправить заявку</button>
    </form>
  </div>
</main>
<footer>© 2025 CoursePoint</footer>
<script>
document.getElementById('startDate').addEventListener('input',function(e){
  let v=e.target.value.replace(/\D/g,'');
  if(v.length>2)v=v.substring(0,2)+'.'+v.substring(2);
  if(v.length>5)v=v.substring(0,5)+'.'+v.substring(5,9);
  e.target.value=v;
});
</script>
</body>
</html>
