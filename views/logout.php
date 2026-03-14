<?php
session_start(); // 开启会话

// 注销用户，销毁所有会话数据
session_unset(); // 移除所有会话变量
session_destroy(); // 销毁会话

// 重定向到登录页面
header('Location: login.php');
exit;
?>
