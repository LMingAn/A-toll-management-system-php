<?php
// 引入数据库连接配置文件
require_once('../../config/db.php');

// 引入头部
include('../header.php');

// 确保用户已登录
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php"); // 未登录重定向到登录页面
    exit;
}

// 实例化数据库连接
$database = new Database();
$pdo = $database->getConnection(); // 获取连接对象

// 获取当前用户的 ID
$user_id = $_SESSION['user_id'];

// 从数据库中获取当前用户的信息
$sql = "SELECT user_name, user_email, user_phone, user_birth FROM users WHERE user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 如果没有找到用户信息
if (!$user) {
    echo "<p>无法找到该用户的信息。</p>";
    exit;
}
?>

<div class="container">
    <h2>修改个人信息</h2>
    <?php if (isset($_SESSION['profile_error'])): ?>
        <div class="alert alert-danger">
            <?php
                echo $_SESSION['profile_error'];
                unset($_SESSION['profile_error']);
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['profile_success'])): ?>
        <div class="alert alert-success">
            <?php
                echo $_SESSION['profile_success'];
                unset($_SESSION['profile_success']);
            ?>
        </div>
    <?php endif; ?>

    <form action="/WBS/public/profile_process.php" method="POST">
        <div class="form-group">
            <label for="username">用户名</label>
            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['user_name']); ?>" disabled>
        </div>
        <div class="form-group">
            <label for="email">邮箱</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['user_email']); ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">电话</label>
            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['user_phone']); ?>" required>
        </div>
        <div class="form-group">
            <label for="birthdate">出生日期</label>
            <input type="date" class="form-control" id="birthdate" name="birthdate" value="<?php echo htmlspecialchars($user['user_birth']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">更新信息</button>
    </form>
</div>

<?php
// 引入尾部
include('../footer.php');
?>
