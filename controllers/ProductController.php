<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/models/Product.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $products = $this->productModel->getAll($page, $limit);
        $total = $this->productModel->getTotal();
        $totalPages = ceil($total / $limit);
        
        include dirname(__DIR__) . '/views/admin/products.php';
    }

    // HÀM CHUYỂN ẢNH THÀNH BASE64
    private function imageToBase64($file) {
        if($file['error'] == 0 && $file['size'] > 0) {
            // Giới hạn kích thước ảnh (2MB)
            if($file['size'] > 2 * 1024 * 1024) {
                $_SESSION['error'] = "Ảnh quá lớn! Chỉ chấp nhận ảnh dưới 2MB.";
                return false;
            }
            
            // Kiểm tra định dạng
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if(!in_array($file['type'], $allowed_types)) {
                $_SESSION['error'] = "Chỉ chấp nhận file ảnh (JPG, PNG, GIF, WEBP)!";
                return false;
            }
            
            // Đọc file và chuyển thành base64
            $imageData = file_get_contents($file['tmp_name']);
            $base64 = 'data:' . $file['type'] . ';base64,' . base64_encode($imageData);
            return $base64;
        }
        return null;
    }

    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->productModel->name = $_POST['name'];
            $this->productModel->type = $_POST['type'];
            $this->productModel->price = $_POST['price'];
            $this->productModel->quantity = $_POST['quantity'];
            $this->productModel->description = $_POST['description'];
            
            // Xử lý ảnh thành base64
            if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $base64Image = $this->imageToBase64($_FILES['image']);
                if($base64Image) {
                    $this->productModel->image = $base64Image;
                } else {
                    header("Location: index.php?controller=product&action=index");
                    exit();
                }
            } else {
                $this->productModel->image = null;
            }
            
            if($this->productModel->create()) {
                $_SESSION['success'] = "Thêm sản phẩm thành công!";
            } else {
                $_SESSION['error'] = "Có lỗi xảy ra!";
            }
            header("Location: index.php?controller=product&action=index");
            exit();
        }
    }

    public function edit() {
        $id = $_GET['id'];
        $product = $this->productModel->getById($id);
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->productModel->id = $id;
            $this->productModel->name = $_POST['name'];
            $this->productModel->type = $_POST['type'];
            $this->productModel->price = $_POST['price'];
            $this->productModel->quantity = $_POST['quantity'];
            $this->productModel->description = $_POST['description'];
            $this->productModel->image = $product['image']; // Giữ ảnh cũ
            
            // Xử lý ảnh mới nếu có
            if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $base64Image = $this->imageToBase64($_FILES['image']);
                if($base64Image) {
                    $this->productModel->image = $base64Image;
                } else {
                    header("Location: index.php?controller=product&action=edit&id=" . $id);
                    exit();
                }
            }
            
            if($this->productModel->update()) {
                $_SESSION['success'] = "Cập nhật sản phẩm thành công!";
            } else {
                $_SESSION['error'] = "Có lỗi xảy ra!";
            }
            header("Location: index.php?controller=product&action=index");
            exit();
        }
        
        include dirname(__DIR__) . '/views/admin/product_edit.php';
    }

    public function delete() {
        $id = $_GET['id'];
        $this->productModel->id = $id;
        if($this->productModel->delete()) {
            $_SESSION['success'] = "Xóa sản phẩm thành công!";
        } else {
            $_SESSION['error'] = "Có lỗi xảy ra!";
        }
        header("Location: index.php?controller=product&action=index");
        exit();
    }
}
?>