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

// 处理删除收费标准
if (isset($_GET['delete_fees_id'])) {
    $fees_id = $_GET['delete_fees_id'];

    // 删除收费标准
    $deleteSql = "DELETE FROM fees WHERE fees_id = ?";
    $deleteStmt = $pdo->prepare($deleteSql);
    
    try {
        $deleteStmt->execute([$fees_id]);
        $_SESSION['fees_success'] = '收费标准删除成功';
    } catch (PDOException $e) {
        $_SESSION['fees_error'] = '删除收费标准失败，请稍后再试';
    }
    header('Location: manage_fees.php');
    exit;
}

// 获取所有收费标准
$sql = "SELECT * FROM fees";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$feesList = $stmt->fetchAll();

// 处理添加收费标准
if (isset($_POST['add_fees'])) {
    // 获取表单数据
    $fees_one = trim($_POST['fees_one']);
    $fees_two = trim($_POST['fees_two']);
    $fees_three = trim($_POST['fees_three']);

    // 验证输入
    if (empty($fees_one) || empty($fees_two) || empty($fees_three)) {
        $_SESSION['fees_error'] = '所有字段都必须填写';
        header('Location: manage_fees.php');
        exit;
    }

    // 确保费用是有效的小数
    if (!is_numeric($fees_one) || !is_numeric($fees_two) || !is_numeric($fees_three)) {
        $_SESSION['fees_error'] = '费用必须为有效的小数';
        header('Location: manage_fees.php');
        exit;
    }

    // 手动生成 fees_id
    $fees_id = 'F' . substr(time(), -5) . rand(1000, 9999); // 例如使用时间戳和随机数生成一个唯一的用户ID

    // 插入新的收费标准
    $insertSql = "INSERT INTO fees (fees_id, fees_one, fees_two, fees_three) VALUES (?, ?, ?, ?)";
    $insertStmt = $pdo->prepare($insertSql);

    try {
        $insertStmt->execute([$fees_id, $fees_one, $fees_two, $fees_three]);
        $_SESSION['fees_success'] = '收费标准添加成功';
        header('Location: manage_fees.php');
        exit;
    } catch (PDOException $e) {
        $_SESSION['fees_error'] = '添加收费标准失败，请稍后再试';
        header('Location: manage_fees.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理收费标准 - 自来水收费系统</title>
    <link rel="stylesheet" href="/WBS/public/assets/css/style.css"> <!-- 引入样式文件 -->
</head>
<body>
    <?php include '../../views/header.php'; ?> <!-- 引入公共头部 -->

    <div class="container">
        <h2 class="form-title">管理收费标准</h2>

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

        <!-- 添加收费标准表单 -->
        <form action="manage_fees.php" method="POST" class="form-container">
            <h3>添加新的收费标准</h3>
            <div class="form-group">
                <label for="fees_one">一阶费用：</label>
                <input type="number" name="fees_one" id="fees_one" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="fees_two">二阶费用：</label>
                <input type="number" name="fees_two" id="fees_two" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="fees_three">三阶费用：</label>
                <input type="number" name="fees_three" id="fees_three" step="0.01" required>
            </div>

            <button type="submit" name="add_fees" class="btn btn-primary">添加收费标准</button>
        </form>

        <h3>现有收费标准</h3>
        <table>
            <thead>
                <tr>
                    <th>一阶费用</th>
                    <th>二阶费用</th>
                    <th>三阶费用</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($feesList as $fees): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fees['fees_one']); ?></td>
                        <td><?php echo htmlspecialchars($fees['fees_two']); ?></td>
                        <td><?php echo htmlspecialchars($fees['fees_three']); ?></td>
                        <td>
                            <a href="edit_fees.php?fees_id=<?php echo $fees['fees_id']; ?>" class="btn btn-primary">编辑</a>
                            <a href="manage_fees.php?delete_fees_id=<?php echo $fees['fees_id']; ?>" class="btn btn-danger" onclick="return confirm('确定要删除该收费标准吗？')">删除</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <a href="dashboard.php" class="btn btn-info">返回首页</a>
    </div>

    <?php include '../../views/footer.php'; ?> <!-- 引入公共尾部 -->
</body>
</html>
