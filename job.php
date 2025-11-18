<?php
include("header.php");

if(!isset($_SESSION['account'])){
    header("Location: login.php");
    exit();
}

require_once "db.php";

$sql = "SELECT * FROM job";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>工作列表</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>
<body>
    <h2>工作列表</h2>
    <a href="job_insert.php" class="btn btn-primary">新增</a>
    <table id="jobTable" class="display">
        <thead>
            <tr>
                <th>編號</th>
                <th>公司</th>
                <th>內容</th>
                <th>發佈日期</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['postid'] ?></td>
                <td><?= $row['company'] ?></td>
                <td><?= $row['content'] ?></td>
                <td><?= $row['pdate'] ?></td>
                <td><a href="job_delete.php?postid=<?= $row['postid'] ?>" class="btn btn-primary">刪除</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <script>
        $(document).ready(function(){
            $('#jobTable').DataTable();
        });
    </script>
</body>
</html>
