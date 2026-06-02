<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/models/Product.php';
require_once __DIR__ . '/models/Cart.php';

$response = ['success' => false, 'message' => ''];

if(!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
    $response['message'] = 'Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng!';
    echo json_encode($response);
    exit();
}

$customer_id = $_SESSION['customer_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if($product_id <= 0) {
        $response['message'] = 'Sản phẩm không hợp lệ!';
        echo json_encode($response);
        exit();
    }
    
    $productModel = new Product();
    $product = $productModel->getById($product_id);
    
    if(!$product) {
        $response['message'] = 'Không tìm thấy sản phẩm!';
        echo json_encode($response);
        exit();
    }
    
    if($product['quantity'] < $quantity) {
        $response['message'] = 'Sản phẩm không đủ số lượng! Chỉ còn ' . $product['quantity'] . ' cái.';
        echo json_encode($response);
        exit();
    }
    
    $cartModel = new Cart();
    $result = $cartModel->addToCart($customer_id, $product_id, $quantity);
    
    if($result) {
        $total_items = $cartModel->getTotalItems($customer_id);
        $response['success'] = true;
        $response['message'] = 'Đã thêm ' . $product['name'] . ' vào giỏ hàng!';
        $response['cart_count'] = $total_items;
    } else {
        $response['message'] = 'Có lỗi xảy ra, vui lòng thử lại!';
    }
    
    echo json_encode($response);
    exit();
}

$response['message'] = 'Yêu cầu không hợp lệ!';
echo json_encode($response);
?>