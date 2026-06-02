<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <h2>Tổng quan</h2>
    
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-8">
                            <h5>Sản phẩm</h5>
                            <h3><?php echo $productStats['total_products']; ?></h3>
                            <small>Tồn kho: <?php echo number_format($productStats['total_stock']); ?></small>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-box fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-8">
                            <h5>Doanh thu</h5>
                            <h3><?php echo number_format($orderStats['total_revenue']); ?>đ</h3>
                            <small>Từ đơn hoàn thành</small>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-chart-line fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-8">
                            <h5>Đơn hàng</h5>
                            <h3><?php echo $orderStats['total_orders']; ?></h3>
                            <small>Đã giao thành công</small>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-shopping-cart fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-8">
                            <h5>Khách hàng</h5>
                            <h3><?php echo $customerStats['total_customers']; ?></h3>
                            <small>Đã đăng ký</small>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-users fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Đơn hàng chờ xử lý</h5>
                </div>
                <div class="card-body">
                    <h2 class="text-warning"><?php echo $pendingStats['pending_orders']; ?> đơn</h2>
                    <a href="index.php?controller=order&action=index" class="btn btn-primary">Xem chi tiết</a>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5>Sản phẩm sắp hết hàng</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <?php foreach($lowStock as $product): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <strong><?php echo $product['name']; ?></strong>
                                <span class="badge bg-danger">Còn <?php echo $product['quantity']; ?> cái</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Đơn hàng gần đây</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <?php foreach($recentOrders as $order): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>#<?php echo $order['id']; ?></strong> - <?php echo $order['fullname']; ?>
                                    <br>
                                    <small><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></small>
                                </div>
                                <div>
                                    <span class="badge bg-<?php 
                                        echo $order['status'] == 'pending' ? 'warning' : 
                                            ($order['status'] == 'delivered' ? 'success' : 'info'); 
                                    ?>">
                                        <?php echo $order['status']; ?>
                                    </span>
                                    <br>
                                    <strong><?php echo number_format($order['total_amount']); ?>đ</strong>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>