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

// 获取要编辑的收费标准 ID
if (isset($_GET['fees_id'])) {
    $fees_id = $_GET['fees_id'];

    // 查询收费标准信息
    $sql = "SELECT * FROM fees WHERE fees_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$fees_id]);
    $fees = $stmt->fetch();

    // 如果收费标准不存在，则重定向回管理页面
    if (!$fees) {
        $_SESSION['fees_error'] = '收费标准不存在';
        header('Location: manage_fees.php');
        exit;
    }
} else {
    $_SESSION['fees_error'] = '无效的收费标准ID';
    header('Location: manage_fees.php');
    exit;
}

// 处理更新收费标准
if (isset($_POST['update_fees'])) {
    // 获取表单数据
    $fees_one = trim($_POST['fees_one']);
    $fees_two = trim($_POST['fees_two']);
    $fees_three = trim($_POST['fees_three']);

    // 验证输入
    if (empty($fees_one) || empty($fees_two) || empty($fees_three)) {
        $_SESSION['fees_error'] = '所有字段都必须填写';
        header('Location: edit_fees.php?fees_id=' . $fees_id);
        exit;
    }

    // 确保费用是有效的小数
    if (!is_numeric($fees_one) || !is_numeric($fees_two) || !is_numeric($fees_three)) {
        $_SESSION['fees_error'] = '费用必须为有效的小数';
        header('Location: edit_fees.php?fees_id=' . $fees_id);
        exit;
    }

    // 更新收费标准
    $updateSql = "UPDATE fees SET fees_one = ?, fees_two = ?, fees_three = ? WHERE fees_id = ?";
    $updateStmt = $pdo->prepare($updateSql);

    try {
        $updateStmt->execute([$fees_one, $fees_two, $fees_three, $fees_id]);
        $_SESSION['fees_success'] = '收费标准更新成功';
        header('Location: manage_fees.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['fees_error'] = '更新收费标准失败，请稍后再试';
        header('Location: edit_fees.php?fees_id=' . $fees_id);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>编辑收费标准 - 自来水收费系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css"> <!-- 引入样式文件 -->
</head>
<body>
    <?php include '../../views/header.php'; ?> <!-- 引入公共头部 -->

    <div class="container">
        <h2 class="form-title">编辑收费标准</h2>

        <!-- 显示操作消息 -->
        <?php if (isset($_SESSION['fees_success'])): ?>
            <div class="success-message">
                <?php echo $_SESSION['fees_success']; unset($_SESSION['fees_success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['fees_error'])): ?>
            <div class="error-message">
                <?php echo $_SESSION['fees_error']; unset($_SESSION['fees_error']); ?>
            </div>
        <?php endif; ?>

        <!-- 编辑收费标准表单 -->
        <form action="edit_fees.php?fees_id=<?php echo $fees['fees_id']; ?>" method="POST" class="form-container">
            <h3>收费标准 ID: <?php echo $fees['fees_id']; ?></h3>

            <div class="form-group">
                <label for="fees_one">一阶费用：</label>
                <input type="number" name="fees_one" id="fees_one" step="0.01" value="<?php echo $fees['fees_one']; ?>" required>
            </div>

            <div class="form-group">
                <label for="fees_two">二阶费用：</label>
                <input type="number" name="fees_two" id="fees_two" step="0.01" value="<?php echo $fees['fees_two']; ?>" required>
            </div>

            <div class="form-group">
                <label for="fees_three">三阶费用：</label>
                <input type="number" name="fees_three" id="fees_three" step="0.01" value="<?php echo $fees['fees_three']; ?>" required>
            </div>

            <button type="submit" name="update_fees" class="btn btn-primary">更新收费标准</button>
        </form>

        <a href="manage_fees.php" class="btn btn-info">返回管理收费标准</a>
    </div>

    <?php include '../../views/footer.php'; ?> <!-- 引入公共尾部 -->
</body>
</html>
