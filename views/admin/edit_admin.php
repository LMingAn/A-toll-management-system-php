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

// 获取管理员ID
if (!isset($_GET['admin_id'])) {
    header('Location: manage_admins.php'); // 如果没有提供管理员ID，重定向回管理员列表
    exit;
}

$admin_id = $_GET['admin_id'];

// 获取管理员的详细信息
$sql = "SELECT * FROM admin WHERE admin_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$admin_id]);
$admin = $stmt->fetch();

if (!$admin) {
    header('Location: manage_admins.php'); // 如果管理员不存在，重定向回管理员列表
    exit;
}

// 处理表单提交
if (isset($_POST['update_admin'])) {
    // 获取表单数据
    $admin_name = trim($_POST['admin_name']);
    $admin_email = trim($_POST['admin_email']);
    $admin_phone = trim($_POST['admin_phone']);
    $admin_state = $_POST['admin_state'];

    // 验证输入
    if (empty($admin_name) || empty($admin_email) || empty($admin_phone)) {
        $_SESSION['admin_edit_error'] = '所有字段都必须填写';
        header("Location: edit_admin.php?admin_id=$admin_id");
        exit;
    }

    // 更新管理员信息
    $updateSql = "UPDATE admin SET admin_name = ?, admin_email = ?, admin_phone = ?, admin_state = ? WHERE admin_id = ?";
    $updateStmt = $pdo->prepare($updateSql);

    try {
        $updateStmt->execute([$admin_name, $admin_email, $admin_phone, $admin_state, $admin_id]);
        $_SESSION['admin_edit_success'] = '管理员信息更新成功';
        header("Location: manage_admins.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['admin_edit_error'] = '更新管理员信息失败，请稍后再试';
        header("Location: edit_admin.php?admin_id=$admin_id");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>编辑管理员 - 自来水收费系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css"> <!-- 引入样式文件 -->
</head>
<body>
    <?php include '../../views/header.php'; ?> <!-- 引入公共头部 -->

    <div class="container">
        <h2 class="form-title">编辑管理员信息</h2>

        <!-- 显示错误或成功消息 -->
        <?php if (isset($_SESSION['admin_edit_success'])): ?>
            <div class="success-message">
                <?php echo $_SESSION['admin_edit_success']; unset($_SESSION['admin_edit_success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['admin_edit_error'])): ?>
            <div class="error-message">
                <?php echo $_SESSION['admin_edit_error']; unset($_SESSION['admin_edit_error']); ?>
            </div>
        <?php endif; ?>

        <!-- 编辑管理员信息表单 -->
        <form action="edit_admin.php?admin_id=<?php echo $admin['admin_id']; ?>" method="POST" class="form-container">
            <div class="form-group">
                <label for="admin_name">管理员账号：</label>
                <input type="text" name="admin_name" id="admin_name" value="<?php echo htmlspecialchars($admin['admin_name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="admin_email">邮箱：</label>
                <input type="email" name="admin_email" id="admin_email" value="<?php echo htmlspecialchars($admin['admin_email']); ?>" required>
            </div>

            <div class="form-group">
                <label for="admin_phone">电话：</label>
                <input type="text" name="admin_phone" id="admin_phone" value="<?php echo htmlspecialchars($admin['admin_phone']); ?>" required>
            </div>

            <div class="form-group">
                <label for="admin_state">状态：</label>
                <select name="admin_state" id="admin_state" required>
                    <option value="1" <?php echo $admin['admin_state'] == 1 ? 'selected' : ''; ?>>活动</option>
                    <option value="0" <?php echo $admin['admin_state'] == 0 ? 'selected' : ''; ?>>禁用</option>
                </select>
            </div>

            <button type="submit" name="update_admin" class="btn btn-primary">更新管理员</button>
        </form>

        <a href="manage_admins.php" class="btn btn-info">返回管理员列表</a>
    </div>

    <?php include '../../views/footer.php'; ?> <!-- 引入公共尾部 -->
</body>
</html>
