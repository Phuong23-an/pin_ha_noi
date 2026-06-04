<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/models/Product.php';
require_once dirname(__DIR__) . '/models/Order.php';

class DashboardController {
    private $conn;
    private $productModel;
    private $orderModel;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->productModel = new Product();
        $this->orderModel = new Order();
    }

    public function index() {
        $query = "SELECT COUNT(*) as total_products, SUM(quantity) as total_stock FROM products";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $productStats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $query = "SELECT COUNT(*) as total_orders, SUM(total_amount) as total_revenue FROM orders WHERE status = 'delivered'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $orderStats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $query = "SELECT COUNT(*) as total_customers FROM users WHERE role = 'client'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $customerStats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $query = "SELECT COUNT(*) as pending_orders FROM orders WHERE status = 'pending'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $pendingStats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $query = "SELECT * FROM products WHERE quantity < 50 ORDER BY quantity ASC LIMIT 5";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $lowStock = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $query = "SELECT o.*, c.fullname FROM orders o 
                  LEFT JOIN users c ON o.customer_id = c.id 
                  ORDER BY o.order_date DESC LIMIT 5";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        include dirname(__DIR__) . '/views/admin/dashboard.php';
    }
}
?>