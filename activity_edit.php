<?php
session_start();
include('db.php');

// ✅ 只有管理員能編輯
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'M') {
    die("你沒有權限編輯活動！");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$msg = '';
$event = [
    'id' => $id,
    'name' => '',
    'description' => ''
];

// 嘗試從資料庫取得活動
if ($id > 0) {
    $sql = "SELECT * FROM event WHERE id=$id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows === 1) {
        $event = $result->fetch_assoc();
    }
}

// 如果送出更新
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $desc = mysqli_real_escape_string($conn, $_POST['description'] ?? '');

    if ($name && $desc) {
        if ($event['id'] > 0) {
            // 更新既有活動
            $update = "UPDATE event SET name='$name', description='$desc' WHERE id={$event['id']}";
            if ($conn->query($update)) {
                header("Location: index.php");
                exit;
            } else {
                $msg = "更新失敗：" . $conn->error;
            }
        } else {
            // 若資料庫中沒有這筆，則自動新增
            $insert = "INSERT INTO event (name, description) VALUES ('$name', '$desc')";
            if ($conn->query($insert)) {
                header("Location: index.php");
                exit;
            } else {
                $msg = "新增失敗：" . $conn->error;
            }
        }
    } else {
        $msg = "請填寫完整資料";
    }
}
?>

<?php include('header.php'); ?>

<h1 class="mb-4">編輯活動</h1>

<?php if ($msg): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="post" class="border p-4 rounded bg-light">
  <div class="mb-3">
    <label for="name" class="form-label">活動名稱</label>
    <input type="text" id="name" name="name" class="form-control"
           value="<?= htmlspecialchars($_POST['name'] ?? $event['name']) ?>" required>
  </div>

  <div class="mb-3">
    <label for="description" class="form-label">活動說明</label>
    <textarea id="description" name="description" class="form-control" rows="3" required><?= htmlspecialchars($_POST['description'] ?? $event['description']) ?></textarea>
  </div>

  <button type="submit" class="btn btn-primary">更新</button>
  <a href="index.php" class="btn btn-secondary">取消</a>
</form>

<?php include('footer.php'); ?>