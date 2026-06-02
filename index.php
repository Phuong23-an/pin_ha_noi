<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$controller = isset($_GET['controller']) ? $_GET['controller'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Danh sách controller yêu cầu đăng nhập
$admin_controllers = ['dashboard', 'product', 'order', 'customer', 'user'];
if(in_array($controller, $admin_controllers) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ========== PHÂN QUYỀN CHI TIẾT ==========
if(isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    $user_role = $_SESSION['role']; // 'admin' hoặc 'staff'
    
    // 1. SẢN PHẨM - Chỉ Admin mới được truy cập
    if($controller == 'product' && $user_role != 'admin') {
        $_SESSION['error'] = "Bạn không có quyền truy cập Quản lý sản phẩm!";
        header("Location: index.php?controller=dashboard&action=index");
        exit();
    }
    
    // 2. KHÁCH HÀNG - Staff chỉ được xem, không được thêm/sửa/xóa
    if($controller == 'customer') {
        if($user_role != 'admin') {
            // Staff chỉ được phép action index (xem danh sách)
            if($action != 'index') {
                $_SESSION['error'] = "Bạn không có quyền thực hiện thao tác này!";
                header("Location: index.php?controller=customer&action=index");
                exit();
            }
        }
    }
    
    // 3. ĐƠN HÀNG - Staff không được xóa
    if($controller == 'order') {
        if($user_role != 'admin' && $action == 'delete') {
            $_SESSION['error'] = "Bạn không có quyền xóa đơn hàng!";
            header("Location: index.php?controller=order&action=index");
            exit();
        }
        // Staff không được xem thống kê doanh thu
        if($user_role != 'admin' && $action == 'revenue') {
            $_SESSION['error'] = "Bạn không có quyền xem thống kê doanh thu!";
            header("Location: index.php?controller=order&action=index");
            exit();
        }
    }
    
    // 4. NHÂN VIÊN - Chỉ Admin mới được truy cập
    if($controller == 'user' && $user_role != 'admin') {
        $_SESSION['error'] = "Bạn không có quyền truy cập Quản lý nhân viên!";
        header("Location: index.php?controller=dashboard&action=index");
        exit();
    }
    
    // 5. THỐNG KÊ DOANH THU - Chỉ Admin mới được xem
    if($controller == 'order' && $action == 'revenue' && $user_role != 'admin') {
        $_SESSION['error'] = "Bạn không có quyền xem thống kê doanh thu!";
        header("Location: index.php?controller=order&action=index");
        exit();
    }
}

// Routing
switch($controller) {
    case 'dashboard':
        if(file_exists('controllers/DashboardController.php')) {
            require_once 'controllers/DashboardController.php';
            $dashboardController = new DashboardController();
            $dashboardController->index();
        } else {
            echo "Controller not found!";
        }
        break;
        
    case 'product':
        if(file_exists('controllers/ProductController.php')) {
            require_once 'controllers/ProductController.php';
            $productController = new ProductController();
            if($action == 'index') $productController->index();
            elseif($action == 'create') $productController->create();
            elseif($action == 'edit') $productController->edit();
            elseif($action == 'delete') $productController->delete();
        } else {
            echo "Controller not found!";
        }
        break;
        
    case 'order':
        if(file_exists('controllers/OrderController.php')) {
            require_once 'controllers/OrderController.php';
            $orderController = new OrderController();
            if($action == 'index') $orderController->index();
            elseif($action == 'detail') $orderController->detail();
            elseif($action == 'updateStatus') $orderController->updateStatus();
            elseif($action == 'delete') $orderController->delete();
            elseif($action == 'revenue') $orderController->revenue();
        } else {
            echo "Controller not found!";
        }
        break;
        
    case 'customer':
        if(file_exists('controllers/CustomerController.php')) {
            require_once 'controllers/CustomerController.php';
            $customerController = new CustomerController();
            if($action == 'index') $customerController->index();
            elseif($action == 'create') $customerController->create();
            elseif($action == 'edit') $customerController->edit();
            elseif($action == 'delete') $customerController->delete();
            elseif($action == 'search') $customerController->search();
        } else {
            echo "Controller not found!";
        }
        break;
        
    case 'user':
        if(file_exists('controllers/UserController.php')) {
            require_once 'controllers/UserController.php';
            $userController = new UserController();
            if($action == 'index') $userController->index();
            elseif($action == 'create') $userController->create();
            elseif($action == 'delete') $userController->delete();
        } else {
            echo "Controller not found!";
        }
        break;
    
    case 'home':
    default:
        if(file_exists('views/client/home.php')) {
            require_once 'views/client/home.php';
        } else {
            echo "File views/client/home.php not found!";
        }
        break;
}
?>