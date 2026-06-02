<?php
require_once dirname(__DIR__) . '/config/database.php';

class Cart {
    private $conn;
    private $table_name = "carts";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Lấy giỏ hàng của khách hàng
    public function getCart($customer_id) {
        $query = "SELECT c.*, p.name, p.type, p.price, p.quantity as stock 
                  FROM " . $this->table_name . " c
                  JOIN products p ON c.product_id = p.id
                  WHERE c.customer_id = :customer_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Thêm sản phẩm vào giỏ
    public function addToCart($customer_id, $product_id, $quantity) {
        $check = "SELECT * FROM " . $this->table_name . " 
                  WHERE customer_id = :customer_id AND product_id = :product_id";
        $stmt = $this->conn->prepare($check);
        $stmt->bindParam(':customer_id', $customer_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $item = $stmt->fetch(PDO::FETCH_ASSOC);
            $new_quantity = $item['quantity'] + $quantity;
            $query = "UPDATE " . $this->table_name . " 
                      SET quantity = :quantity 
                      WHERE customer_id = :customer_id AND product_id = :product_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':quantity', $new_quantity);
        } else {
            $query = "INSERT INTO " . $this->table_name . " (customer_id, product_id, quantity) 
                      VALUES (:customer_id, :product_id, :quantity)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':quantity', $quantity);
        }
        
        $stmt->bindParam(':customer_id', $customer_id);
        $stmt->bindParam(':product_id', $product_id);
        
        return $stmt->execute();
    }

    // Cập nhật số lượng
    public function updateQuantity($customer_id, $product_id, $quantity) {
        $query = "UPDATE " . $this->table_name . " 
                  SET quantity = :quantity 
                  WHERE customer_id = :customer_id AND product_id = :product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':customer_id', $customer_id);
        $stmt->bindParam(':product_id', $product_id);
        return $stmt->execute();
    }

    // Xóa sản phẩm khỏi giỏ
    public function removeFromCart($customer_id, $product_id) {
        $query = "DELETE FROM " . $this->table_name . " 
                  WHERE customer_id = :customer_id AND product_id = :product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id);
        $stmt->bindParam(':product_id', $product_id);
        return $stmt->execute();
    }

    // Xóa toàn bộ giỏ hàng
    public function clearCart($customer_id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE customer_id = :customer_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id);
        return $stmt->execute();
    }

    // Lấy tổng số lượng sản phẩm trong giỏ
    public function getTotalItems($customer_id) {
        $query = "SELECT SUM(quantity) as total FROM " . $this->table_name . " 
                  WHERE customer_id = :customer_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':customer_id', $customer_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ? (int)$row['total'] : 0;
    }
}
?>