<?php
session_start();

// ===== XỬ LÝ MUA NGAY (buy now) =====
if(isset($_POST['buy_now']) && $_POST['buy_now'] == 1) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    require_once __DIR__ . '/models/Product.php';
    require_once __DIR__ . '/models/Cart.php';
    
    $productModel = new Product();
    $product = $productModel->getById($product_id);
    
    if(!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
        $_SESSION['error'] = "Vui lòng đăng nhập để thanh toán!";
        header("Location: /pin_ha_noi/login.php?redirect=checkout");
        exit();
    }
    
    if($product && $product['quantity'] >= $quantity) {
        $cartModel = new Cart();
        $cartModel->clearCart($_SESSION['customer_id']);
        $cartModel->addToCart($_SESSION['customer_id'], $product_id, $quantity);
    } else {
        $_SESSION['error'] = "Sản phẩm không đủ số lượng!";
        header("Location: views/client/product_detail.php?id=" . $product_id);
        exit();
    }
}

// Kiểm tra đăng nhập
if(!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
    $_SESSION['error'] = "Vui lòng đăng nhập để thanh toán!";
    header("Location: /pin_ha_noi/login.php?redirect=checkout");
    exit();
}

// Kiểm tra giỏ hàng
require_once __DIR__ . '/models/Cart.php';
$cartModel = new Cart();
$customer_id = $_SESSION['customer_id'];
$cart_items = $cartModel->getCart($customer_id);

if(count($cart_items) == 0) {
    header("Location: views/client/cart.php");
    exit();
}

require_once __DIR__ . '/models/Order.php';
require_once __DIR__ . '/models/Customer.php';

$orderModel = new Order();
$customerModel = new Customer();
$error = '';

// Tính tổng tiền
$subtotal = 0;
foreach($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$free_shipping_threshold = 500000;
$shipping_fee = ($subtotal > 0 && $subtotal < $free_shipping_threshold) ? 30000 : 0;
$total = $subtotal + $shipping_fee;

if($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['buy_now'])) {
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $payment_method = $_POST['payment_method'];
    $notes = trim($_POST['notes']);
    
    if(empty($fullname) || empty($phone) || empty($address)) {
        $error = "Vui lòng điền đầy đủ thông tin bắt buộc!";
    } else {
        $customer_id_db = $customerModel->getOrCreate($fullname, $phone, $email, $address);
        
        if($customer_id_db) {
            $cart_array = [];
            foreach($cart_items as $item) {
                $cart_array[$item['product_id']] = [
                    'id' => $item['product_id'],
                    'name' => $item['name'],
                    'type' => $item['type'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'stock' => $item['stock']
                ];
            }
            
            $shipping_address = $address;
            $order_id = $orderModel->create($cart_array, $customer_id_db, $shipping_address, $payment_method, $notes, $shipping_fee);
            
            if($order_id) {
                $cartModel->clearCart($customer_id);
                $_SESSION['order_success'] = $order_id;
                header("Location: order_success.php");
                exit();
            } else {
                $error = "Đặt hàng thất bại! Vui lòng thử lại.";
            }
        } else {
            $error = "Không thể tạo khách hàng! Vui lòng thử lại.";
        }
    }
}

require_once __DIR__ . '/views/layouts/client_header.php';
?>

<div class="main-content">
    <div class="content-full mt-3">
        <h2 class="mb-4"><i class="fas fa-credit-card"></i> Thanh toán</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-7">
                <div class="checkout-form">
                    <h4 class="mb-4 fw-bold text-primary-dark"><i class="fas fa-truck me-2"></i>Thông tin giao hàng</h4>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Họ tên *</label>
                                <input type="text" name="fullname" class="form-control" placeholder="Nhập họ và tên người nhận" value="<?php echo $_SESSION['customer_name']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Số điện thoại *</label>
                                <input type="text" name="phone" class="form-control" placeholder="Nhập số điện thoại nhận hàng" value="<?php echo $_SESSION['customer_phone']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Nhập email (tùy chọn)" value="<?php echo $_SESSION['customer_email']; ?>">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Địa chỉ giao hàng *</label>
                                <textarea name="address" class="form-control" rows="3" placeholder="Nhập số nhà, tên đường, phường/xã, quận/huyện..." required></textarea>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Phương thức thanh toán</label>
                                <select name="payment_method" class="form-select">
                                    <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                                    <option value="banking">Chuyển khoản ngân hàng</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold">Ghi chú</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Ghi chú về thời gian giao hàng, chỉ dẫn đường đi..."></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-submit-order">
                            <i class="fas fa-check-circle"></i> Xác nhận đặt hàng
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="col-md-5 mt-4 mt-md-0">
                <div class="order-summary">
                    <h4 class="mb-4 fw-bold text-primary-dark"><i class="fas fa-receipt me-2"></i>Đơn hàng của bạn</h4>
                    <div class="cart-items-summary mb-3" style="max-height: 300px; overflow-y: auto;">
                        <?php foreach($cart_items as $item): ?>
                        <div class="mb-3 pb-3 border-bottom d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="text-primary-dark"><?php echo $item['name']; ?></strong>
                                <br>
                                <small class="text-muted">Số lượng: x<?php echo $item['quantity']; ?></small>
                            </div>
                            <span class="text-danger fw-bold"><?php echo number_format($item['price'] * $item['quantity']); ?>đ</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <hr class="my-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tạm tính:</span>
                        <strong class="text-primary-dark"><?php echo number_format($subtotal); ?>đ</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Phí vận chuyển:</span>
                        <?php if($shipping_fee > 0): ?>
                            <strong class="text-danger"><?php echo number_format($shipping_fee); ?>đ</strong>
                        <?php else: ?>
                            <strong class="text-success fw-bold">Miễn phí</strong>
                        <?php endif; ?>
                    </div>
                    
                    <?php if($shipping_fee > 0): ?>
                    <div class="shipping-detail mb-3 bg-light p-2 rounded text-muted" style="font-size: 12px;">
                        <i class="fas fa-info-circle me-1"></i> 
                        Đơn hàng dưới <?php echo number_format($free_shipping_threshold); ?>đ sẽ tính phí ship <?php echo number_format($shipping_fee); ?>đ
                    </div>
                    <?php endif; ?>
                    
                    <hr class="my-3">
                    <div class="d-flex justify-content-between align-items-baseline">
                        <span class="fs-5 fw-bold text-primary-dark">Tổng cộng:</span>
                        <strong class="text-danger fs-4 fw-bold"><?php echo number_format($total); ?>đ</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/views/layouts/client_footer.php'; ?>