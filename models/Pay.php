<?php
class Pay {
    private $db;
    private $table = 'pay';

    public function __construct($db) {
        $this->db = $db;
    }

    // 添加支付记录
    public function addPayRecord($water_id, $fees_id, $pay_num) {
        $query = "INSERT INTO " . $this->table . " (water_id, fees_id, pay_num) 
                  VALUES (:water_id, :fees_id, :pay_num)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':water_id', $water_id);
        $stmt->bindParam(':fees_id', $fees_id);
        $stmt->bindParam(':pay_num', $pay_num);
        return $stmt->execute();
    }

    // 获取支付记录
    public function getPayRecordsByWaterId($water_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE water_id = :water_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':water_id', $water_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
