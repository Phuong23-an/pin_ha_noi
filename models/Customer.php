<?php
require_once dirname(__DIR__) . '/config/database.php';

class Customer {
    private $conn;
    private $table_name = "customers";

    public $id;
    public $fullname;
    public $phone;
    public $email;
    public $address;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // HÀM TÌM KIẾM KHÁCH HÀNG - THÊM VÀO
    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE fullname LIKE :keyword OR phone LIKE :keyword OR email LIKE :keyword";
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET fullname=:fullname, phone=:phone, email=:email, address=:address";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':fullname', $this->fullname);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':address', $this->address);
        
        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET fullname=:fullname, phone=:phone, email=:email, address=:address WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':fullname', $this->fullname);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    public function getOrCreate($fullname, $phone, $email, $address) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE phone = :phone";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);
        if($customer) {
            return $customer['id'];
        } else {
            $this->fullname = $fullname;
            $this->phone = $phone;
            $this->email = $email;
            $this->address = $address;
            if($this->create()) {
                return $this->conn->lastInsertId();
            }
        }
        return false;
    }
}
?>