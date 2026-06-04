<?php
require_once dirname(__DIR__) . '/config/database.php';

class Customer {
    private $conn;
    private $table_name = "users";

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
        $query = "SELECT * FROM " . $this->table_name . " WHERE role = 'client' ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id AND role = 'client'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE role = 'client' AND (fullname LIKE :keyword OR phone LIKE :keyword OR email LIKE :keyword)";
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET username=:username, password=:password, fullname=:fullname, phone=:phone, email=:email, address=:address, role='client'";
        $stmt = $this->conn->prepare($query);
        
        // Use phone or email as username, and default password as md5 of phone
        $username = !empty($this->email) ? $this->email : $this->phone;
        $password = md5($this->phone);
        
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':fullname', $this->fullname);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':address', $this->address);
        
        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET fullname=:fullname, phone=:phone, email=:email, address=:address WHERE id=:id AND role='client'";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':fullname', $this->fullname);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id AND role='client'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    public function getOrCreate($fullname, $phone, $email, $address) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE phone = :phone AND role = 'client'";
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