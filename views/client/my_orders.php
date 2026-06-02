<?php
require_once __DIR__ . '/../layouts/client_header.php';
require_once __DIR__ . '/../../config/database.php';

// Kiểm tra đăng nhập
if(!isset($_SESSION['customer_logged_in']) || $_SESSION['customer_logged_in'] !== true) {
    header("Location: customer_login.php");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

$query = "SELECT o.* FROM orders o 
          JOIN customers c ON o.customer_id = c.id 
          WHERE c.phone = :phone 
          ORDER BY o.order_date DESC";
$stmt = $conn->prepare($query);
$stmt->bindParam(':phone', $_SESSION['customer_phone']);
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
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-user-circle fa-4x text-primary"></i>
                        <h5 class="mt-2"><?php echo $_SESSION['customer_name']; ?></h5>
                        <p class="text-muted small"><?php echo $_SESSION['customer_email']; ?></p>
                        <hr>
                        <a href="/pin_ha_noi/views/client/my_orders.php" class="btn btn-primary btn-sm w-100 mb-2">
                            <i class="fas fa-box"></i> Đơn hàng của tôi
                        </a>
                        <a href="/pin_ha_noi/views/client/customer_logout.php" class="btn btn-danger btn-sm w-100">
                            <i class="fas fa-sign-out-alt"></i> Đăng xuất
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Đơn hàng của tôi</h5>
                    </div>
                    <div class="card-body">
                        <?php if(count($orders) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Mã đơn</th>
                                            <th>Ngày đặt</th>
                                            <th>Tổng tiền</th>
                                            <th>Trạng thái</th>
                                            <th>Hành động</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($orders as $order): ?>
                                        <tr>
                                            <td>#<?php echo $order['id']; ?></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></td>
                                            <td><?php echo number_format($order['total_amount']); ?>đ</a></td>
                                            <td>
                                                <span class="badge bg-<?php echo $status_class[$order['status']]; ?>">
                                                    <?php echo $status_text[$order['status']]; ?>
                                                </span>
                                            </a></td>
                                            <td>
                                                <a href="/pin_ha_noi/views/client/order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> Chi tiết
                                                </a>
                                            </a></td>
                                        </a></tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                <i class="fas fa-box-open fa-2x mb-2"></i>
                                <p>Bạn chưa có đơn hàng nào.</p>
                                <a href="/pin_ha_noi/index.php" class="btn btn-primary">Mua sắm ngay</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>