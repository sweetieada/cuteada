<?php 
include('header.php');
if(!isset($_SESSION['account'])){
    header("Location: login.php");
    exit();
}

// 取得登入者角色
$role = $_SESSION['role'] ?? '';
?>

<h2>迎新茶會報名</h2>

<form method="post" action="status.php">
  <?php if ($role !== 'M' && $role !== 'T'): ?>
  <div class="mb-3">
    <label>身分：</label><br/>
    <input type="radio" name="role" value="teacher" id="teacher" <?= (isset($_POST['role']) && $_POST['role']=='teacher') ? 'checked' : '' ?> /> 
    <label for="teacher">老師</label>
    <input type="radio" name="role" value="student" id="student" <?= (isset($_POST['role']) && $_POST['role']=='student') ? 'checked' : '' ?> />
    <label for="student">學生</label>
  </div>
  <?php endif; ?>

  <div class="mb-3">
    <label>是否用餐：</label><br/>
    <input type="radio" name="meal" value="yes" id="meal_yes" <?= (isset($_POST['meal']) && $_POST['meal']=='yes') ? 'checked' : '' ?> />
    <label for="meal_yes">用餐</label>
    <input type="radio" name="meal" value="no" id="meal_no" <?= (isset($_POST['meal']) && $_POST['meal']=='no') ? 'checked' : '' ?> />
    <label for="meal_no">不用餐</label>
  </div>

  <button type="submit" class="btn btn-primary">計算費用</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $meal = $_POST['meal'] ?? '';
  $cost = 0;

  // 管理員或老師直接免費
  if ($role === 'M' || $role === 'T') {
      $cost = 0; // 無論用餐與否都免費
  } else {
      $userRole = $_POST['role'] ?? '';
      if ($userRole === 'teacher') $cost = 0;
      elseif ($userRole === 'student') $cost = ($meal === 'yes') ? 60 : 0;
  }

  echo "<div class='alert alert-info mt-3'>您的報名費用是：<strong>{$cost} 元</strong></div>";
}
?>

<?php include('footer.php'); ?>

