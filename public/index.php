<?php
// 启动会话，确保能够检测登录状态
session_start();
require_once('../views/admin/setup_admin.php'); // 创建初始默认管理员账户

// 判断用户是否已登录
$userLoggedIn = isset($_SESSION['user_id']);
$adminLoggedIn = isset($_SESSION['admin_id']);
?>

<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>自来水收费管理系统</title>
    <link rel="stylesheet" href="assets/css/style.css"> <!-- 引入样式文件 -->
</head>
<body>

<header>
    <nav>
        <ul>
            <!-- 导航栏 -->
            <?php if ($userLoggedIn): ?>
                <li><a href="/WBS/views/user/dashboard.php">用户首页</a></li>
                <li><a href="/WBS/views/user/water_bill.php">查看水费</a></li>
                <li><a href="/WBS/views/logout.php">退出登录</a></li>
            <?php elseif ($adminLoggedIn): ?>
                <li><a href="/WBS/views/admin/dashboard.php">管理员首页</a></li>
                <li><a href="/WBS/views/admin/manage_fees.php">管理收费标准</a></li>
                <li><a href="/WBS/views/logout.php">退出登录</a></li>
            <?php else: ?>
                <li><a href="/WBS/views/login.php">登录</a></li>
                <li><a href="/WBS/views/register.php">注册</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
    <section class="intro">
        <h1>欢迎来到自来水收费管理系统</h1>
        <p>本系统旨在为用户提供便捷的自来水收费查询服务，并为管理员提供高效的管理界面。</p>

        <?php if (!$userLoggedIn && !$adminLoggedIn): ?>
            <p>请登录或注册以访问系统功能。</p>
        <?php endif; ?>

        <?php if ($userLoggedIn): ?>
            <h2>欢迎，<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : '用户'; ?></h2>
            <p>您可以在这里查看您的水费记录和用水详情。</p>
        <?php elseif ($adminLoggedIn): ?>
            <h2>欢迎，管理员</h2>
            <p>您可以在这里管理用户账户、收费标准等系统设置。</p>
        <?php endif; ?>
    </section>
</main>

<footer>
    <p>&copy; 2024 自来水收费管理系统. 版权所有.</p>
</footer>

</body>
</html>
