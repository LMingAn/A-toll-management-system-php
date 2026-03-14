<?php
class Database {
    private $host = 'localhost';    // 数据库主机
    private $dbname = 'water';      // 数据库名称
    private $username = 'root';     // 数据库用户名
    private $password = '123lan??'; // 数据库密码
    public $conn;

    // 获取数据库连接
    public function getConnection() {
        $this->conn = null;
        try {
            // 创建 PDO 实例并设置错误模式为异常
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->dbname};charset=utf8", 
                                  $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // 连接成功
            echo "";
        } catch (PDOException $exception) {
            // 连接失败，输出错误信息
            echo "数据库连接失败: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

// 测试数据库连接
$database = new Database();
$database->getConnection();
?>
