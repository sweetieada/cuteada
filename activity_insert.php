<?php
session_start(); // 一定要先啟動 session
include('db.php');

// 只有管理員可以新增
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'M') {
    die("你沒有權限執行此操作！");
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');

    if ($name && $description) {
        $sql = "INSERT INTO event (name, description) VALUES ('$name', '$description')";
        if ($conn->query($sql)) {
            header("Location: index.php"); // 新增成功回首頁
            exit;
        } else {
            $msg = "新增失敗: " . $conn->error;
        }
    } else {
        $msg = "請填寫完整資料";
    }
}
?>

<?php include('header.php'); ?>

<div class="container mt-4">
    <h1>新增活動</h1>

    <?php if ($msg): ?>
        <div class="alert alert-danger mt-3"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post" action="activity_insert.php">
        <div class="mb-3">
            <label for="name" class="form-label">活動名稱</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">活動介紹</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">新增</button>
    </form>
</div>

<?php include('footer.php'); ?>

