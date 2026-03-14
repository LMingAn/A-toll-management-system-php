<?php
session_start();
require_once('../../config/db.php');

// 确保管理员已登录
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../views/admin_login.php");
    exit;
}

if (isset($_GET['water_id'])) {
    $water_id = $_GET['water_id'];

    // 实例化数据库连接
    $database = new Database();
    $pdo = $database->getConnection(); // 获取连接对象

    // 删除水表数据
    $deleteSql = "DELETE FROM water_data WHERE water_id = ?";
    $deleteStmt = $pdo->prepare($deleteSql);

    try {
        $deleteStmt->execute([$water_id]);
        $_SESSION['water_data_success'] = '水表数据删除成功';
    } catch (PDOException $e) {
        $_SESSION['water_data_error'] = '删除水表数据失败，请稍后再试';
    }
} else {
    $_SESSION['water_data_error'] = '无效的水表记录ID';
}

header('Location: manage_water_data.php');
exit;
