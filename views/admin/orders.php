<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <h2>Quản lý đơn hàng</h2>
    
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="table-responsive mt-4">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Số điện thoại</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo $order['fullname']; ?></td>
                    <td><?php echo $order['phone']; ?></td>
                    <td><?php echo number_format($order['total_amount']); ?>đ</td>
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
                        <span class="badge bg-<?php echo $status_badge[$order['status']]; ?>">
                            <?php echo $status_text[$order['status']]; ?>
                        </span>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></td>
                    <td>
                        <a href="index.php?controller=order&action=detail&id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <!-- Chỉ Admin mới thấy nút Xóa -->
                        <a href="index.php?controller=order&action=delete&id=<?php echo $order['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa đơn hàng?')">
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

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>