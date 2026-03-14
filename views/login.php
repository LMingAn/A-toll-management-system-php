<?php
session_start();

// 如果用户已经登录，跳转到用户或管理员首页
if (isset($_SESSION['user_id'])) {
    header('Location: ../views/user/dashboard.php'); // 重定向到用户首页
    exit;
}
else if (isset($_SESSION['admin_id'])) {
    header('Location: ../views/admin/dashboard.php'); // 重定向到管理员首页
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - 自来水收费系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css"> <!-- 引入样式文件 -->
</head>
<body>
    <?php include '../views/header.php'; ?> <!-- 引入公共头部 -->

    <div class="container">
        <h2 class="form-title">用户登录</h2>

        <!-- 显示登录错误信息 -->
        <?php if (isset($_SESSION['login_error'])): ?>
            <div class="error-message">
                <?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?>
            </div>
        <?php endif; ?>

        <!-- 登录表单 -->
        <form action="../public/login_process.php" method="POST" class="form-container">
            <div class="form-group">
                <label for="username">用户名：</label>
                <input type="text" name="username" id="username" required placeholder="请输入用户名">
            </div>

            <div class="form-group">
                <label for="password">密码：</label>
                <input type="password" name="password" id="password" required placeholder="请输入密码">
            </div>

            <div class="form-group">
            <label for="captcha">验证码：</label>
            <input type="text" name="captcha" id="captcha" required>
            <img src="/WBS/views/captcha.php" alt="验证码" onclick="this.src='/WBS/views/captcha.php?' + Math.random();">
        </div>


            <button type="submit" class="btn btn-primary">登录</button>

            <p>还没有账号？<a href="register.php">注册</a></p>
        </form>

        <!-- 添加跳转到管理员登录页面的链接 -->
        <div class="admin-login-link">
            <p>管理员登录？<a href="login_admin.php">点击这里</a></p>
        </div>
    </div>

    <?php include '../views/footer.php'; ?> <!-- 引入公共尾部 -->
</body>
</html>
