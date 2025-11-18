<?php
include("db.php");

if(isset($_POST['account']) && isset($_POST['password'])) {
    // 防止 SQL Injection
    $account = mysqli_real_escape_string($conn, $_POST['account']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // 查詢資料庫帳號
    $sql = "SELECT * FROM user WHERE account='$account'";
    $result = $conn->query($sql);

    if($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        // 檢查密碼
        if($row['password'] === $password) {
            $_SESSION['loggedin'] = true;
            $_SESSION['account'] = $row['account'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];
            
            // 登入成功，導向首頁或工作頁
            header("Location: job.php");
            exit();
        } else {
            echo "密碼錯誤";
        }
    } else {
        echo "帳號不存在";
    }
} else {
    echo "請輸入帳號與密碼";
}
?>
