<?php
class WaterData {
    private $db;
    private $table = 'water_data';

    public function __construct($db) {
        $this->db = $db;
    }

    // 添加水表记录
    public function addWaterRecord($user_id, $last_month_data, $month_data) {
        $query = "INSERT INTO " . $this->table . " (user_id, last_month_data, month_data) 
                  VALUES (:user_id, :last_month_data, :month_data)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':last_month_data', $last_month_data);
        $stmt->bindParam(':month_data', $month_data);
        return $stmt->execute();
    }

    // 获取当前月份的水表数据
    public function getCurrentMonthWaterData($user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :user_id AND MONTH(record_date) = MONTH(CURRENT_DATE()) 
                  ORDER BY record_date DESC LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 获取用户所有水表数据
    public function getWaterDataByUserId($user_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id ORDER BY record_date DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
