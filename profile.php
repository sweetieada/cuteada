<?php
session_start();
include('db.php');

// ✅ 確保使用者已登入
if (!isset($_SESSION['account'])) {
    header("Location: login.php");
    exit;
}

$account = $_SESSION['account'];
$msg = '';
$success = '';

// 取得目前使用者資料
$sql = "SELECT * FROM user WHERE account='$account'";
$result = $conn->query($sql);
if (!$result || $result->num_rows !== 1) {
    die("找不到使用者資料！");
}
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '') {
        $msg = "姓名不能為空";
    } else {
        // 預設僅更新姓名
        $update_fields = ["name='$name'"];

        // 如果輸入舊密碼，就進行密碼驗證與更新
        if ($old || $new || $confirm) {
            if ($old !== $user['password']) {
                $msg = "舊密碼錯誤";
            } elseif ($new === '' || $confirm === '') {
                $msg = "請完整填寫新密碼與確認密碼";
            } elseif ($new !== $confirm) {
                $msg = "新密碼與確認密碼不一致";
            } else {
                $update_fields[] = "password='$new'";
            }
        }

        // 若沒有錯誤，執行更新
        if ($msg === '') {
            $update_sql = "UPDATE user SET " . implode(',', $update_fields) . " WHERE account='$account'";
            if ($conn->query($update_sql)) {
                $_SESSION['name'] = $name; // 即時更新頁面顯示姓名
                $success = "更新成功！";
            } else {
                $msg = "更新失敗：" . $conn->error;
            }
        }
    }
}
?>

<?php include('header.php'); ?>

<h1 class="mb-4">個人資料</h1>

<?php if ($msg): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<?php if ($success): ?>
  <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="post" class="border p-4 rounded bg-light">
  <div class="mb-3">
    <label class="form-label">帳號</label>
    <input type="text" class="form-control" value="<?= htmlspecialchars($user['account']) ?>" readonly>
  </div>

  <div class="mb-3">
    <label for="name" class="form-label">姓名</label>
    <input type="text" id="name" name="name" class="form-control"
           value="<?= htmlspecialchars($user['name']) ?>" required>
  </div>

  <hr>
  <h5 class="mt-4">修改密碼（可留空代表不修改）</h5>

  <div class="mb-3">
    <label for="old_password" class="form-label">舊密碼</label>
    <input type="password" id="old_password" name="old_password" class="form-control">
  </div>

  <div class="mb-3">
    <label for="new_password" class="form-label">新密碼</label>
    <input type="password" id="new_password" name="new_password" class="form-control">
  </div>

  <div class="mb-3">
    <label for="confirm_password" class="form-label">確認新密碼</label>
    <input type="password" id="confirm_password" name="confirm_password" class="form-control">
  </div>

  <button type="submit" class="btn btn-primary">更新</button>
</form>

<?php include('footer.php'); ?>