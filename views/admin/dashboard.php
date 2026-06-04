<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<<div class="col-md-10 main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary-dark mb-0"><i class="fas fa-chart-pie me-2"></i>Tổng quan hệ thống</h2>
        <span class="text-muted small fw-bold"><i class="fas fa-calendar-alt me-1"></i> Hôm nay: <?php echo date('d/m/Y'); ?></span>
    </div>
    
    <div class="row g-4 mt-1">
        <div class="col-md-3">
            <div class="card-stats-premium bg-prod">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="text-white-50 fw-bold text-uppercase small mb-1">Sản phẩm</h6>
                            <h3 class="fw-bold mb-1"><?php echo $productStats['total_products']; ?></h3>
                            <small class="text-white-50">Tồn kho: <?php echo number_format($productStats['total_stock']); ?></small>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-box fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stats-premium bg-rev">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="text-white-50 fw-bold text-uppercase small mb-1">Doanh thu</h6>
                            <h3 class="fw-bold mb-1" style="font-size: 1.45rem;"><?php echo number_format($orderStats['total_revenue']); ?>đ</h3>
                            <small class="text-white-50">Đơn đã hoàn thành</small>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-chart-line fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stats-premium bg-ord">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="text-white-50 fw-bold text-uppercase small mb-1">Đơn hàng</h6>
                            <h3 class="fw-bold mb-1"><?php echo $orderStats['total_orders']; ?></h3>
                            <small class="text-white-50">Đã hoàn thành</small>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-shopping-cart fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stats-premium bg-cust">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="text-white-50 fw-bold text-uppercase small mb-1">Khách hàng</h6>
                            <h3 class="fw-bold mb-1"><?php echo $customerStats['total_customers']; ?></h3>
                            <small class="text-white-50">Đăng ký mua sắm</small>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-users fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header py-3">
                    <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-exclamation-circle text-warning me-2"></i>Đơn hàng chờ xử lý</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h2 class="text-warning fw-bold mb-0"><?php echo $pendingStats['pending_orders']; ?> đơn hàng mới</h2>
                        <i class="fas fa-clock fa-2x text-warning-50"></i>
                    </div>
                    <p class="text-muted small">Cần xác nhận thông tin đơn hàng và chuyển giao cho vận chuyển.</p>
                    <a href="index.php?controller=order&action=index" class="btn btn-primary w-100 btn-submit-order mt-2">
                        <i class="fas fa-arrow-right"></i> Đến trang xử lý đơn hàng
                    </a>
                </div>
            </div>
            
            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-header py-3">
                    <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-battery-quarter text-danger me-2"></i>Sản phẩm sắp hết hàng</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php if (count($lowStock) > 0): ?>
                            <?php foreach($lowStock as $product): ?>
                            <div class="list-group-item py-3 px-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <strong class="text-primary-dark"><?php echo htmlspecialchars($product['name']); ?></strong>
                                    <br><small class="text-muted">Phân loại: <?php echo htmlspecialchars($product['type']); ?></small>
                                </div>
                                <span class="badge bg-danger rounded-pill px-3 py-2">Còn <?php echo $product['quantity']; ?> cái</span>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="p-4 text-center text-muted">
                                <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                                <p class="mb-0">Tồn kho ổn định, không có sản phẩm nào sắp hết.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header py-3">
                    <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-history me-2"></i>Đơn hàng gần đây</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php if (count($recentOrders) > 0): ?>
                            <?php foreach($recentOrders as $order): ?>
                            <div class="list-group-item py-3 px-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <strong class="text-primary-dark">#<?php echo $order['id']; ?></strong> - <?php echo htmlspecialchars($order['fullname']); ?>
                                    <br>
                                    <small class="text-muted"><i class="far fa-clock me-1"></i><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-<?php 
                                        echo $order['status'] == 'pending' ? 'warning' : 
                                            ($order['status'] == 'delivered' ? 'success' : 'info'); 
                                    ?> px-2.5 py-1.5 mb-1">
                                        <?php echo htmlspecialchars($order['status']); ?>
                                    </span>
                                    <br>
                                    <strong class="text-danger"><?php echo number_format($order['total_amount']); ?>đ</strong>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="p-5 text-center text-muted">
                                <i class="fas fa-shopping-bag fa-2x mb-2"></i>
                                <p class="mb-0">Hệ thống chưa ghi nhận đơn hàng nào gần đây.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>