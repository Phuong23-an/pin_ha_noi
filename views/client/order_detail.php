<?php
require_once __DIR__ . '/../layouts/client_header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Order.php';

// Kiểm tra đăng nhập
if(!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
    header("Location: customer_login.php");
    exit();
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$orderModel = new Order();
$order = $orderModel->getById($order_id);
$details = $orderModel->getDetails($order_id);

if($order && $order['phone'] != $_SESSION['customer_phone']) {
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
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Chi tiết đơn hàng #<?php echo $order['id']; ?></h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Thông tin giao hàng</h6>
                        <p>
                            <strong>Họ tên:</strong> <?php echo $order['fullname']; ?><br>
                            <strong>Số điện thoại:</strong> <?php echo $order['phone']; ?><br>
                            <strong>Địa chỉ:</strong> <?php echo $order['shipping_address']; ?><br>
                            <strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6>Thông tin đơn hàng</h6>
                        <p>
                            <strong>Tổng tiền:</strong> <?php echo number_format($order['total_amount']); ?>đ<br>
                            <strong>Phương thức:</strong> <?php echo $order['payment_method'] == 'COD' ? 'Thanh toán khi nhận hàng' : 'Chuyển khoản'; ?><br>
                            <strong>Trạng thái:</strong> 
                            <span class="badge bg-<?php echo $status_class[$order['status']]; ?>">
                                <?php echo $status_text[$order['status']]; ?>
                            </span>
                        </p>
                    </div>
                </div>
                
                <h6 class="mt-3">Sản phẩm đã đặt</h6>
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Đơn giá</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($details as $item): ?>
                        <tr>
                            <td><?php echo $item['name']; ?></td>
                            <td><?php echo $item['quantity']; ?></a></td>
                            <td><?php echo number_format($item['price']); ?>đ</a></td>
                            <td><?php echo number_format($item['quantity'] * $item['price']); ?>đ</a></td>
                        </a></tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-active">
                        <tr>
                            <th colspan="3" class="text-end">Tổng cộng:</th>
                            <th><?php echo number_format($order['total_amount']); ?>đ</th>
                        </a></tr>
                    </tfoot>
                </table>
                
                <h6 class="mt-4">Theo dõi đơn hàng</h6>
                <div class="tracking-steps">
                    <div class="tracking-step <?php echo in_array($order['status'], ['pending','processing','shipped','delivered']) ? 'completed' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-clipboard-list"></i></div>
                        <strong>Đơn hàng được tạo</strong>
                    </div>
                    <div class="tracking-step <?php echo in_array($order['status'], ['processing','shipped','delivered']) ? 'completed' : ''; ?> <?php echo $order['status'] == 'processing' ? 'active' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-cogs"></i></div>
                        <strong>Đang xử lý</strong>
                    </div>
                    <div class="tracking-step <?php echo in_array($order['status'], ['shipped','delivered']) ? 'completed' : ''; ?> <?php echo $order['status'] == 'shipped' ? 'active' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-truck"></i></div>
                        <strong>Đang giao hàng</strong>
                    </div>
                    <div class="tracking-step <?php echo $order['status'] == 'delivered' ? 'completed' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-check-circle"></i></div>
                        <strong>Giao hàng thành công</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.tracking-step {
    position: relative;
    padding: 15px 0 15px 40px;
    border-left: 3px solid #ddd;
    margin-left: 20px;
}
.tracking-step.completed { border-left-color: #28a745; }
.tracking-step.active { border-left-color: #007bff; }
.step-icon {
    position: absolute;
    left: -15px;
    top: 10px;
    width: 30px;
    height: 30px;
    background: #ddd;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.completed .step-icon { background: #28a745; color: white; }
.active .step-icon { background: #007bff; color: white; }
</style>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>