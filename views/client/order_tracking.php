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
              LEFT JOIN customers c ON o.customer_id = c.id 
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
        <h2 class="mb-4">Theo dõi đơn hàng</h2>
        
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="POST">
                            <div class="input-group">
                                <input type="text" name="order_id" class="form-control" placeholder="Nhập mã đơn hàng" value="<?php echo $order_id; ?>">
                                <button class="btn btn-primary" type="submit">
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
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Đơn hàng #<?php echo $order['id']; ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Thông tin khách hàng</h6>
                                <p><strong>Họ tên:</strong> <?php echo $order['fullname']; ?><br>
                                <strong>Điện thoại:</strong> <?php echo $order['phone']; ?><br>
                                <strong>Địa chỉ:</strong> <?php echo $order['shipping_address'] ?: $order['address']; ?></p>
                            </div>
                            <div class="col-md-6 text-end">
                                <h6>Thông tin đơn hàng</h6>
                                <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?><br>
                                <strong>Tổng tiền:</strong> <?php echo number_format($order['total_amount']); ?>đ<br>
                                <strong>Trạng thái:</strong> 
                                <span class="badge bg-<?php echo $status_class[$order['status']]; ?>">
                                    <?php echo $status_text[$order['status']]; ?>
                                </span></p>
                            </div>
                        </div>
                        
                        <h6>Chi tiết đơn hàng</h6>
                        <table class="table table-bordered">
                            <thead>
                                <tr><th>Sản phẩm</th><th>Số lượng</th><th>Đơn giá</th><th>Thành tiền</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($details as $item): ?>
                                <tr>
                                    <td><?php echo $item['name']; ?></a></td>
                                    <td><?php echo $item['quantity']; ?></a></td>
                                    <td><?php echo number_format($item['price']); ?>đ</a></td>
                                    <td><?php echo number_format($item['quantity'] * $item['price']); ?>đ</a></td>
                                </a></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php elseif($order_id): ?>
        <div class="alert alert-danger text-center">
            Không tìm thấy đơn hàng #<?php echo $order_id; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>