<?php
session_start();
require_once('../config/db.php');

// 确保用户已登录
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php"); // 未登录重定向到登录页面
    exit;
}

// 实例化数据库连接
$database = new Database();
$pdo = $database->getConnection(); // 获取连接对象

// 获取当前用户的 ID
$user_id = $_SESSION['user_id'];

// 获取表单提交的数据
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$birthdate = trim($_POST['birthdate']);

// 验证输入
if (empty($email) || empty($phone) || empty($birthdate)) {
    $_SESSION['profile_error'] = '所有字段都必须填写';
    header('Location: ../views/user/profile.php');
    exit;
}

// 更新数据库中的用户信息
$sql = "UPDATE users SET user_email = ?, user_phone = ?, user_birth = ? WHERE user_id = ?";
$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([$email, $phone, $birthdate, $user_id]);
    $_SESSION['profile_success'] = '个人信息更新成功';
    header('Location: ../views/user/dashboard.php');
} catch (PDOException $e) {
    $_SESSION['profile_error'] = '更新失败，请稍后再试';
    header('Location: ../views/user/profile.php');
    exit;
}
?>
