<?php
session_start();
require_once('../../config/db.php'); // 引入数据库连接

// 实例化数据库连接
$database = new Database();
$pdo = $database->getConnection(); // 获取连接对象

// 检查用户是否登录
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php'); // 未登录，跳转到登录页面
    exit;
}

// 获取当前登录用户的基本信息
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 如果用户不存在，跳转到登录页面
if (!$user) {
    header('Location: ../login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户首页</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css">
</head>
<body>

    <!-- 公共头部 -->
    <?php include('../header.php'); ?>

    <div class="container">
        <h1>欢迎，<?php echo htmlspecialchars($user['user_name']); ?>!</h1>
        
        <!-- 用户信息 -->
        <div class="user-info">
            <p><strong>用户名：</strong><?php echo htmlspecialchars($user['user_name']); ?></p>
            <p><strong>邮箱：</strong><?php echo htmlspecialchars($user['user_email']); ?></p>
            <p><strong>电话：</strong><?php echo htmlspecialchars($user['user_phone']); ?></p>
        </div>

        <!-- 用户操作 -->
        <div class="user-actions">
            <h3>快捷操作：</h3>
            <ul>
                <li><a href="water_bill.php">查看我的水费</a></li>
                <li><a href="profile.php">修改个人信息</a></li>
                <li><a href="../logout.php">注销登录</a></li>
            </ul>
        </div>

        <!-- 用户水费信息展示 -->
        <div class="water-info">
            <h3>我的水费情况：</h3>
            <?php
            // 获取当前用户的水表数据
            $sql = "SELECT * FROM water_data WHERE user_id = ? ORDER BY record_date DESC LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user_id]);
            $water_data = $stmt->fetch();

            if ($water_data) {
                // 计算水费
                $sql_fees = "SELECT * FROM fees LIMIT 1";
                $stmt_fees = $pdo->query($sql_fees);
                $fees = $stmt_fees->fetch();

                // 计算水费
                $water_use = $water_data['water_use'];
                $pay_num = 0;
                if ($water_use <= 216) {
                    $pay_num = $fees['fees_one'] * $water_use;
                } elseif ($water_use <= 300) {
                    $pay_num = $fees['fees_one'] * 216 + $fees['fees_two'] * ($water_use - 216);
                } else {
                    $pay_num = $fees['fees_one'] * 216 + $fees['fees_two'] * (300 - 216) + $fees['fees_three'] * ($water_use - 300);
                }

                echo "<p><strong>上月读数：</strong>" . $water_data['last_month_data'] . " m³</p>";
                echo "<p><strong>本月读数：</strong>" . $water_data['month_data'] . " m³</p>";
                echo "<p><strong>本月用水量：</strong>" . $water_data['water_use'] . " m³</p>";
                echo "<p><strong>本月水费：</strong>￥" . number_format($pay_num, 2) . "</p>";
            } else {
                echo "<p>没有找到您的水表数据，请稍后再试。</p>";
            }
            ?>
        </div>
    </div>

    <!-- 公共尾部 -->
    <?php include('../footer.php'); ?>

</body>
</html>
