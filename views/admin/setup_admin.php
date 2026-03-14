<?php
require_once('../config/db.php'); // 引入数据库连接

// 实例化数据库连接
$database = new Database();
$pdo = $database->getConnection(); // 获取连接对象

// 默认管理员账号信息
$defaultAdminUsername = 'MingAn';
$defaultAdminPassword = '123456'; // 默认密码
$defaultAdminEmail = 'MingAn@root.com';
$defaultAdminPhone = '15608137873';
$defaultAdminState = 1; // 设置管理员为活动状态

// 检查数据库中是否已存在默认管理员账号
$sql = "SELECT * FROM admin WHERE admin_name = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$defaultAdminUsername]);
$admin = $stmt->fetch();

if (!$admin) {
    // 默认管理员账号不存在，插入默认管理员
    // 手动生成 admin_id
    $admin_id = 'A' . substr(time(), -5) . rand(1000, 9999); // 例如使用时间戳和随机数生成一个唯一的用户ID
    $hashedPassword = password_hash($defaultAdminPassword, PASSWORD_DEFAULT); // 加密密码
    $insertSql = "INSERT INTO admin (admin_id, admin_name, admin_password, admin_email, admin_phone, admin_state) VALUES (?, ?, ?, ?, ?, ?)";
    $insertStmt = $pdo->prepare($insertSql);

    try {
        $insertStmt->execute([$admin_id, $defaultAdminUsername, $hashedPassword, $defaultAdminEmail, $defaultAdminPhone, $defaultAdminState]);
        echo "";
    } catch (PDOException $e) {
        echo "创建默认管理员失败：" . $e->getMessage();
    }
} else {
    echo "";
}
?>
