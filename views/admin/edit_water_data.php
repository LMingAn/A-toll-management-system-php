<?php
session_start();
require_once('../../config/db.php');

// 确保管理员已登录
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../views/admin_login.php");
    exit;
}

// 实例化数据库连接
$database = new Database();
$pdo = $database->getConnection(); // 获取连接对象

// 获取要编辑的水表记录ID
if (isset($_GET['water_id'])) {
    $water_id = $_GET['water_id'];

    // 查询水表记录信息
    $sql = "SELECT * FROM water_data WHERE water_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$water_id]);
    $waterData = $stmt->fetch();

    if (!$waterData) {
        $_SESSION['water_data_error'] = '水表记录不存在';
        header('Location: manage_water_data.php');
        exit;
    }
} else {
    $_SESSION['water_data_error'] = '无效的水表记录ID';
    header('Location: manage_water_data.php');
    exit;
}

// 处理更新水表数据
if (isset($_POST['update_water_data'])) {
    // 获取表单数据
    $last_month_data = trim($_POST['last_month_data']);
    $month_data = trim($_POST['month_data']);

    // 验证输入
    if (empty($last_month_data) || empty($month_data)) {
        $_SESSION['water_data_error'] = '上月读数和本月读数不能为空';
        header('Location: edit_water_data.php?water_id=' . $water_id);
        exit;
    }

    // 更新水表数据
    $updateSql = "UPDATE water_data SET last_month_data = ?, month_data = ? WHERE water_id = ?";
    $updateStmt = $pdo->prepare($updateSql);

    try {
        $updateStmt->execute([$last_month_data, $month_data, $water_id]);
        $_SESSION['water_data_success'] = '水表数据更新成功';
        header('Location: manage_water_data.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['water_data_error'] = '更新水表数据失败，请稍后再试';
        header('Location: edit_water_data.php?water_id=' . $water_id);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>编辑水表数据 - 自来水收费系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css">
</head>
<body>
    <?php include '../../views/header.php'; ?>

    <div class="container">
        <h2 class="form-title">编辑水表数据</h2>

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

        <!-- 编辑水表数据表单 -->
        <form action="edit_water_data.php?water_id=<?php echo $waterData['water_id']; ?>" method="POST" class="form-container">
            <div class="form-group">
                <label for="last_month_data">上月读数：</label>
                <input type="number" name="last_month_data" id="last_month_data" value="<?php echo $waterData['last_month_data']; ?>" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="month_data">本月读数：</label>
                <input type="number" name="month_data" id="month_data" value="<?php echo $waterData['month_data']; ?>" step="0.01" required>
            </div>

            <!-- 不再显示 water_use 字段，因为它是通过计算得出 -->
            <div class="form-group">
                <label for="water_use">本月用水量：</label>
                <input type="number" name="water_use" id="water_use" value="<?php echo $waterData['water_use']; ?>" readonly>
                <!-- 水表用水量是通过计算得出，不需要用户修改 -->
            </div>

            <button type="submit" name="update_water_data" class="btn btn-primary">更新水表数据</button>
        </form>

        <a href="manage_water_data.php" class="btn btn-info">返回管理水表数据</a>
    </div>

    <?php include '../../views/footer.php'; ?>
</body>
</html>
