<?php
session_start();
require_once('../../config/db.php');

// 确保管理员已登录
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../views/admin_login.php");
    exit;
}

// 获取用户ID
if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    // 实例化数据库连接
    $database = new Database();
    $pdo = $database->getConnection(); // 获取连接对象

    try {
        // 获取用户详细信息
        $sql = "SELECT * FROM users WHERE user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if (!$user) {
            $_SESSION['user_not_found'] = '未找到该用户';
            header('Location: manage_users.php');
            exit;
        }
    } catch (PDOException $e) {
        echo "查询失败：" . $e->getMessage();
    }
} else {
    header('Location: manage_users.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户详细信息 - 自来水收费系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css">
</head>
<body>
    <?php include '../../views/header.php'; ?> <!-- 引入公共头部 -->

    <div class="container">
        <h2 class="form-title">用户详细信息</h2>

        <table class="user-detail-table">
            <tr>
                <th>用户名</th>
                <td><?php echo htmlspecialchars($user['user_name']); ?></td>
            </tr>
            <tr>
                <th>邮箱</th>
                <td><?php echo htmlspecialchars($user['user_email']); ?></td>
            </tr>
            <tr>
                <th>电话</th>
                <td><?php echo htmlspecialchars($user['user_phone']); ?></td>
            </tr>
            <tr>
                <th>出生日期</th>
                <td><?php echo htmlspecialchars($user['user_birth']); ?></td>
            </tr>
        </table>

        <a href="manage_users.php" class="btn btn-primary">返回用户管理</a>
    </div>

    <?php include '../../views/footer.php'; ?> <!-- 引入公共尾部 -->
</body>
</html>
