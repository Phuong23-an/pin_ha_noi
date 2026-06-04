<?php
session_start();

if(!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
    header("Location: /pin_ha_noi/login.php?redirect=cart");
    exit();
}

require_once __DIR__ . '/../../models/Cart.php';
require_once __DIR__ . '/../../models/Product.php';

$customer_id = $_SESSION['customer_id'];
$cartModel = new Cart();
$productModel = new Product();

if(isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    $cartModel->removeFromCart($customer_id, $product_id);
    header("Location: /pin_ha_noi/views/client/cart.php");
    exit();
}

if(isset($_POST['update'])) {
    foreach($_POST['quantity'] as $product_id => $qty) {
        $product_id = (int)$product_id;
        $qty = (int)$qty;
        
        if($qty > 0) {
            $product = $productModel->getById($product_id);
            if($product && $product['quantity'] >= $qty) {
                $cartModel->updateQuantity($customer_id, $product_id, $qty);
            } else {
                $_SESSION['error'] = "Sản phẩm không đủ số lượng!";
            }
        } else {
            $cartModel->removeFromCart($customer_id, $product_id);
        }
    }
    header("Location: /pin_ha_noi/views/client/cart.php");
    exit();
}

require_once __DIR__ . '/../layouts/client_header.php';

$cart_items = $cartModel->getCart($customer_id);

$total = 0;
foreach($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

$free_shipping_threshold = 500000;
$shipping_fee = ($total > 0 && $total < $free_shipping_threshold) ? 30000 : 0;
$grand_total = $total + $shipping_fee;
?>

<div class="main-content">
    <div class="content-full mt-3">
        <h2 class="mb-4"><i class="fas fa-shopping-cart"></i> Giỏ hàng của bạn</h2>
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show alert-auto-hide">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show alert-auto-hide">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(count($cart_items) == 0): ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-2x mb-3"></i>
            <h5>Giỏ hàng trống</h5>
            <a href="/pin_ha_noi/index.php" class="btn btn-primary mt-3">Tiếp tục mua sắm</a>
        </div>
        <?php else: ?>
        
        <?php if($total >= $free_shipping_threshold): ?>
        <div class="alert alert-success text-center">
            <i class="fas fa-truck"></i> <strong>Chúc mừng!</strong> Bạn được MIỄN PHÍ VẬN CHUYỂN!
        </div>
        <?php else: ?>
        <div class="alert alert-warning text-center">
            <i class="fas fa-truck"></i> Mua thêm <strong><?php echo number_format($free_shipping_threshold - $total); ?>đ</strong> để được MIỄN PHÍ VẬN CHUYỂN!
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-8">
                    <?php foreach($cart_items as $item): ?>
                    <div class="cart-item">
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <h5 class="fw-bold mb-1 text-primary-dark"><?php echo htmlspecialchars($item['name']); ?></h5>
                                <p class="text-muted small mb-0"><i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($item['type']); ?></p>
                                <p class="text-danger fw-bold mt-2 mb-0"><?php echo number_format($item['price']); ?>đ</p>
                            </div>
                            <div class="col-md-3 mb-3 mb-md-0">
                                <label class="form-label small fw-bold">Số lượng</label>
                                <input type="number" name="quantity[<?php echo $item['product_id']; ?>]" value="<?php echo $item['quantity']; ?>" 
                                       min="1" max="<?php echo $item['stock']; ?>" class="form-control text-center fw-bold" style="max-width: 100px;">
                            </div>
                            <div class="col-md-3 text-md-end d-flex flex-row flex-md-column justify-content-between align-items-center align-items-md-end">
                                <div>
                                    <label class="form-label small fw-bold d-none d-md-block">Thành tiền</label>
                                    <p class="fw-bold text-primary mb-2"><?php echo number_format($item['price'] * $item['quantity']); ?>đ</p>
                                </div>
                                <a href="?remove=<?php echo $item['product_id']; ?>" class="btn-remove-cart" onclick="return confirm('Xóa sản phẩm này?')">
                                    <i class="fas fa-trash me-1"></i> Xóa
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="mt-3">
                        <button type="submit" name="update" class="btn-update-cart">
                            <i class="fas fa-sync-alt me-1"></i> Cập nhật giỏ hàng
                        </button>
                    </div>
                </div>
                
                <div class="col-md-4 mt-4 mt-md-0">
                    <div class="cart-total">
                        <h4 class="fw-bold text-primary-dark mb-4">Thông tin đơn hàng</h4>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Tạm tính:</span>
                            <strong class="text-primary-dark"><?php echo number_format($total); ?>đ</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Phí vận chuyển:</span>
                            <?php if($shipping_fee > 0): ?>
                                <strong class="text-danger"><?php echo number_format($shipping_fee); ?>đ</strong>
                            <?php else: ?>
                                <strong class="text-success fw-bold">Miễn phí</strong>
                            <?php endif; ?>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between mb-4 align-items-baseline">
                            <span class="fs-5 fw-bold text-primary-dark">Tổng cộng:</span>
                            <strong class="text-danger fs-4 fw-bold"><?php echo number_format($grand_total); ?>đ</strong>
                        </div>
                        <a href="/pin_ha_noi/checkout.php" class="btn btn-checkout">
                            <i class="fas fa-credit-card me-1"></i> Thanh toán ngay
                        </a>
                    </div>
                </div>
            </div>
        </form>
        
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>