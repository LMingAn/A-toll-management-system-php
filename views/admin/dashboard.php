<?php
session_start();
require_once('../../config/db.php');

// 确保管理员已登录
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../views/admin_login.php"); // 未登录跳转到管理员登录页面
    exit;
}

// 实例化数据库连接
$database = new Database();
$pdo = $database->getConnection(); // 获取连接对象

// 获取一些基础统计信息
try {
    // 获取总用户数
    $sqlUsers = "SELECT COUNT(*) FROM users";
    $stmtUsers = $pdo->prepare($sqlUsers);
    $stmtUsers->execute();
    $totalUsers = $stmtUsers->fetchColumn();

    // 获取总管理员数
    $sqlAdmins = "SELECT COUNT(*) FROM admin";
    $stmtAdmins = $pdo->prepare($sqlAdmins);
    $stmtAdmins->execute();
    $totalAdmins = $stmtAdmins->fetchColumn();

    // 获取最近的5条用户注册记录
    $sqlRecentUsers = "SELECT user_name, user_email, user_phone, user_birth FROM users ORDER BY user_id DESC LIMIT 5";
    $stmtRecentUsers = $pdo->prepare($sqlRecentUsers);
    $stmtRecentUsers->execute();
    $recentUsers = $stmtRecentUsers->fetchAll();
} catch (PDOException $e) {
    echo "查询失败：" . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理员首页 - 自来水收费系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css"> <!-- 引入样式文件 -->
</head>
<body>
    <?php include '../header.php'; ?> <!-- 引入公共头部 -->

    <div class="container">
        <h2 class="form-title">管理员首页</h2>

        <div class="stats-container">
            <div class="stats-box">
                <h3>总用户数</h3>
                <p><?php echo $totalUsers; ?></p>
            </div>

            <div class="stats-box">
                <h3>总管理员数</h3>
                <p><?php echo $totalAdmins; ?></p>
            </div>
        </div>

        <div class="admin-actions">
            <h3>管理操作</h3>
            <ul>
                <li><a href="manage_users.php">管理用户</a></li>
                <li><a href="manage_admins.php">管理管理员</a></li>
                <li><a href="manage_fees.php">管理收费标准</a></li>
                <li><a href="manage_water_data.php">管理水表数据</a></li>
            </ul>
        </div>
    </div>

    <?php include '../footer.php'; ?> <!-- 引入公共尾部 -->
</body>
</html>
