<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Application.php';

User::requireAdmin();

$app = new Application();

// AJAX — смена статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_status'])) {
    $id     = (int)$_POST['id'];
    $status = $_POST['status'];
    $ok = $app->updateStatus($id, $status);
    echo json_encode(['success' => $ok]);
    exit;
}

$filter  = $_GET['status'] ?? '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$data    = $app->getAll($filter, $page, 10);
$stats   = $app->getStats();

$statusLabel = ['new' => 'Новая', 'learning' => 'Идёт обучение', 'done' => 'Обучение завершено'];
$statusClass = ['new' => 'b-new', 'learning' => 'b-learn', 'done' => 'b-done'];
$payLabel    = ['cash' => 'Наличными', 'transfer' => 'Перевод'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Администратор — CoursePoint</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/Ryzhikovphp/coursepoint/assets/style.css">
<script>(function(){const K='cp_theme';function a(d){document.documentElement.classList.toggle('dark',d);}const s=localStorage.getItem(K);a(s?s==='dark':matchMedia('(prefers-color-scheme:dark)').matches);window.toggleTheme=function(){const d=document.documentElement.classList.contains('dark');localStorage.setItem(K,!d?'dark':'light');a(!d);document.getElementById('themeBtn').textContent=!d?'☀️':'🌙';};})()</script>
</head>
<body>
<nav>
  <a href="/Ryzhikovphp/coursepoint/index.php" class="logo">Course<span>Point</span></a>
  <div class="nav-links">
    <span class="admin-tag">АДМИНИСТРАТОР</span>
    <a href="/Ryzhikovphp/coursepoint/admin.php" class="active">Панель</a>
    <a href="/Ryzhikovphp/coursepoint/logout.php" class="nav-logout">Выйти</a>
    <button class="theme-btn" id="themeBtn" onclick="toggleTheme()">🌙</button>
  </div>
</nav>
<main style="padding:32px 32px 48px;max-width:1140px;margin:0 auto;">
  <div class="top-bar">
    <div><div class="page-title">Панель администратора</div><div class="page-sub">Управление заявками пользователей</div></div>
    <div class="stats">
      <div class="stat"><div class="stat-num"><?= $stats['total'] ?></div><div class="stat-label">Всего</div></div>
      <div class="stat"><div class="stat-num n-num"><?= $stats['new_count'] ?></div><div class="stat-label">Новых</div></div>
      <div class="stat"><div class="stat-num l-num"><?= $stats['learning_count'] ?></div><div class="stat-label">Учатся</div></div>
      <div class="stat"><div class="stat-num d-num"><?= $stats['done_count'] ?></div><div class="stat-label">Завершено</div></div>
    </div>
  </div>

  <!-- Фильтры -->
  <div class="filters">
    <?php foreach ([''=>'Все','new'=>'Новые','learning'=>'Идёт обучение','done'=>'Завершено'] as $val=>$lbl): ?>
      <a href="?status=<?= $val ?>" class="fbtn <?= $filter===$val?'active':'' ?>"><?= $lbl ?></a>
    <?php endforeach; ?>
  </div>

  <!-- Таблица -->
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Пользователь</th><th>Курс</th><th>Дата начала</th><th>Оплата</th><th>Статус</th><th>Изменить статус</th></tr></thead>
      <tbody>
        <?php foreach ($data['items'] as $o): ?>
        <tr>
          <td style="color:var(--muted);font-weight:600"><?= $o['id'] ?></td>
          <td class="td-user"><?= htmlspecialchars($o['full_name']) ?><small><?= htmlspecialchars($o['login']) ?></small></td>
          <td><?= htmlspecialchars($o['course_name']) ?></td>
          <td><?= date('d.m.Y', strtotime($o['start_date'])) ?></td>
          <td><?= $payLabel[$o['payment']] ?></td>
          <td><span class="badge <?= $statusClass[$o['status']] ?>" id="badge-<?= $o['id'] ?>"><?= $statusLabel[$o['status']] ?></span></td>
          <td>
            <select class="ss" onchange="changeStatus(<?= $o['id'] ?>, this.value, this)">
              <option value="new" <?= $o['status']==='new'?'selected':'' ?>>Новая</option>
              <option value="learning" <?= $o['status']==='learning'?'selected':'' ?>>Идёт обучение</option>
              <option value="done" <?= $o['status']==='done'?'selected':'' ?>>Обучение завершено</option>
            </select>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($data['items'])): ?>
          <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--muted)">Заявок нет</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Пагинация -->
  <?php if ($data['pages'] > 1): ?>
  <div class="pagination">
    <?php for ($i = 1; $i <= $data['pages']; $i++): ?>
      <a href="?status=<?= $filter ?>&page=<?= $i ?>" class="pbtn <?= $data['current']===$i?'active':'' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</main>

<div class="toast" id="toast">✅ Статус заявки обновлён</div>
<footer>© 2025 CoursePoint</footer>

<script>
const SL={new:'Новая',learning:'Идёт обучение',done:'Обучение завершено'};
const SC={new:'b-new',learning:'b-learn',done:'b-done'};

function changeStatus(id, status, sel) {
  fetch('/Ryzhikovphp/coursepoint/admin.php', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:`ajax_status=1&id=${id}&status=${status}`
  })
  .then(r=>r.json())
  .then(data=>{
    if(data.success){
      const badge=document.getElementById('badge-'+id);
      badge.textContent=SL[status];
      badge.className='badge '+SC[status];
      const t=document.getElementById('toast');
      t.classList.add('show');
      setTimeout(()=>t.classList.remove('show'),2500);
    }
  });
}
</script>
</body>
</html>
