<?php
session_start(); // <- 這行很重要
include('db.php');

// 權限檢查
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'M') {
    die("你沒有權限執行此操作！");
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM event WHERE id=$id";
    $conn->query($sql);
}

header("Location: index.php"); // 或 activity.php
exit;
