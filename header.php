<?php
// 一定要先啟動 session（防止頁面 session 無效）
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current = basename($_SERVER['PHP_SELF']); // 目前頁面名稱
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8" />
  <title>活動報名系統</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">活動報名系統</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= ($current == 'index.php') ? 'active' : '' ?>" href="index.php">首頁</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current == 'status.php') ? 'active' : '' ?>" href="status.php">迎新茶會報名</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current == 'conference.php') ? 'active' : '' ?>" href="conference.php">資管一日營報名</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current == 'job.php') ? 'active' : '' ?>" href="job.php">求職資料</a>
        </li>

        <?php if (isset($_SESSION['account'])): ?>
          <li class="nav-item">
            <a class="nav-link <?= ($current == 'profile.php') ? 'active' : '' ?>" href="profile.php">個人資料</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-warning" href="logout.php">
              登出 (<?= htmlspecialchars($_SESSION['name']) ?>)
            </a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link <?= ($current == 'login.php') ? 'active' : '' ?>" href="login.php">登入</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">