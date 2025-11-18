<?php
$server = "localhost";
$user = "root";
$password = "";  // 若有密碼就填寫
$dbname = "practice";

$conn = new mysqli($server, $user, $password, $dbname);

if ($conn->connect_error) {
    die("連線失敗: " . $conn->connect_error);
}
?>
