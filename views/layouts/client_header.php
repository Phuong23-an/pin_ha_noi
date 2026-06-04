<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/../models/Cart.php';

// Lấy số lượng giỏ hàng
$cart_count = 0;
if(isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true) {
    $cartModel = new Cart();
    $cart_count = $cartModel->getTotalItems($_SESSION['customer_id']);
}

$is_checkout = (strpos($_SERVER['REQUEST_URI'], 'checkout.php') !== false);
$search = isset($_GET['search']) ? $_GET['search'] : '';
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
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand-custom" href="/pin_ha_noi/index.php">
                Pin Hà Nội
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-4">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="/pin_ha_noi/index.php">Sản Phẩm</a>
                    </li>
                </ul>
                
                <!-- Tìm kiếm ở giữa header -->
                <form method="GET" action="/pin_ha_noi/index.php" class="search-container mx-auto my-2 my-lg-0 d-flex">
                    <i class="fas fa-search search-icon-custom"></i>
                    <input type="text" name="search" class="search-input-custom" placeholder="Tìm kiếm sản phẩm..." value="<?php echo htmlspecialchars($search); ?>">
                </form>
                
                <div class="header-actions">
                    <?php if($is_checkout): ?>
                        <a class="header-action-item" href="/pin_ha_noi/views/client/cart.php">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                    <?php else: ?>
                        <a class="header-action-item" href="/pin_ha_noi/views/client/cart.php">
                            <div class="cart-icon-wrapper">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="cart-badge-custom" id="cart-count"><?php echo $cart_count; ?></span>
                            </div>
                        </a>
                    <?php endif; ?>
                    
                    <?php if(isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true): ?>
                        <div class="dropdown">
                            <a class="header-action-item dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-icon-wrapper">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <span><?php echo htmlspecialchars($_SESSION['customer_name']); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="/pin_ha_noi/views/client/my_orders.php">
                                    <i class="fas fa-box me-2 text-muted"></i> Đơn hàng của tôi
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="/pin_ha_noi/views/client/customer_logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                                </a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a class="header-action-item" href="/pin_ha_noi/login.php">
                            <div class="user-icon-wrapper">
                                <i class="far fa-user"></i>
                            </div>
                            <span>Tài khoản</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Container chính để bọc nội dung -->
    <div class="container mt-4">