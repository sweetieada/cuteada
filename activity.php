<?php
include('db.php');

// 取得所有活動
$sql = "SELECT * FROM event ORDER BY id ASC";
$result = $conn->query($sql);
?>

<?php include('header.php'); ?>

<h1>活動列表</h1>

<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'M'): ?>
    <a href="activity_insert.php" class="btn btn-primary mb-3">新增活動</a>
<?php endif; ?>

<table id="activityTable" class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>名稱</th>
            <th>介紹</th>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'M'): ?>
                <th>操作</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'M'): ?>
            <td>
                <a href="activity_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('確定刪除?')">刪除</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<!-- 可加 DataTable -->
<script>
$(document).ready(function() {
    $('#activityTable').DataTable();
});
</script>

<?php include('footer.php'); ?>
