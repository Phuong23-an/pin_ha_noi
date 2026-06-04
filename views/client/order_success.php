<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../models/Order.php';
require_once __DIR__ . '/../../config/database.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if(!$order_id) {
    header("Location: ../../index.php");
    exit();
}

// Lấy thông tin đơn hàng
$orderModel = new Order();
$order = $orderModel->getById($order_id);
$order_details = $orderModel->getDetails($order_id);

require_once __DIR__ . '/../layouts/client_header.php';
?>

<div class="main-content">
    <div class="success-container">
        <div class="success-card">
            <div class="success-header">
                <div class="success-icon" style="font-size: 80px; animation: scaleIn 0.5s ease;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="mt-3 fw-bold">ĐẶT HÀNG THÀNH CÔNG!</h2>
                <p class="mb-0 text-white-50">Cảm ơn bạn đã tin tưởng và mua sắm tại Pin Hà Nội</p>
            </div>
            
            <div class="card-body p-4">
                <!-- Mã đơn hàng -->
                <div class="text-center mb-4">
                    <p class="text-muted mb-1 small fw-bold uppercase">Mã đơn hàng của bạn</p>
                    <div class="order-code text-primary fw-bold fs-2">#<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></div>
                    <span class="badge bg-success mt-2 py-2 px-3">
                        <i class="fas fa-clock me-1"></i> Chờ xác nhận
                    </span>
                </div>

                <!-- Thông báo -->
                <div class="alert alert-info text-center py-3 shadow-sm">
                    <i class="fas fa-envelope me-2"></i> 
                    Chúng tôi đã nhận thông tin đặt hàng của bạn. Nhân viên chăm sóc khách hàng sẽ liên hệ xác nhận sớm nhất!
                </div>

                <!-- Thông tin đơn hàng tóm tắt -->
                <div class="order-info">
                    <h5 class="mb-3 fw-bold text-primary-dark"><i class="fas fa-receipt me-2"></i>Thông tin nhận hàng</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Người nhận:</strong> <?php echo htmlspecialchars($order['fullname']); ?></p>
                            <p class="mb-2"><strong>Điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></p>
                            <p class="mb-2"><strong>Địa chỉ giao:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Danh sách sản phẩm -->
                <div class="mt-4">
                    <h5 class="fw-bold text-primary-dark mb-3"><i class="fas fa-box me-2"></i>Sản phẩm đã đặt</h5>
                    <div class="border rounded-3 p-3 bg-white">
                        <?php foreach($order_details as $item): ?>
                        <div class="d-flex justify-content-between py-2 border-bottom last-border-none" style="border-bottom: 1px solid #f1f5f9;">
                            <div>
                                <strong class="text-primary-dark"><?php echo htmlspecialchars($item['name']); ?></strong>
                                <br>
                                <small class="text-muted">Số lượng: x<?php echo $item['quantity']; ?></small>
                            </div>
                            <div class="text-end">
                                <strong class="text-danger"><?php echo number_format($item['price'] * $item['quantity']); ?>đ</strong>
                                <br>
                                <small class="text-muted"><?php echo number_format($item['price']); ?>đ / cái</small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="d-flex justify-content-between fw-bold mt-3 pt-2">
                            <span class="fs-5">Tổng cộng:</span>
                            <span class="text-danger fs-4"><?php echo number_format($order['total_amount']); ?>đ</span>
                        </div>
                    </div>
                </div>

                <!-- Hướng dẫn -->
                <div class="alert alert-light border mt-4 p-3 bg-light">
                    <h6 class="fw-bold text-secondary mb-2"><i class="fas fa-info-circle text-primary me-2"></i>Lưu ý & Hỗ trợ</h6>
                    <ul class="mb-0 small text-muted ps-3">
                        <li class="mb-1">Thời gian giao hàng trung bình từ 2-3 ngày làm việc.</li>
                        <li class="mb-1">Vui lòng kiểm tra kỹ sản phẩm trước khi thanh toán cho nhân viên giao hàng.</li>
                        <li>Hotline hỗ trợ khách hàng: <strong class="text-primary">1900 1234</strong></li>
                    </ul>
                </div>

                <!-- 2 nút hành động -->
                <div class="row mt-4 g-3">
                    <div class="col-md-6">
                        <a href="order_tracking.php?order_id=<?php echo $order_id; ?>" class="btn btn-checkout">
                            <i class="fas fa-truck"></i> Theo dõi đơn hàng
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="../../index.php" class="btn btn-outline-secondary py-3 w-100 fw-bold" style="border-radius: 10px;">
                            <i class="fas fa-home me-1"></i> Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes scaleIn {
    0% { transform: scale(0); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
.last-border-none:last-child {
    border-bottom: none !important;
}
</style>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>