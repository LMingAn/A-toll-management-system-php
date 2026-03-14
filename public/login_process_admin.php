<?php
session_start();
require_once('../config/db.php'); // 引入数据库连接

// 获取表单提交的用户名和密码
$username = trim($_POST['username']);
$password = $_POST['password'];

// 实例化数据库连接
$database = new Database();
$pdo = $database->getConnection();

// 查询管理员是否存在
$sql = "SELECT * FROM admin WHERE admin_name = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$username]);
$admin = $stmt->fetch();

// 检查管理员是否存在
if ($admin) {
    // 验证密码是否正确
    if (password_verify($password, $admin['admin_password'])) {
        // 登录成功，将管理员信息存入 session
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['admin_name'];

        // 重定向到管理员首页
        header('Location: ../views/admin/dashboard.php');
        exit;
    } else {
        // 密码错误
        $_SESSION['login_error'] = '用户名或密码错误';
        header('Location: ../views/admin_login.php');
        exit;
    }
} else {
    // 用户名不存在
    $_SESSION['login_error'] = '用户名或密码错误';
    header('Location: ../views/admin_login.php');
    exit;
}
?>
