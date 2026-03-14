<?php
session_start();
require_once('../config/db.php');

// 判断用户是否提交了表单
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 获取用户输入的验证码
    $userCaptcha = $_POST['captcha'];

    // 验证输入的验证码是否正确
    if ($userCaptcha !== $_SESSION['captcha']) {
        $_SESSION['login_error'] = '验证码错误！';
        header('Location: ../views/login.php');
        exit;
    }

    // 清除验证码，以防止后续重复使用
    unset($_SESSION['captcha']);

// 获取表单数据
$username = trim($_POST['username']);
$password = $_POST['password'];

// 实例化数据库连接
$database = new Database();
$pdo = $database->getConnection(); // 获取连接对象

// 先检查是否存在该用户（普通用户或管理员）
$sql = "SELECT * FROM users WHERE user_name = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$username]);
$user = $stmt->fetch();

// 如果用户存在，验证密码
if ($user && password_verify($password, $user['user_password'] ?? $user['admin_password'])) {
    $_SESSION['user_id'] = $user['user_id'];  // 普通用户 ID 存入 session
    $_SESSION['user_type'] = 'user';  // 标识身份为用户
    header("Location: ../views/user/dashboard.php"); // 跳转到普通用户首页
    exit;
} else {
    $_SESSION['login_error'] = "用户名或密码错误";
    header("Location: ../views/login.php");
    exit;
}
}
?>
