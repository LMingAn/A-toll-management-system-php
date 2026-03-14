<?php
class Admin {
    private $db;
    private $table = 'admin';

    public function __construct($db) {
        $this->db = $db;
    }

    // 管理员登录
    public function login($admin_name, $admin_password) {
        $query = "SELECT * FROM " . $this->table . " WHERE admin_name = :admin_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':admin_name', $admin_name);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($admin_password, $admin['admin_password'])) {
            return $admin;
        }
        return null;
    }

    // 获取管理员信息
    public function getAdminById($admin_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE admin_id = :admin_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':admin_id', $admin_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 更新管理员信息
    public function updateAdminInfo($admin_id, $admin_name, $admin_email, $admin_phone) {
        $query = "UPDATE " . $this->table . " 
                  SET admin_name = :admin_name, admin_email = :admin_email, admin_phone = :admin_phone 
                  WHERE admin_id = :admin_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':admin_id', $admin_id);
        $stmt->bindParam(':admin_name', $admin_name);
        $stmt->bindParam(':admin_email', $admin_email);
        $stmt->bindParam(':admin_phone', $admin_phone);
        return $stmt->execute();
    }
}
?>
