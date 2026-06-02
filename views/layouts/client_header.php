<?php
require_once dirname(__DIR__) . '/../models/Cart.php';

// Lấy số lượng giỏ hàng
$cart_count = 0;
if(isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true) {
    $cartModel = new Cart();
    $cart_count = $cartModel->getTotalItems($_SESSION['customer_id']);
}

$is_checkout = (strpos($_SERVER['REQUEST_URI'], 'checkout.php') !== false);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Pin Hà Nội - Cửa hàng pin chính hãng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- CSS TỪ FILE ASSETS -->
    <link rel="stylesheet" href="/pin_ha_noi/assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="w-100 d-flex flex-wrap align-items-center justify-content-between">
            <a class="navbar-brand" href="/pin_ha_noi/index.php">
                <i class="fas fa-battery-full"></i> Pin Hà Nội
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if($is_checkout): ?>
                        <li class="nav-item">
                            <a class="nav-link btn-back-cart" href="/pin_ha_noi/views/client/cart.php">
                                <i class="fas fa-arrow-left"></i> Quay lại giỏ hàng
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link btn-cart-nav" href="/pin_ha_noi/views/client/cart.php">
                                <i class="fas fa-shopping-cart"></i> Giỏ hàng
                                <span class="cart-count" id="cart-count"><?php echo $cart_count; ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if(isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle user-dropdown" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?php echo $_SESSION['customer_name']; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/pin_ha_noi/views/client/my_orders.php">
                                    <i class="fas fa-box"></i> Đơn hàng của tôi
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="/pin_ha_noi/views/client/customer_logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link btn-login-custom" href="/pin_ha_noi/views/client/customer_login.php">
                                <i class="fas fa-sign-in-alt"></i> Đăng nhập / Đăng ký
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- JS TỪ FILE ASSETS -->
    <script src="/pin_ha_noi/assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>