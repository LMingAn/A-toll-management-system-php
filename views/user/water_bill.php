<?php
session_start();
require_once('../../config/db.php');

// 确保用户已登录
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php"); // 未登录则跳转到登录页面
    exit;
}

// 实例化数据库连接
$database = new Database();
$pdo = $database->getConnection(); // 获取连接对象

$user_id = $_SESSION['user_id']; // 当前登录用户的ID

// 获取用户的最新水表记录
$sqlWaterData = "SELECT * FROM water_data WHERE user_id = ? ORDER BY record_date DESC LIMIT 1";
$stmtWaterData = $pdo->prepare($sqlWaterData);
$stmtWaterData->execute([$user_id]);
$waterData = $stmtWaterData->fetch();

if (!$waterData) {
    $_SESSION['water_bill_error'] = '未找到您的水表记录';
    header('Location: dashboard.php'); // 如果没有找到水表记录，跳转回首页
    exit;
}

// 查询收费标准
$sqlFees = "SELECT * FROM fees LIMIT 1";
$stmtFees = $pdo->prepare($sqlFees);
$stmtFees->execute();
$fees = $stmtFees->fetch();

// 计算水费
$water_use = $waterData['water_use']; // 获取本月用水量
$total_fee = 0;

// 按照收费标准计算费用
if ($water_use <= 216) {
    $total_fee = $water_use * $fees['fees_one'];
} elseif ($water_use > 216 && $water_use <= 300) {
    $total_fee = (216 * $fees['fees_one']) + (($water_use - 216) * $fees['fees_two']);
} else {
    $total_fee = (216 * $fees['fees_one']) + (84 * $fees['fees_two']) + (($water_use - 300) * $fees['fees_three']);
}

// 处理支付
if (isset($_POST['pay'])) {
    // 获取支付金额
    $pay_amount = $total_fee;

    // 插入支付记录到 pay 表
    $pay_id = 'P' . substr(time(), -5) . rand(1000, 9999); // 生成唯一的支付ID
    $pay_time = date('Y-m-d H:i:s'); // 当前支付时间
    $water_id = $waterData['water_id']; // 关联的水表记录ID

    // 向数据库插入支付记录
    $insertPaySql = "INSERT INTO pay (pay_id, water_id, fees_id, pay_num, pay_time) VALUES (?, ?, ?, ?, ?)";
    $insertPayStmt = $pdo->prepare($insertPaySql);

    try {
        $insertPayStmt->execute([$pay_id, $water_id, $fees['fees_id'], $pay_amount, $pay_time]);
        
        // 支付成功，设置成功消息
        $_SESSION['payment_success'] = '支付成功！您的水费已缴纳。';
        header('Location: water_bill.php'); // 支付成功后刷新页面
        exit;
    } catch (PDOException $e) {
        $_SESSION['payment_error'] = '支付失败，请稍后再试。';
        header('Location: water_bill.php'); // 支付失败时返回
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>我的水费账单 - 自来水收费系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css">
</head>
<body>
    <?php include '../../views/header.php'; ?>

    <div class="container">
        <h2 class="form-title">我的水费账单</h2>

        <!-- 显示操作消息 -->
        <?php if (isset($_SESSION['water_bill_error'])): ?>
            <div class="error-message">
                <?php echo $_SESSION['water_bill_error']; unset($_SESSION['water_bill_error']); ?>
            </div>
        <?php endif; ?>

        <!-- 显示支付成功消息 -->
        <?php if (isset($_SESSION['payment_success'])): ?>
            <div class="success-message">
                <?php echo $_SESSION['payment_success']; unset($_SESSION['payment_success']); ?>
            </div>
        <?php endif; ?>

        <!-- 显示支付失败消息 -->
        <?php if (isset($_SESSION['payment_error'])): ?>
            <div class="error-message">
                <?php echo $_SESSION['payment_error']; unset($_SESSION['payment_error']); ?>
            </div>
        <?php endif; ?>

        <h3>我的水表记录</h3>
        <p><strong>用水月份：</strong> <?php echo $waterData['record_date']; ?></p>
        <p><strong>上月读数：</strong> <?php echo $waterData['last_month_data']; ?> m³</p>
        <p><strong>本月读数：</strong> <?php echo $waterData['month_data']; ?> m³</p>
        <p><strong>本月用水量：</strong> <?php echo $waterData['water_use']; ?> m³</p>

        <h3>水费计算</h3>
        <p><strong>一阶费用（0-216m³）：</strong> <?php echo $fees['fees_one']; ?> 元/m³</p>
        <p><strong>二阶费用（217-300m³）：</strong> <?php echo $fees['fees_two']; ?> 元/m³</p>
        <p><strong>三阶费用（301m³以上）：</strong> <?php echo $fees['fees_three']; ?> 元/m³</p>
        
        <h3>总水费</h3>
        <p><strong>总水费：</strong> <?php echo number_format($total_fee, 2); ?> 元</p>

        <!-- 支付表单 -->
        <form action="water_bill.php" method="POST">
            <button type="submit" name="pay" class="btn btn-primary">立即支付</button>
        </form>

        <a href="dashboard.php" class="btn btn-info">返回首页</a>
    </div>

    <?php include '../../views/footer.php'; ?>
</body>
</html>
