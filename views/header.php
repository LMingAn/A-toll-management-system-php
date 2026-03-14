<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();  // 只有在没有会话时才启动
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>自来水收费管理系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
</head>
<body>
    <!-- 导航条 -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="/WBS/public/index.php">自来水收费管理系统</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- 如果用户已登录 -->
                        <li class="nav-item">
                            <a class="nav-link" href="/WBS/views/user/dashboard.php">用户首页</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/WBS/views/user/water_bill.php">查看水费</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/WBS/views/logout.php">注销</a>
                        </li>
                    <?php elseif (isset($_SESSION['admin_id'])): ?>
                        <!-- 如果管理员已登录 -->
                        <li class="nav-item">
                            <a class="nav-link" href="/WBS/views/admin/dashboard.php">管理员首页</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/WBS/views/admin/manage_fees.php">管理收费标准</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/WBS/views/logout.php">注销</a>
                        </li>
                    <?php else: ?>
                        <!-- 如果未登录 -->
                        <li class="nav-item">
                            <a class="nav-link" href="/WBS/views/login.php">登录</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/WBS/views/register.php">注册</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
