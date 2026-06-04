<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <div class="card border-0 shadow-sm">
        <div class="card-header py-3">
            <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-shopping-cart me-2"></i>Quản lý danh sách đơn hàng</h5>
        </div>
        <div class="card-body p-0">
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success m-3"><i class="fas fa-check-circle me-1"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 100px;">Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Số điện thoại</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày đặt</th>
                            <th style="width: 130px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $order): ?>
                        <tr>
                            <td><strong class="text-primary-dark">#<?php echo $order['id']; ?></strong></td>
                            <td><strong class="text-secondary"><?php echo htmlspecialchars($order['fullname']); ?></strong></td>
                            <td><?php echo htmlspecialchars($order['phone']); ?></td>
                            <td class="fw-bold text-danger"><?php echo number_format($order['total_amount']); ?>đ</td>
                            <td>
                                <?php
                                $status_badge = [
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'shipped' => 'primary',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger'
                                ];
                                $status_text = [
                                    'pending' => 'Chờ xử lý',
                                    'processing' => 'Đang xử lý',
                                    'shipped' => 'Đang giao',
                                    'delivered' => 'Hoàn thành',
                                    'cancelled' => 'Đã hủy'
                                ];
                                ?>
                                <span class="badge bg-<?php echo $status_badge[$order['status']]; ?> py-2 px-3">
                                    <?php echo $status_text[$order['status']]; ?>
                                </span>
                            </td>
                            <td><small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></small></td>
                            <td>
                                <a href="index.php?controller=order&action=detail&id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary me-1" style="border-radius: 8px;">
                                    <i class="fas fa-eye"></i> Chi tiết
                                </a>
                                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                <a href="index.php?controller=order&action=delete&id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này?')" style="border-radius: 8px;">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>