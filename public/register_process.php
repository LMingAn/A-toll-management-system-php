<?php
session_start();

// 引入数据库连接类
require_once('../config/db.php');

// 实例化数据库连接
$database = new Database();
$pdo = $database->getConnection(); // 获取连接对象

// 获取表单提交的数据
$username = trim($_POST['username']);
$password = $_POST['password'];
$confirmPassword = $_POST['confirm_password'];
$email = $_POST['email'];
$phone = $_POST['phone'];

// 检查密码和确认密码是否匹配
if ($password !== $confirmPassword) {
    $_SESSION['register_error'] = '密码和确认密码不匹配';
    header('Location: ../views/register.php');
    exit;
}

// 检查用户名是否已存在
$sql = "SELECT * FROM users WHERE user_name = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user) {
    $_SESSION['register_error'] = '用户名已存在';
    header('Location: ../views/register.php');
    exit;
}

// 手动生成 user_id
$user_id = 'U' . substr(time(), -5) . rand(1000, 9999); // 例如使用时间戳和随机数生成一个唯一的用户ID

// 对密码进行加密
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// 插入用户数据到数据库
$sql = "INSERT INTO users (user_id, user_name, user_password, user_email, user_phone) VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);

if ($stmt->execute([$user_id, $username, $hashedPassword, $email, $phone])) {

    // 获取当前月份的第一天
    $record_date = date("Y-m-01");

    // 插入水表数据记录
    // 手动生成 water_id
    $water_id = 'W' . substr(time(), -5) . rand(1000, 9999);
    // 初始化水表数据
    $sqlWaterData = "INSERT INTO water_data (water_id, user_id, record_date, last_month_data, month_data) 
                     VALUES (?, ?, ?, ?, ?)";
    $stmtWaterData = $pdo->prepare($sqlWaterData);

    // 初始化水表数据（上月读数为0，本月读数为0，水费为0）
    $stmtWaterData->execute([$water_id, $user_id, $record_date, 0, 0]);

    // 注册成功，跳转到登录页面
    header('Location: ../views/login.php');
    exit;
} else {
    // 注册失败，设置错误信息并返回注册页面
    $_SESSION['register_error'] = '注册失败，请稍后再试';
    header('Location: ../views/register.php');
    exit;
}
?>
