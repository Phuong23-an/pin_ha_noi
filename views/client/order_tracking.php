<?php
require_once __DIR__ . '/../layouts/client_header.php';
require_once __DIR__ . '/../../config/database.php';

$database = new Database();
$conn = $database->getConnection();

$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    header("Location: /pin_ha_noi/views/client/order_tracking.php?order_id=" . $order_id);
    exit();
}

$order = null;
$details = null;

if($order_id) {
    $query = "SELECT o.*, c.fullname, c.phone, c.address 
              FROM orders o 
              LEFT JOIN users c ON o.customer_id = c.id 
              WHERE o.id = :order_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':order_id', $order_id);
    $stmt->execute();
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($order) {
        $query = "SELECT od.*, p.name FROM order_details od 
                  JOIN products p ON od.product_id = p.id 
                  WHERE od.order_id = :order_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':order_id', $order_id);
        $stmt->execute();
        $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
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
        <h2 class="mb-4 fw-bold text-primary-dark"><i class="fas fa-search-location me-2"></i>Theo theo dõi đơn hàng</h2>
        
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form method="POST">
                            <div class="input-group">
                                <input type="text" name="order_id" class="form-control" placeholder="Nhập mã đơn hàng của bạn (ví dụ: 12)" value="<?php echo htmlspecialchars($order_id); ?>" style="border-top-left-radius: 10px; border-bottom-left-radius: 10px;">
                                <button class="btn btn-primary px-4 fw-bold btn-submit-order w-auto" type="submit" style="border-top-right-radius: 10px; border-bottom-right-radius: 10px; margin-top: 0; padding: 0 24px;">
                                    <i class="fas fa-search"></i> Tra cứu
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if($order): ?>
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header py-3">
                        <h5 class="mb-0 fw-bold text-primary-dark">Đơn hàng #<?php echo $order['id']; ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-3 h-100">
                                    <h6 class="fw-bold text-primary-dark mb-2"><i class="fas fa-user me-1"></i> Thông tin khách hàng</h6>
                                    <p class="mb-1"><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['fullname']); ?></p>
                                    <p class="mb-1"><strong>Điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                                    <p class="mb-0"><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['shipping_address'] ?: $order['address']); ?></p>
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <div class="p-3 bg-light rounded-3 h-100">
                                    <h6 class="fw-bold text-primary-dark mb-2"><i class="fas fa-file-invoice me-1"></i> Chi tiết giao dịch</h6>
                                    <p class="mb-1"><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></p>
                                    <p class="mb-1"><strong>Tổng tiền:</strong> <strong class="text-danger"><?php echo number_format($order['total_amount']); ?>đ</strong></p>
                                    <p class="mb-0"><strong>Trạng thái:</strong> 
                                        <span class="badge bg-<?php echo $status_class[$order['status']]; ?> py-2 px-3">
                                            <?php echo $status_text[$order['status']]; ?>
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <h6 class="fw-bold text-primary-dark mb-3"><i class="fas fa-boxes me-1"></i> Chi tiết đơn hàng</h6>
                        <div class="table-responsive">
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
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php elseif($order_id): ?>
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="alert alert-danger text-center shadow-sm">
                    <i class="fas fa-exclamation-circle me-2"></i> Không tìm thấy đơn hàng <strong>#<?php echo htmlspecialchars($order_id); ?></strong>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>