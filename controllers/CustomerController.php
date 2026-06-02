<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/models/Customer.php';

class CustomerController {
    private $customerModel;

    public function __construct() {
        $this->customerModel = new Customer();
    }

    public function index() {
        $customers = $this->customerModel->getAll();
        include dirname(__DIR__) . '/views/admin/customers.php';
    }

    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->customerModel->fullname = $_POST['fullname'];
            $this->customerModel->phone = $_POST['phone'];
            $this->customerModel->email = $_POST['email'];
            $this->customerModel->address = $_POST['address'];
            
            if($this->customerModel->create()) {
                $_SESSION['success'] = "Thêm khách hàng thành công!";
            } else {
                $_SESSION['error'] = "Có lỗi xảy ra!";
            }
            header("Location: index.php?controller=customer&action=index");
            exit();
        }
    }

    public function edit() {
        $id = $_GET['id'];
        $customer = $this->customerModel->getById($id);
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->customerModel->id = $id;
            $this->customerModel->fullname = $_POST['fullname'];
            $this->customerModel->phone = $_POST['phone'];
            $this->customerModel->email = $_POST['email'];
            $this->customerModel->address = $_POST['address'];
            
            if($this->customerModel->update()) {
                $_SESSION['success'] = "Cập nhật khách hàng thành công!";
            } else {
                $_SESSION['error'] = "Có lỗi xảy ra!";
            }
            header("Location: index.php?controller=customer&action=index");
            exit();
        }
        
        include dirname(__DIR__) . '/views/admin/customer_edit.php';
    }

    public function delete() {
        $id = $_GET['id'];
        $this->customerModel->id = $id;
        if($this->customerModel->delete()) {
            $_SESSION['success'] = "Xóa khách hàng thành công!";
        } else {
            $_SESSION['error'] = "Có lỗi xảy ra!";
        }
        header("Location: index.php?controller=customer&action=index");
        exit();
    }

    public function search() {
        $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
        if(empty($keyword)) {
            header("Location: index.php?controller=customer&action=index");
            exit();
        }
        $customers = $this->customerModel->search($keyword);
        include dirname(__DIR__) . '/views/admin/customers.php';
    }
}
?>