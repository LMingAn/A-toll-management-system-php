<!-- register.php -->
<?php session_start(); ?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>注册 - 自来水收费管理系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css">
</head>
<body>
<?php include '../views/header.php'; ?> <!-- 引入公共头部 -->

<?php
if (isset($_SESSION['register_error'])) {
    echo '<p style="color:red;">' . $_SESSION['register_error'] . '</p>';
    unset($_SESSION['register_error']);
}
?>

<form action="/WBS/public/register_process.php" method="POST">
    <label for="username">用户名:</label>
    <input type="text" name="username" required><br>

    <label for="password">密码:</label>
    <input type="password" name="password" required><br>

    <label for="confirm_password">确认密码:</label>
    <input type="password" name="confirm_password" required><br>

    <label for="email">邮箱:</label>
    <input type="email" name="email" required><br>

    <label for="phone">联系电话:</label>
    <input type="text" name="phone" required><br>

    <button type="submit">注册</button>
</form>

<?php include '../views/footer.php'; ?> <!-- 引入公共尾部 -->
</body>
</html>
