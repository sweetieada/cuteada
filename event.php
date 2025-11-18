<?php
require 'db.php';
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM event ORDER BY id ASC");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="zh-TW">
<head>
<meta charset="UTF-8">
<title>活動資訊</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">首頁</a>
    <a href="event.php">活動資訊</a>
    <a href="job.php">求才資訊</a>
    <a href="logout.php">登出</a>
</nav>

<div style="width:90%;margin:auto;padding:30px 0;">
    <h2>活動資訊</h2>
    <?php foreach($events as $event): ?>
    <div style="background:#fff;border-radius:10px;padding:20px;margin:15px 0;box-shadow:0 2px 5px rgba(0,0,0,0.1);">
        <h3><?= htmlspecialchars($event['name']) ?></h3>
        <p><?= htmlspecialchars($event['description']) ?></p>
    </div>
    <?php endforeach; ?>
</div>

<footer>
    <p>聯絡方式</p>
    <p>Email: benwu@im.fju.edu.tw<br>電話：02-29053938</p>
</footer>
</body>
</html>