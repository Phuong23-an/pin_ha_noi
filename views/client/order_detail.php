<?php
require_once __DIR__ . '/../layouts/client_header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Order.php';

// Kiểm tra đăng nhập
if(!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
    header("Location: /pin_ha_noi/login.php");
    exit();
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$orderModel = new Order();
$order = $orderModel->getById($order_id);
$details = $orderModel->getDetails($order_id);

if($order && $order['customer_id'] != $_SESSION['customer_id']) {
    header("Location: my_orders.php");
    exit();
}

$status_text = [
    'pending' => 'Chờ xử lý',
    'processing' => 'Đang xử lý',
    'shipped' => 'Đang giao',
    'delivered' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];

$status_class = [
    'pending' => 'warning',
    'processing' => 'info',
    'shipped' => 'primary',
    'delivered' => 'success',
    'cancelled' => 'danger'
];
?>

<div class="main-content">
    <div class="content-full mt-3">
        <div class="card border-0 shadow-sm">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-file-invoice me-2"></i>Chi tiết đơn hàng #<?php echo $order['id']; ?></h5>
                <a href="/pin_ha_noi/views/client/my_orders.php" class="btn btn-sm btn-outline-secondary fw-bold" style="border-radius: 8px;">
                    <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách
                </a>
            </div>
            <div class="card-body">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h6 class="fw-bold text-primary-dark mb-3"><i class="fas fa-shipping-fast me-2"></i>Thông tin giao hàng</h6>
                            <p class="mb-2"><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['fullname']); ?></p>
                            <p class="mb-2"><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                            <p class="mb-2"><strong>Địa chỉ nhận:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
                            <p class="mb-0"><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h6 class="fw-bold text-primary-dark mb-3"><i class="fas fa-info-circle me-2"></i>Thông tin thanh toán</h6>
                            <p class="mb-2"><strong>Tổng tiền thanh toán:</strong> <strong class="text-danger"><?php echo number_format($order['total_amount']); ?>đ</strong></p>
                            <p class="mb-2"><strong>Phương thức:</strong> <?php echo $order['payment_method'] == 'COD' ? 'Thanh toán khi nhận hàng (COD)' : 'Chuyển khoản ngân hàng'; ?></p>
                            <p class="mb-0"><strong>Trạng thái hiện tại:</strong> 
                                <span class="badge bg-<?php echo $status_class[$order['status']]; ?> py-2 px-3">
                                    <?php echo $status_text[$order['status']]; ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <h6 class="fw-bold text-primary-dark mb-3 mt-4"><i class="fas fa-box-open me-2"></i>Sản phẩm đã đặt</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($details as $item): ?>
                            <tr>
                                <td><strong class="text-primary-dark"><?php echo htmlspecialchars($item['name']); ?></strong></td>
                                <td class="text-center"><?php echo $item['quantity']; ?></td>
                                <td class="text-end"><?php echo number_format($item['price']); ?>đ</td>
                                <td class="text-end fw-bold text-danger"><?php echo number_format($item['quantity'] * $item['price']); ?>đ</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-active fw-bold">
                                <td colspan="3" class="text-end fs-5 text-primary-dark">Tổng cộng:</td>
                                <td class="text-end fs-5 text-danger"><?php echo number_format($order['total_amount']); ?>đ</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <h6 class="fw-bold text-primary-dark mb-4 mt-5"><i class="fas fa-map-marked-alt me-2"></i>Trạng thái giao hàng</h6>
                <div class="tracking-steps">
                    <div class="tracking-step <?php echo in_array($order['status'], ['pending','processing','shipped','delivered']) ? 'completed' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-clipboard-list"></i></div>
                        <strong>Đơn hàng được tạo</strong>
                        <span>Đơn hàng đã được ghi nhận trên hệ thống</span>
                    </div>
                    <div class="tracking-step <?php echo in_array($order['status'], ['processing','shipped','delivered']) ? 'completed' : ''; ?> <?php echo $order['status'] == 'processing' ? 'active' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-cogs"></i></div>
                        <strong>Đang xử lý</strong>
                        <span>Nhân viên đang đóng gói sản phẩm và kiểm kho</span>
                    </div>
                    <div class="tracking-step <?php echo in_array($order['status'], ['shipped','delivered']) ? 'completed' : ''; ?> <?php echo $order['status'] == 'shipped' ? 'active' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-truck"></i></div>
                        <strong>Đang giao hàng</strong>
                        <span>Đơn hàng đang trên đường chuyển giao tới địa chỉ của bạn</span>
                    </div>
                    <div class="tracking-step <?php echo $order['status'] == 'delivered' ? 'completed' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-check-circle"></i></div>
                        <strong>Giao hàng thành công</strong>
                        <span>Đơn hàng đã được giao nhận hoàn tất</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>