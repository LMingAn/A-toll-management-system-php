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

// 获取所有管理员的列表
try {
    $sql = "SELECT * FROM admin ORDER BY admin_id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $admins = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "查询失败：" . $e->getMessage();
}

// 删除管理员
if (isset($_GET['delete_id'])) {
    $admin_id = $_GET['delete_id'];

    // 防止删除自己
    if ($admin_id == $_SESSION['admin_id']) {
        $_SESSION['admin_delete_error'] = '不能删除当前管理员账号';
        header('Location: manage_admins.php');
        exit;
    }

    try {
        // 删除管理员
        $deleteSql = "DELETE FROM admin WHERE admin_id = ?";
        $deleteStmt = $pdo->prepare($deleteSql);
        $deleteStmt->execute([$admin_id]);

        $_SESSION['admin_delete_success'] = '管理员删除成功';
        header('Location: manage_admins.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['admin_delete_error'] = '删除管理员失败，请稍后再试';
    }
}

// 新增管理员
if (isset($_POST['add_admin'])) {
    $admin_name = trim($_POST['admin_name']);
    $admin_password = trim($_POST['admin_password']);
    $admin_email = trim($_POST['admin_email']);
    $admin_phone = trim($_POST['admin_phone']);

    // 验证输入
    if (empty($admin_name) || empty($admin_password) || empty($admin_email) || empty($admin_phone)) {
        $_SESSION['admin_add_error'] = '所有字段都必须填写';
        header('Location: manage_admins.php');
        exit;
    }

    // 检查管理员账号是否已存在
    $checkAdminSql = "SELECT * FROM admin WHERE admin_name = ?";
    $stmt = $pdo->prepare($checkAdminSql);
    $stmt->execute([$admin_name]);
    $existingAdmin = $stmt->fetch();

    if ($existingAdmin) {
        $_SESSION['admin_add_error'] = '管理员账号已存在';
        header('Location: manage_admins.php');
        exit;
    }

    // 创建管理员ID
    $admin_id = 'A' . substr(time(), -5) . rand(1000, 9999); // 生成唯一的管理员ID
    $hashedPassword = password_hash($admin_password, PASSWORD_DEFAULT); // 密码加密

    try {
        $insertSql = "INSERT INTO admin (admin_id, admin_name, admin_password, admin_email, admin_phone, admin_state) VALUES (?, ?, ?, ?, ?, ?)";
        $insertStmt = $pdo->prepare($insertSql);
        $insertStmt->execute([$admin_id, $admin_name, $hashedPassword, $admin_email, $admin_phone, 1]);

        $_SESSION['admin_add_success'] = '管理员添加成功';
        header('Location: manage_admins.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['admin_add_error'] = '添加管理员失败，请稍后再试';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理管理员 - 自来水收费系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css"> <!-- 引入样式文件 -->
</head>
<body>
    <?php include '../../views/header.php'; ?> <!-- 引入公共头部 -->

    <div class="container">
        <h2 class="form-title">管理管理员</h2>

        <!-- 显示添加管理员和删除管理员的提示信息 -->
        <?php if (isset($_SESSION['admin_add_success'])): ?>
            <div class="success-message">
                <?php echo $_SESSION['admin_add_success']; unset($_SESSION['admin_add_success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['admin_add_error'])): ?>
            <div class="error-message">
                <?php echo $_SESSION['admin_add_error']; unset($_SESSION['admin_add_error']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['admin_delete_success'])): ?>
            <div class="success-message">
                <?php echo $_SESSION['admin_delete_success']; unset($_SESSION['admin_delete_success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['admin_delete_error'])): ?>
            <div class="error-message">
                <?php echo $_SESSION['admin_delete_error']; unset($_SESSION['admin_delete_error']); ?>
            </div>
        <?php endif; ?>

        <!-- 新增管理员表单 -->
        <h3>添加管理员</h3>
        <form action="manage_admins.php" method="POST" class="form-container">
            <div class="form-group">
                <label for="admin_name">管理员账号：</label>
                <input type="text" name="admin_name" id="admin_name" required placeholder="请输入管理员账号">
            </div>

            <div class="form-group">
                <label for="admin_password">密码：</label>
                <input type="password" name="admin_password" id="admin_password" required placeholder="请输入密码">
            </div>

            <div class="form-group">
                <label for="admin_email">邮箱：</label>
                <input type="email" name="admin_email" id="admin_email" required placeholder="请输入邮箱">
            </div>

            <div class="form-group">
                <label for="admin_phone">电话：</label>
                <input type="text" name="admin_phone" id="admin_phone" required placeholder="请输入电话">
            </div>

            <button type="submit" name="add_admin" class="btn btn-primary">添加管理员</button>
        </form>

        <!-- 管理员列表 -->
        <h3>管理员列表</h3>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>管理员账号</th>
                    <th>邮箱</th>
                    <th>电话</th>
                    <th>状态</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($admins as $admin): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($admin['admin_name']); ?></td>
                        <td><?php echo htmlspecialchars($admin['admin_email']); ?></td>
                        <td><?php echo htmlspecialchars($admin['admin_phone']); ?></td>
                        <td><?php echo $admin['admin_state'] == 1 ? '活动' : '禁用'; ?></td>
                        <td>
                            <a href="edit_admin.php?admin_id=<?php echo $admin['admin_id']; ?>" class="btn btn-primary">编辑</a>
                            <a href="?delete_id=<?php echo $admin['admin_id']; ?>" class="btn btn-danger" onclick="return confirm('确定要删除这个管理员吗？')">删除</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php include '../../views/footer.php'; ?> <!-- 引入公共尾部 -->
</body>
</html>
