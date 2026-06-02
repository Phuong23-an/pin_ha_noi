<?php
session_start();

require_once __DIR__ . '/models/Product.php';
require_once __DIR__ . '/models/Cart.php';

if(!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
    $_SESSION['error'] = "Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng!";
    header("Location: views/client/customer_login.php?redirect=cart");
    exit();
}

$customer_id = $_SESSION['customer_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    $productModel = new Product();
    $product = $productModel->getById($product_id);
    
    if($product) {
        if($product['quantity'] < $quantity) {
            $_SESSION['error'] = "Sản phẩm không đủ số lượng! Chỉ còn " . $product['quantity'] . " cái.";
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }
        
        $cartModel = new Cart();
        $cartModel->addToCart($customer_id, $product_id, $quantity);
        
        $_SESSION['success'] = "Đã thêm " . $product['name'] . " vào giỏ hàng!";
    }
    
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>