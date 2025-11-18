<?php
session_start(); // ✅ 一定要在最上面啟動 session
include('db.php'); // 資料庫連線

$msg = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $account = mysqli_real_escape_string($conn, $_POST["account"] ?? '');
    $password = mysqli_real_escape_string($conn, $_POST["password"] ?? '');

    $sql = "SELECT * FROM user WHERE account='$account'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if ($row['password'] === $password) {  // 作業允許明文密碼
            $_SESSION['account'] = $row['account'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role']; // ✅ 這行很重要
            header("Location: index.php");
            exit;
        } else {
            $msg = "密碼錯誤";
        }
    } else {
        $msg = "帳號不存在";
    }
}
?>

<?php include('header.php'); ?>

<h1>登入</h1>

<form method="post" action="login.php">
    <div class="mb-3">
        <label for="account" class="form-label">帳號</label>
        <input type="text" class="form-control" id="account" name="account" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">密碼</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">登入</button>
</form>

<?php if ($msg): ?>
    <div class="alert alert-danger mt-3" role="alert">
        <?=htmlspecialchars($msg)?>
    </div>
<?php endif; ?>

<?php include('footer.php'); ?>

