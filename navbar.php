<?php
$current = basename($_SERVER['PHP_SELF']); // 取得當前頁面的檔案名稱
?>

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">我的網站</a>
    <ul class="nav">
      <li class="nav-item">
        <a class="nav-link <?= ($current == 'index.php') ? 'active' : '' ?>" href="index.php">首頁</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= ($current == 'about.php') ? 'active' : '' ?>" href="about.php">關於我們</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= ($current == 'contact.php') ? 'active' : '' ?>" href="contact.php">聯絡我們</a>
      </li>
    </ul>
  </div>
</nav>