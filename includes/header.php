<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Dashboard';
$activePage = $activePage ?? 'dashboard';
$userName = $_SESSION['full_name'] ?? 'Administrator';
$initial = strtoupper(substr($userName, 0, 1));
$base = '/MIS_SYSTEM/';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | MIS_SYSTEM PRO</title>
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<div class="sidebar-backdrop" id="backdrop"></div>
<aside class="sidebar" id="sidebar">
  <a class="brand" href="<?= $base ?>dashboard/index.php">
    <span class="brand-logo">M</span><span><b>MIS_SYSTEM</b><small>PRO MANAGEMENT</small></span>
  </a>
  <div class="nav-caption">WORKSPACE</div>
  <?php
  $links = [
    'dashboard'=>['Dashboard','▦','dashboard/index.php'],
    'students'=>['Students','♙','students/index.php'],
    'teachers'=>['Teachers','♧','teachers/index.php'],
    'courses'=>['Courses','▤','courses/index.php'],
    'classes'=>['Classes','▣','classes/index.php'],
    'attendance'=>['Attendance','✓','attendance/index.php'],
    'reports'=>['Reports','▥','reports/index.php'],
    'settings'=>['Settings','⚙','settings/index.php']
  ];
  foreach ($links as $key=>$link):
  ?>
  <a class="nav-link <?= $activePage === $key ? 'active' : '' ?>" href="<?= $base . $link[2] ?>">
    <span class="nav-icon"><?= $link[1] ?></span><?= e($link[0]) ?>
  </a>
  <?php endforeach; ?>
  <div class="nav-caption">ACCOUNT</div>
  <a class="nav-link logout" href="<?= $base ?>auth/logout.php"><span class="nav-icon">↪</span>Logout</a>
  <div class="sidebar-bottom">MIS_SYSTEM PRO<br><small>Management workspace</small></div>
</aside>
<div class="main-area">
<header class="topbar">
  <div class="topbar-title">
    <button class="menu-toggle" id="menuToggle" type="button">☰</button>
    <div><h2><?= e($pageTitle) ?></h2><small>Management / <?= e($pageTitle) ?></small></div>
  </div>
  <div class="user-menu"><span class="avatar"><?= e($initial) ?></span><span><b><?= e($userName) ?></b><small><?= e(ucfirst($_SESSION['role'] ?? 'admin')) ?></small></span></div>
</header>
<main class="content">
<?php show_flash(); ?>
