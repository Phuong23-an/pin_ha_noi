<?php
require_once __DIR__ . '/../layouts/client_header.php';
require_once __DIR__ . '/../../config/database.php';

// Kiểm tra đăng nhập
if(!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
    header("Location: /pin_ha_noi/login.php");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

$query = "SELECT o.* FROM orders o 
          WHERE o.customer_id = :customer_id 
          ORDER BY o.order_date DESC";
$stmt = $conn->prepare($query);
$stmt->bindParam(':customer_id', $_SESSION['customer_id']);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center py-4 bg-light">
                        <i class="fas fa-user-circle fa-4x text-primary mb-3"></i>
                        <h5 class="fw-bold mb-1 text-primary-dark"><?php echo htmlspecialchars($_SESSION['customer_name']); ?></h5>
                        <p class="text-muted small mb-0"><i class="fas fa-envelope me-1"></i><?php echo htmlspecialchars($_SESSION['customer_email']); ?></p>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="/pin_ha_noi/views/client/my_orders.php" class="list-group-item list-group-item-action active py-3 px-4 border-0">
                            <i class="fas fa-box me-2"></i> Đơn hàng của tôi
                        </a>
                        <a href="/pin_ha_noi/views/client/customer_logout.php" class="list-group-item list-group-item-action py-3 px-4 border-0 text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="card border-0 shadow-sm">
                    <div class="card-header py-3">
                        <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-history me-2"></i>Lịch sử mua hàng</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if(count($orders) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Mã đơn</th>
                                            <th>Ngày đặt</th>
                                            <th>Tổng tiền</th>
                                            <th>Trạng thái</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($orders as $order): ?>
                                        <tr>
                                            <td><strong class="text-primary-dark">#<?php echo $order['id']; ?></strong></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></td>
                                            <td class="fw-bold text-danger"><?php echo number_format($order['total_amount']); ?>đ</td>
                                            <td>
                                                <span class="badge bg-<?php echo $status_class[$order['status']]; ?> py-2 px-3">
                                                    <?php echo $status_text[$order['status']]; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="/pin_ha_noi/views/client/order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary fw-bold" style="border-radius: 8px;">
                                                    <i class="fas fa-eye me-1"></i> Chi tiết
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="p-5 text-center">
                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted fs-5">Bạn chưa có đơn hàng nào.</p>
                                <a href="/pin_ha_noi/index.php" class="btn btn-primary btn-checkout mt-3 d-inline-flex w-auto px-4">
                                    <i class="fas fa-shopping-bag me-2"></i> Mua sắm ngay
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>