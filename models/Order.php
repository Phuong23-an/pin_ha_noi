<?php
require_once dirname(__DIR__) . '/config/database.php';

class Order {
    private $conn;
    private $table_name = "orders";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Lấy tất cả đơn hàng (phân trang)
    public function getAll($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        $query = "SELECT o.*, c.fullname, c.phone FROM " . $this->table_name . " o 
                  LEFT JOIN customers c ON o.customer_id = c.id 
                  ORDER BY o.order_date DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy tổng số đơn hàng
    public function getTotal() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Lấy đơn hàng theo ID
    public function getById($id) {
        $query = "SELECT o.*, c.fullname, c.phone, c.address FROM " . $this->table_name . " o 
                  LEFT JOIN customers c ON o.customer_id = c.id WHERE o.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy chi tiết đơn hàng
    public function getDetails($orderId) {
        $query = "SELECT od.*, p.name, p.type FROM order_details od 
                  JOIN products p ON od.product_id = p.id WHERE od.order_id = :order_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $orderId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tạo đơn hàng mới
    public function create($cart, $customer_id, $shipping_address, $payment_method, $notes, $shipping_fee = 0) {
        // Tính tổng tiền hàng
        $subtotal = 0;
        foreach($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $total = $subtotal + $shipping_fee;
        
        try {
            // Bắt đầu transaction
            $this->conn->beginTransaction();
            
            // 1. Thêm vào bảng orders
            $query = "INSERT INTO orders (customer_id, total_amount, status, payment_method, shipping_address, notes) 
                      VALUES (:customer_id, :total_amount, 'pending', :payment_method, :shipping_address, :notes)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':customer_id', $customer_id);
            $stmt->bindParam(':total_amount', $total);
            $stmt->bindParam(':payment_method', $payment_method);
            $stmt->bindParam(':shipping_address', $shipping_address);
            $stmt->bindParam(':notes', $notes);
            $stmt->execute();
            
            $order_id = $this->conn->lastInsertId();
            
            // 2. Thêm vào bảng order_details
            foreach($cart as $item) {
                $query2 = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                           VALUES (:order_id, :product_id, :quantity, :price)";
                $stmt2 = $this->conn->prepare($query2);
                $stmt2->bindParam(':order_id', $order_id);
                $stmt2->bindParam(':product_id', $item['id']);
                $stmt2->bindParam(':quantity', $item['quantity']);
                $stmt2->bindParam(':price', $item['price']);
                $stmt2->execute();
            }
            
            // Commit transaction
            $this->conn->commit();
            
            return $order_id;
            
        } catch(Exception $e) {
            // Rollback nếu có lỗi
            $this->conn->rollBack();
            return false;
        }
    }

    // Cập nhật trạng thái đơn hàng
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Xóa đơn hàng
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // THỐNG KÊ DOANH THU - CHỈ TÍNH TIỀN SẢN PHẨM (KHÔNG TÍNH PHÍ SHIP)
    public function getRevenue($period = 'day', $start_date = null, $end_date = null) {
        if($period == 'day') {
            $groupBy = "DATE(o.order_date)";
        } elseif($period == 'month') {
            $groupBy = "DATE_FORMAT(o.order_date, '%Y-%m')";
        } else {
            $groupBy = "DATE_FORMAT(o.order_date, '%Y')";
        }

        if($start_date) {
            $start_date = date('Y-m-d 00:00:00', strtotime($start_date));
        }
        if($end_date) {
            $end_date = date('Y-m-d 23:59:59', strtotime($end_date));
        }
        
        // Tính doanh thu từ order_details (giá sản phẩm * số lượng) - KHÔNG BAO GỒM PHÍ SHIP
        $query = "SELECT " . $groupBy . " as period, 
                         SUM(od.quantity * od.price) as revenue, 
                         COUNT(DISTINCT o.id) as total_orders 
                  FROM orders o
                  JOIN order_details od ON o.id = od.order_id
                  WHERE o.status = 'delivered'";

        if($start_date) {
            $query .= " AND o.order_date >= :start_date";
        }
        if($end_date) {
            $query .= " AND o.order_date <= :end_date";
        }

        $query .= " GROUP BY period 
                  ORDER BY period DESC";

        if(!$start_date && !$end_date) {
            if($period == 'day') {
                $query .= " LIMIT 30";
            } elseif($period == 'month') {
                $query .= " LIMIT 18";
            } else {
                $query .= " LIMIT 12";
            }
        }

        $stmt = $this->conn->prepare($query);
        if($start_date) {
            $stmt->bindParam(':start_date', $start_date);
        }
        if($end_date) {
            $stmt->bindParam(':end_date', $end_date);
        }
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Nếu không có dữ liệu, trả về mảng rỗng
        if(!$result) {
            return [];
        }
        return $result;
    }

    // TỔNG DOANH THU - CHỈ TÍNH TIỀN SẢN PHẨM
    public function getTotalRevenue() {
        $query = "SELECT SUM(od.quantity * od.price) as total_revenue 
                  FROM orders o
                  JOIN order_details od ON o.id = od.order_id
                  WHERE o.status = 'delivered'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total_revenue'] ? $result['total_revenue'] : 0;
    }

    // Sản phẩm bán chạy nhất
    public function getBestSellers($limit = 10) {
        $query = "SELECT p.id, p.name, p.type, SUM(od.quantity) as total_sold, SUM(od.quantity * od.price) as revenue 
                  FROM order_details od 
                  JOIN products p ON od.product_id = p.id 
                  JOIN orders o ON od.order_id = o.id 
                  WHERE o.status = 'delivered' 
                  GROUP BY p.id 
                  ORDER BY total_sold DESC LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>