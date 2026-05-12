<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/classes/User.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CoursePoint — Онлайн курсы ДПО</title>
<link rel="stylesheet" href="/Ryzhikovphp/coursepoint/assets/style.css">
<script>(function(){const K='cp_theme';function a(d){document.documentElement.classList.toggle('dark',d);}const s=localStorage.getItem(K);a(s?s==='dark':matchMedia('(prefers-color-scheme:dark)').matches);window.toggleTheme=function(){const d=document.documentElement.classList.contains('dark');localStorage.setItem(K,!d?'dark':'light');a(!d);document.getElementById('themeBtn').textContent=!d?'☀️':'🌙';};})()</script>
<style>
.hero{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center;max-width:1100px;margin:0 auto;padding:80px 40px 60px;}
.hero-left{animation:fadeLeft 0.6s ease;}
@keyframes fadeLeft{from{opacity:0;transform:translateX(-24px)}to{opacity:1;transform:translateX(0)}}
.hero-tag{display:inline-flex;align-items:center;gap:7px;background:var(--accent-light);color:var(--accent-dark);padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;letter-spacing:0.4px;margin-bottom:22px;text-transform:uppercase;}
.hero-tag::before{content:'';width:7px;height:7px;background:var(--accent);border-radius:50%;}
h1{font-size:clamp(28px,3.5vw,46px);font-weight:800;line-height:1.18;margin-bottom:18px;letter-spacing:-1px;}
h1 em{font-style:italic;color:var(--accent);font-weight:400;}
.hero-desc{color:var(--muted);font-size:16px;line-height:1.7;margin-bottom:32px;max-width:420px;}
.hero-btns{display:flex;gap:12px;flex-wrap:wrap;}
.hero-right{animation:fadeRight 0.6s ease 0.1s both;}
@keyframes fadeRight{from{opacity:0;transform:translateX(24px)}to{opacity:1;transform:translateX(0)}}
.hero-card{background:#fff;border-radius:24px;padding:28px;box-shadow:var(--shadow-md);border:1px solid var(--border);}
.hc-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
.hc-title{font-weight:700;font-size:15px;}
.hc-badge{background:var(--accent-light);color:var(--accent-dark);padding:3px 10px;border-radius:8px;font-size:11px;font-weight:700;}
.course-list{display:flex;flex-direction:column;gap:10px;margin-bottom:20px;}
.course-item{display:flex;align-items:center;gap:12px;background:var(--bg);border-radius:12px;padding:12px 14px;border:1px solid var(--border);transition:border-color 0.2s;}
.course-item:hover{border-color:var(--accent);}
.ci-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
.ci-icon.g{background:var(--accent-light);}.ci-icon.b{background:#e8f0fb;}.ci-icon.o{background:#fef3e8;}
.ci-info{flex:1;}.ci-name{font-size:13px;font-weight:600;}.ci-meta{font-size:11px;color:var(--muted);margin-top:2px;}
.ci-dot{width:8px;height:8px;border-radius:50%;}
.hc-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;}
.hc-stat{background:var(--bg2);border-radius:10px;padding:12px;text-align:center;}
.hc-stat-num{font-size:20px;font-weight:800;color:var(--accent);}
.hc-stat-label{font-size:10px;color:var(--muted);margin-top:2px;font-weight:600;text-transform:uppercase;}
.slider-section{background:#fff;border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:60px 40px;}
.section-header{text-align:center;margin-bottom:36px;}
.section-label{font-size:11px;font-weight:700;color:var(--accent);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;}
.section-title{font-size:28px;font-weight:800;letter-spacing:-0.5px;}
.slider-wrapper{position:relative;max-width:860px;margin:0 auto;}
.slider-track{overflow:hidden;border-radius:20px;border:1px solid var(--border);box-shadow:var(--shadow);}
.slider-inner{display:flex;transition:transform 0.5s cubic-bezier(0.4,0,0.2,1);}
.slide{min-width:100%;height:280px;display:flex;align-items:center;gap:40px;padding:48px;}
.s1{background:linear-gradient(135deg,#e8f5ee,#d0ebdb);}
.s2{background:linear-gradient(135deg,#e8f0fb,#d0dff5);}
.s3{background:linear-gradient(135deg,#fef3e8,#fce8d0);}
.s4{background:linear-gradient(135deg,#f0e8fb,#e2d0f5);}
html.dark .s1{background:linear-gradient(135deg,#152a1e,#1e3d2a)!important;}
html.dark .s2{background:linear-gradient(135deg,#15202a,#1e2d3d)!important;}
html.dark .s3{background:linear-gradient(135deg,#2a1e10,#3d2a15)!important;}
html.dark .s4{background:linear-gradient(135deg,#1e1530,#2a1d40)!important;}
.slide-big-icon{font-size:72px;flex-shrink:0;}
.stag{display:inline-block;background:rgba(255,255,255,0.75);backdrop-filter:blur(4px);padding:3px 12px;border-radius:20px;font-size:11px;font-weight:700;color:var(--text);margin-bottom:12px;}
.sname{font-size:21px;font-weight:800;color:var(--text);margin-bottom:10px;line-height:1.25;letter-spacing:-0.3px;}
.sdesc{color:var(--muted);font-size:14px;line-height:1.6;}
.slider-btn{position:absolute;top:50%;transform:translateY(-50%);width:42px;height:42px;border-radius:50%;background:#fff;border:1.5px solid var(--border);color:var(--text);font-size:20px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;box-shadow:var(--shadow);z-index:10;}
.slider-btn:hover{background:var(--accent);color:#fff;border-color:var(--accent);}
.slider-prev{left:-21px;}.slider-next{right:-21px;}
.slider-dots{display:flex;gap:8px;justify-content:center;margin-top:20px;}
.dot{width:8px;height:8px;border-radius:50%;background:var(--border);cursor:pointer;transition:all 0.3s;}
.dot.active{background:var(--accent);width:24px;border-radius:4px;}
.courses-section{max-width:1100px;margin:0 auto;padding:70px 40px;}
.courses-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:18px;margin-top:36px;}
.course-card{background:#fff;border:1.5px solid var(--border);border-radius:20px;padding:28px;transition:all 0.25s;}
.course-card:hover{border-color:var(--accent);transform:translateY(-4px);box-shadow:var(--shadow-md);}
.cc-icon{width:52px;height:52px;border-radius:16px;background:var(--accent-light);display:flex;align-items:center;justify-content:center;font-size:26px;margin-bottom:18px;}
.cc-name{font-size:16px;font-weight:700;margin-bottom:8px;line-height:1.35;letter-spacing:-0.2px;}
.cc-desc{color:var(--muted);font-size:13px;line-height:1.65;margin-bottom:20px;}
.cc-footer{display:flex;justify-content:space-between;align-items:center;padding-top:18px;border-top:1px solid var(--border);}
.cc-price{font-size:16px;font-weight:700;color:var(--accent);}
.cc-btn{background:var(--accent-light);color:var(--accent-dark);padding:7px 16px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;transition:all 0.2s;}
.cc-btn:hover{background:var(--accent);color:#fff;}
@media(max-width:480px){.hero{grid-template-columns:1fr;padding:32px 16px;}.hero-right{display:none;}.slider-section{padding:40px 16px;}.slide{padding:24px;gap:16px;}.slide-big-icon{font-size:48px;}.sname{font-size:16px;}.courses-section{padding:40px 16px;}}
</style>
</head>
<body>
<nav>
  <a href="/Ryzhikovphp/coursepoint/index.php" class="logo">Course<span>Point</span></a>
  <div class="nav-links">
    <a href="#courses">Курсы</a>
    <?php if (User::isLoggedIn()): ?>
      <a href="/Ryzhikovphp/coursepoint/orders.php">Мои заявки</a>
      <a href="/Ryzhikovphp/coursepoint/logout.php" class="nav-logout">Выйти</a>
    <?php else: ?>
      <a href="/Ryzhikovphp/coursepoint/login.php">Войти</a>
      <a href="/Ryzhikovphp/coursepoint/register.php" class="btn-cta">Регистрация</a>
    <?php endif; ?>
    <button class="theme-btn" id="themeBtn" onclick="toggleTheme()">🌙</button>
  </div>
</nav>

<section class="hero">
  <div class="hero-left">
    <div class="hero-tag">Дополнительное профобразование</div>
    <h1>Учитесь там,<br>где <em>удобно</em> вам</h1>
    <p class="hero-desc">Онлайн-курсы для IT-специалистов. Получите официальный диплом о дополнительном образовании не выходя из дома.</p>
    <div class="hero-btns">
      <a href="/Ryzhikovphp/coursepoint/register.php" class="btn-primary">Записаться на курс</a>
      <a href="#courses" class="btn-outline">Смотреть курсы →</a>
    </div>
  </div>
  <div class="hero-right">
    <div class="hero-card">
      <div class="hc-header"><div class="hc-title">Мои курсы</div><div class="hc-badge">3 активных</div></div>
      <div class="course-list">
        <div class="course-item"><div class="ci-icon g">⚙️</div><div class="ci-info"><div class="ci-name">Алгоритмизация и программирование</div><div class="ci-meta">Идёт обучение · до 15.07</div></div><div class="ci-dot" style="background:#3d8b5e"></div></div>
        <div class="course-item"><div class="ci-icon b">🎨</div><div class="ci-info"><div class="ci-name">Основы веб-дизайна</div><div class="ci-meta">Заявка принята · с 01.06</div></div><div class="ci-dot" style="background:#3b82f6"></div></div>
        <div class="course-item"><div class="ci-icon o">🗄️</div><div class="ci-info"><div class="ci-name">Проектирование баз данных</div><div class="ci-meta">Завершено ✓</div></div><div class="ci-dot" style="background:#d1d5db"></div></div>
      </div>
      <div class="hc-stats">
        <div class="hc-stat"><div class="hc-stat-num">12</div><div class="hc-stat-label">Курсов</div></div>
        <div class="hc-stat"><div class="hc-stat-num">340+</div><div class="hc-stat-label">Студентов</div></div>
        <div class="hc-stat"><div class="hc-stat-num">98%</div><div class="hc-stat-label">Довольны</div></div>
      </div>
    </div>
  </div>
</section>

<section class="slider-section">
  <div class="section-header">
    <div class="section-label">Популярные направления</div>
    <div class="section-title">Курсы, которые выбирают чаще всего</div>
  </div>
  <div class="slider-wrapper">
    <div class="slider-track">
      <div class="slider-inner" id="sliderInner">
        <div class="slide s1"><div class="slide-big-icon">⚙️</div><div><div class="stag">🔥 Хит продаж</div><div class="sname">Основы алгоритмизации и программирования</div><div class="sdesc">Базовые алгоритмы, структуры данных и первые программы.</div></div></div>
        <div class="slide s2"><div class="slide-big-icon">🎨</div><div><div class="stag">✨ Новинка</div><div class="sname">Основы веб-дизайна</div><div class="sdesc">Figma, UI/UX, адаптивная вёрстка — с нуля до портфолио.</div></div></div>
        <div class="slide s3"><div class="slide-big-icon">🗄️</div><div><div class="stag">📈 Популярный</div><div class="sname">Основы проектирования баз данных</div><div class="sdesc">SQL, нормализация и ER-диаграммы для разработчиков.</div></div></div>
        <div class="slide s4"><div class="slide-big-icon">🌐</div><div><div class="stag">🚀 Продвинутый</div><div class="sname">Полный стек веб-разработки</div><div class="sdesc">HTML, CSS, PHP, MySQL — от вёрстки до готового сервера.</div></div></div>
      </div>
    </div>
    <button class="slider-btn slider-prev" onclick="slide(-1)">&#8249;</button>
    <button class="slider-btn slider-next" onclick="slide(1)">&#8250;</button>
  </div>
  <div class="slider-dots" id="dots"></div>
</section>

<section class="courses-section" id="courses">
  <div class="section-header">
    <div class="section-label">Каталог</div>
    <div class="section-title">Все направления</div>
  </div>
  <div class="courses-grid">
    <div class="course-card"><div class="cc-icon">⚙️</div><div class="cc-name">Основы алгоритмизации и программирования</div><div class="cc-desc">Алгоритмы, структуры данных и первый рабочий код.</div><div class="cc-footer"><span class="cc-price">от 4 990 ₽</span><a href="/Ryzhikovphp/coursepoint/register.php" class="cc-btn">Записаться</a></div></div>
    <div class="course-card"><div class="cc-icon">🎨</div><div class="cc-name">Основы веб-дизайна</div><div class="cc-desc">Figma, прототипирование, UX-исследования и адаптивный дизайн.</div><div class="cc-footer"><span class="cc-price">от 6 490 ₽</span><a href="/Ryzhikovphp/coursepoint/register.php" class="cc-btn">Записаться</a></div></div>
    <div class="course-card"><div class="cc-icon">🗄️</div><div class="cc-name">Основы проектирования баз данных</div><div class="cc-desc">MySQL, нормализация, ER-диаграммы и SQL-запросы.</div><div class="cc-footer"><span class="cc-price">от 5 290 ₽</span><a href="/Ryzhikovphp/coursepoint/register.php" class="cc-btn">Записаться</a></div></div>
  </div>
</section>

<footer>© 2025 CoursePoint — Портал дополнительного профессионального образования</footer>

<script>
let cur=0,total=4;
const inner=document.getElementById('sliderInner');
const dotsEl=document.getElementById('dots');
for(let i=0;i<total;i++){const d=document.createElement('div');d.className='dot'+(i===0?' active':'');d.onclick=()=>goTo(i);dotsEl.appendChild(d);}
function goTo(n){cur=(n+total)%total;inner.style.transform=`translateX(-${cur*100}%)`;document.querySelectorAll('.dot').forEach((d,i)=>d.classList.toggle('active',i===cur));}
function slide(dir){goTo(cur+dir);}
setInterval(()=>slide(1),3000);
// Update theme button on load
document.addEventListener('DOMContentLoaded',function(){
  document.getElementById('themeBtn').textContent=document.documentElement.classList.contains('dark')?'☀️':'🌙';
});
</script>
</body>
</html>
