<?php
session_start();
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
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng thành công - Pin Hà Nội</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f0f2f5;
        }
        .success-container {
            max-width: 800px;
            margin: 50px auto;
        }
        .success-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .success-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .success-icon {
            font-size: 80px;
            animation: scaleIn 0.5s ease;
        }
        @keyframes scaleIn {
            0% {
                transform: scale(0);
                opacity: 0;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
        .order-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
        }
        .order-code {
            font-size: 28px;
            font-weight: bold;
            color: #28a745;
            letter-spacing: 2px;
        }
        .btn-custom {
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .detail-item {
            border-bottom: 1px solid #e0e0e0;
            padding: 12px 0;
        }
        .detail-item:last-child {
            border-bottom: none;
        }
        .status-badge {
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../../index.php">
                <i class="fas fa-battery-full"></i> Pin Hà Nội
            </a>
        </div>
    </nav>

    <div class="container success-container">
        <div class="card success-card">
            <div class="success-header">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="mt-3">ĐẶT HÀNG THÀNH CÔNG!</h2>
                <p class="mb-0">Cảm ơn bạn đã tin tưởng và mua sắm tại Pin Hà Nội</p>
            </div>
            
            <div class="card-body p-4">
                <!-- Mã đơn hàng -->
                <div class="text-center mb-4">
                    <p class="text-muted mb-1">Mã đơn hàng của bạn</p>
                    <div class="order-code">#<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></div>
                    <span class="status-badge mt-2 d-inline-block">
                        <i class="fas fa-clock"></i> Chờ xác nhận
                    </span>
                </div>

                <!-- Thông báo -->
                <div class="alert alert-info text-center">
                    <i class="fas fa-envelope"></i> 
                    Chúng tôi đã gửi xác nhận qua email/SMS. 
                    Vui lòng kiểm tra và theo dõi đơn hàng!
                </div>

                <!-- Thông tin đơn hàng tóm tắt -->
                <div class="order-info">
                    <h5 class="mb-3"><i class="fas fa-receipt"></i> Thông tin đơn hàng</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></p>
                            <p class="mb-2"><strong>Phương thức:</strong> <?php echo $order['payment_method'] == 'COD' ? 'Thanh toán khi nhận hàng' : 'Chuyển khoản'; ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Số điện thoại:</strong> <?php echo $order['phone']; ?></p>
                            <p class="mb-2"><strong>Địa chỉ:</strong> <?php echo $order['shipping_address']; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Danh sách sản phẩm -->
                <div class="mt-3">
                    <h5><i class="fas fa-box"></i> Sản phẩm đã đặt</h5>
                    <div class="mt-2">
                        <?php foreach($order_details as $item): ?>
                        <div class="detail-item d-flex justify-content-between">
                            <div>
                                <strong><?php echo $item['name']; ?></strong>
                                <br>
                                <small class="text-muted">x <?php echo $item['quantity']; ?></small>
                            </div>
                            <div class="text-end">
                                <strong><?php echo number_format($item['price']); ?>đ</strong>
                                <br>
                                <small><?php echo number_format($item['price'] * $item['quantity']); ?>đ</small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="detail-item d-flex justify-content-between fw-bold mt-2">
                        <span>Tổng cộng:</span>
                        <span class="text-danger fs-5"><?php echo number_format($order['total_amount']); ?>đ</span>
                    </div>
                </div>

                <!-- Hướng dẫn -->
                <div class="alert alert-light border mt-4">
                    <h6><i class="fas fa-info-circle text-primary"></i> Hướng dẫn</h6>
                    <ul class="mb-0 small">
                        <li>Chúng tôi sẽ liên hệ xác nhận đơn hàng trong vòng 30 phút</li>
                        <li>Thời gian giao hàng: 2-3 ngày làm việc (nội thành Hà Nội)</li>
                        <li>Hotline hỗ trợ: <strong>1900 1234</strong></li>
                    </ul>
                </div>

                <!-- 2 nút hành động -->
                <div class="row mt-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <a href="order_tracking.php?order_id=<?php echo $order_id; ?>" class="btn btn-primary btn-custom w-100">
                            <i class="fas fa-truck"></i> Xem chi tiết đơn hàng
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="../../index.php" class="btn btn-outline-secondary btn-custom w-100">
                            <i class="fas fa-home"></i> Về trang chủ
                        </a>
                    </div>
                </div>

                <!-- Nút in hóa đơn (tùy chọn) -->
                <div class="text-center mt-4">
                    <button onclick="window.print()" class="btn btn-link text-muted">
                        <i class="fas fa-print"></i> In hóa đơn
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Footer nhỏ -->
        <div class="text-center mt-4 text-muted small">
            <i class="fas fa-lock"></i> Thông tin của bạn được bảo mật tuyệt đối
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>