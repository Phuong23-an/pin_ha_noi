<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/models/Order.php';
require_once dirname(__DIR__) . '/models/Product.php';

class OrderController {
    private $orderModel;

    public function __construct() {
        $this->orderModel = new Order();
    }

    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $orders = $this->orderModel->getAll($page, $limit);
        $total = $this->orderModel->getTotal();
        $totalPages = ceil($total / $limit);
        
        include dirname(__DIR__) . '/views/admin/orders.php';
    }

    public function detail() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if($id == 0) {
            header("Location: index.php?controller=order&action=index");
            exit();
        }
        $order = $this->orderModel->getById($id);
        $details = $this->orderModel->getDetails($id);
        include dirname(__DIR__) . '/views/admin/order_detail.php';
    }

    public function updateStatus() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
            $status = isset($_POST['status']) ? $_POST['status'] : 'pending';
            
            if($id > 0 && $this->orderModel->updateStatus($id, $status)) {
                $_SESSION['success'] = "Cập nhật trạng thái đơn hàng thành công!";
            } else {
                $_SESSION['error'] = "Có lỗi xảy ra!";
            }
            header("Location: index.php?controller=order&action=detail&id=" . $id);
            exit();
        }
    }

    public function delete() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if($id > 0 && $this->orderModel->delete($id)) {
            $_SESSION['success'] = "Xóa đơn hàng thành công!";
        } else {
            $_SESSION['error'] = "Có lỗi xảy ra!";
        }
        header("Location: index.php?controller=order&action=index");
        exit();
    }

    public function revenue() {
        $period = isset($_GET['period']) ? $_GET['period'] : 'day';
        $start_date = isset($_GET['start_date']) ? trim($_GET['start_date']) : '';
        $end_date = isset($_GET['end_date']) ? trim($_GET['end_date']) : '';

        // Validate date inputs
        if($start_date && !DateTime::createFromFormat('Y-m-d', $start_date)) {
            $start_date = '';
        }
        if($end_date && !DateTime::createFromFormat('Y-m-d', $end_date)) {
            $end_date = '';
        }

        if($start_date && !$end_date) {
            $end_date = $start_date;
        }

        $revenue = $this->orderModel->getRevenue($period, $start_date, $end_date);
        $bestSellers = $this->orderModel->getBestSellers();
        
        include dirname(__DIR__) . '/views/admin/revenue.php';
    }
}
?>