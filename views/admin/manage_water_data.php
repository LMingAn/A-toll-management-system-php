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

// 获取所有用户的水表数据
$sql = "SELECT wd.water_id, u.user_name, wd.record_date, wd.last_month_data, wd.month_data, wd.water_use 
        FROM water_data wd 
        JOIN users u ON wd.user_id = u.user_id 
        ORDER BY wd.record_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$waterData = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理水表数据 - 自来水收费系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css"> <!-- 引入样式文件 -->
</head>
<body>
    <?php include '../../views/header.php'; ?> <!-- 引入公共头部 -->

    <div class="container">
        <h2 class="form-title">管理水表数据</h2>

        <!-- 显示操作消息 -->
        <?php if (isset($_SESSION['water_data_success'])): ?>
            <div class="success-message">
                <?php echo $_SESSION['water_data_success']; unset($_SESSION['water_data_success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['water_data_error'])): ?>
            <div class="error-message">
                <?php echo $_SESSION['water_data_error']; unset($_SESSION['water_data_error']); ?>
            </div>
        <?php endif; ?>

        <table class="data-table">
            <thead>
                <tr>
                    <th>用户名</th>
                    <th>记录日期</th>
                    <th>上月读数</th>
                    <th>本月读数</th>
                    <th>本月用水量</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($waterData as $data): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($data['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($data['record_date']); ?></td>
                        <td><?php echo htmlspecialchars($data['last_month_data']); ?></td>
                        <td><?php echo htmlspecialchars($data['month_data']); ?></td>
                        <td><?php echo htmlspecialchars($data['water_use']); ?></td>
                        <td>
                            <a href="edit_water_data.php?water_id=<?php echo $data['water_id']; ?>">编辑</a> | 
                            <a href="delete_water_data.php?water_id=<?php echo $data['water_id']; ?>" onclick="return confirm('确定删除该记录吗？');">删除</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>

    <?php include '../../views/footer.php'; ?> <!-- 引入公共尾部 -->
</body>
</html>
