<?php
class Fees {
    private $db;
    private $table = 'fees';

    public function __construct($db) {
        $this->db = $db;
    }

    // 获取所有收费标准
    public function getAllFees() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 根据ID获取收费标准
    public function getFeesById($fees_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE fees_id = :fees_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':fees_id', $fees_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 更新收费标准
    public function updateFees($fees_id, $fees_one, $fees_two, $fees_three) {
        $query = "UPDATE " . $this->table . " 
                  SET fees_one = :fees_one, fees_two = :fees_two, fees_three = :fees_three 
                  WHERE fees_id = :fees_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':fees_id', $fees_id);
        $stmt->bindParam(':fees_one', $fees_one);
        $stmt->bindParam(':fees_two', $fees_two);
        $stmt->bindParam(':fees_three', $fees_three);
        return $stmt->execute();
    }
}
?>
