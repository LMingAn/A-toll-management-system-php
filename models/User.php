<?php
class User {
    private $db;
    private $table = 'users';

    public function __construct($db) {
        $this->db = $db;
    }

    // 用户登录
    public function login($user_name, $user_password) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_name = :user_name";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_name', $user_name);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($user_password, $user['user_password'])) {
            return $user;
        }
        return null;
    }

    // 用户注册
    public function register($user_name, $user_password, $user_email, $user_phone) {
        $hashed_password = password_hash($user_password, PASSWORD_BCRYPT);
        $query = "INSERT INTO " . $this->table . " (user_name, user_password, user_email, user_phone) 
                  VALUES (:user_name, :user_password, :user_email, :user_phone)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_name', $user_name);
        $stmt->bindParam(':user_password', $hashed_password);
        $stmt->bindParam(':user_email', $user_email);
        $stmt->bindParam(':user_phone', $user_phone);
        return $stmt->execute();
    }

    // 更新用户信息
    public function updateUserInfo($user_id, $user_name, $user_email, $user_phone) {
        $query = "UPDATE " . $this->table . " 
                  SET user_name = :user_name, user_email = :user_email, user_phone = :user_phone 
                  WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':user_name', $user_name);
        $stmt->bindParam(':user_email', $user_email);
        $stmt->bindParam(':user_phone', $user_phone);
        return $stmt->execute();
    }

    // 修改密码
    public function updatePassword($user_id, $new_password) {
        $query = "UPDATE " . $this->table . " SET user_password = :user_password WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_password', $new_password);
        $stmt->bindParam(':user_id', $user_id);
        return $stmt->execute();
    }

    // 根据用户ID获取用户信息
    public function getUserById($user_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 获取所有用户
    public function getAllUsers() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 禁用用户
    public function disableUser($user_id) {
        $query = "UPDATE " . $this->table . " SET user_status = 0 WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        return $stmt->execute();
    }
}
?>
