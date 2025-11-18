<?php
session_start();
include('db.php'); // 資料庫連線

// 取得資料庫新增活動
$events = [];
$result = $conn->query("SELECT * FROM event ORDER BY id ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
}
?>

<?php include('header.php'); ?>

<div class="text-center mt-4">
    <h1>歡迎來到活動報名系統</h1>
    <p class="lead">請使用上方導覽列前往各活動報名頁面。</p>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'M'): ?>
        <div class="mb-4 text-end">
            <a href="activity_insert.php" class="btn btn-success">新增活動</a>
        </div>
    <?php endif; ?>

    <div class="row mt-3 justify-content-center">
        <!-- 固定活動：迎新茶會 -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <h5 class="card-title">迎新茶會</h5>
                    <p class="card-text">老師免費，學生用餐 60 元，不用餐免費。</p>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'M'): ?>
                        <a href="activity_edit.php?id=1" class="btn btn-warning me-2">編輯</a>
                        <a href="activity_delete.php?id=1" class="btn btn-danger" onclick="return confirm('確定要刪除這個活動嗎？')">刪除</a>
                    <?php else: ?>
                        <a href="status.php" class="btn btn-primary">前往報名</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 固定活動：資管一日營 -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <h5 class="card-title">資管一日營</h5>
                    <p class="card-text">老師免費，學生上午場 150 元，下午場 100 元，午餐 50 元。</p>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'M'): ?>
                        <a href="activity_edit.php?id=2" class="btn btn-warning me-2">編輯</a>
                        <a href="activity_delete.php?id=2" class="btn btn-danger" onclick="return confirm('確定要刪除這個活動嗎？')">刪除</a>
                    <?php else: ?>
                        <a href="conference.php" class="btn btn-primary">前往報名</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 資料庫新增活動 -->
        <?php foreach ($events as $event): ?>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?= htmlspecialchars($event['name']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($event['description']) ?></p>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'M'): ?>
                            <a href="activity_edit.php?id=<?= $event['id'] ?>" class="btn btn-warning me-2">編輯</a>
                            <a href="activity_delete.php?id=<?= $event['id'] ?>" class="btn btn-danger" onclick="return confirm('確定要刪除這個活動嗎？')">刪除</a>
                        <?php else: ?>
                            <a href="#" class="btn btn-primary">前往報名</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include('footer.php'); ?>
