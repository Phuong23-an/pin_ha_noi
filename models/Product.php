<?php
require_once dirname(__DIR__) . '/config/database.php';

class Product {
    private $conn;
    private $table_name = "products";

    public $id;
    public $name;
    public $type;
    public $price;
    public $quantity;
    public $description;
    public $image;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Lấy tất cả sản phẩm (phân trang)
    public function getAll($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy tổng số sản phẩm
    public function getTotal() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Tìm kiếm sản phẩm
    public function search($keyword, $page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        $query = "SELECT * FROM " . $this->table_name . " WHERE name LIKE :keyword OR type LIKE :keyword LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy sản phẩm theo ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm sản phẩm mới
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET name=:name, type=:type, price=:price, quantity=:quantity, description=:description, image=:image";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':type', $this->type);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':quantity', $this->quantity);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':image', $this->image);
        
        if($stmt->execute()) {
            $this->addInventoryLog($this->conn->lastInsertId(), $this->quantity, 'import', 'Nhập kho mới');
            return true;
        }
        return false;
    }

    // Cập nhật sản phẩm
    public function update() {
        $oldQuantity = $this->getQuantity($this->id);
        $query = "UPDATE " . $this->table_name . " SET name=:name, type=:type, price=:price, quantity=:quantity, description=:description, image=:image WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':type', $this->type);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':quantity', $this->quantity);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':image', $this->image);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            if($this->quantity != $oldQuantity) {
                $diff = $this->quantity - $oldQuantity;
                $type = $diff > 0 ? 'import' : 'export';
                $this->addInventoryLog($this->id, abs($diff), $type, 'Cập nhật tồn kho');
            }
            return true;
        }
        return false;
    }

    // Xóa sản phẩm
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    // Cập nhật số lượng tồn kho khi bán
    public function updateStock($productId, $quantity) {
        $query = "UPDATE " . $this->table_name . " SET quantity = quantity - :quantity WHERE id = :id AND quantity >= :quantity";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':id', $productId);
        
        if($stmt->execute() && $stmt->rowCount() > 0) {
            $this->addInventoryLog($productId, $quantity, 'export', 'Bán hàng');
            return true;
        }
        return false;
    }

    // Lấy số lượng tồn kho hiện tại của sản phẩm
    private function getQuantity($productId) {
        $query = "SELECT quantity FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $productId);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['quantity'];
    }

    // Ghi log tồn kho
    private function addInventoryLog($productId, $quantity, $type, $note) {
        $query = "INSERT INTO inventory_log (product_id, quantity, type, note) VALUES (:product_id, :quantity, :type, :note)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $productId);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':note', $note);
        $stmt->execute();
    }
}
?>