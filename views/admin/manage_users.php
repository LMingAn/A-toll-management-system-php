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

// 获取所有用户的列表
try {
    $sql = "SELECT * FROM users ORDER BY user_id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "查询失败：" . $e->getMessage();
}

// 删除用户
if (isset($_GET['delete_id'])) {
    $user_id = $_GET['delete_id'];

    try {
        // 删除用户
        $deleteSql = "DELETE FROM users WHERE user_id = ?";
        $deleteStmt = $pdo->prepare($deleteSql);
        $deleteStmt->execute([$user_id]);

        $_SESSION['user_delete_success'] = '用户删除成功';
        header('Location: manage_users.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['user_delete_error'] = '删除用户失败，请稍后再试';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理用户 - 自来水收费系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css"> <!-- 引入样式文件 -->
</head>
<body>
    <?php include '../../views/header.php'; ?> <!-- 引入公共头部 -->

    <div class="container">
        <h2 class="form-title">管理用户</h2>

        <!-- 显示删除用户的提示信息 -->
        <?php if (isset($_SESSION['user_delete_success'])): ?>
            <div class="success-message">
                <?php echo $_SESSION['user_delete_success']; unset($_SESSION['user_delete_success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['user_delete_error'])): ?>
            <div class="error-message">
                <?php echo $_SESSION['user_delete_error']; unset($_SESSION['user_delete_error']); ?>
            </div>
        <?php endif; ?>

        <table class="user-table">
            <thead>
                <tr>
                    <th>用户名</th>
                    <th>邮箱</th>
                    <th>电话</th>
                    <th>出生日期</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['user_email']); ?></td>
                        <td><?php echo htmlspecialchars($user['user_phone']); ?></td>
                        <td><?php echo htmlspecialchars($user['user_birth']); ?></td>
                        <td>
                            <a href="view_user.php?user_id=<?php echo $user['user_id']; ?>" class="btn btn-primary">查看</a>
                            <a href="?delete_id=<?php echo $user['user_id']; ?>" class="btn btn-danger" onclick="return confirm('确定要删除这个用户吗？')">删除</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php include '../../views/footer.php'; ?> <!-- 引入公共尾部 -->
</body>
</html>
