<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Chi tiết đơn hàng #<?php echo isset($order['id']) ? $order['id'] : ''; ?></h2>
        <a href="index.php?controller=order&action=index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Thông tin khách hàng</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 150px;">Họ tên:</th>
                            <td><?php echo isset($order['fullname']) ? $order['fullname'] : ''; ?></td>
                        </tr>
                        <tr>
                            <th>Số điện thoại:</th>
                            <td><?php echo isset($order['phone']) ? $order['phone'] : ''; ?></td>
                        </tr>
                        <tr>
                            <th>Địa chỉ:</th>
                            <td><?php echo isset($order['shipping_address']) ? $order['shipping_address'] : (isset($order['address']) ? $order['address'] : ''); ?></td>
                        </tr>
                        <tr>
                            <th>Ngày đặt:</th>
                            <td><?php echo isset($order['order_date']) ? date('d/m/Y H:i', strtotime($order['order_date'])) : ''; ?></td>
                        </tr>
                        <tr>
                            <th>Phương thức:</th>
                            <td><?php echo isset($order['payment_method']) ? ($order['payment_method'] == 'COD' ? 'Thanh toán khi nhận hàng' : 'Chuyển khoản') : ''; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Cập nhật trạng thái</h5>
                </div>
                <div class="card-body">
                    <form action="index.php?controller=order&action=updateStatus" method="POST">
                        <input type="hidden" name="order_id" value="<?php echo isset($order['id']) ? $order['id'] : ''; ?>">
                        <div class="mb-3">
                            <label>Trạng thái hiện tại:</label>
                            <?php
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
                            <span class="badge bg-<?php echo isset($order['status']) ? $status_class[$order['status']] : 'secondary'; ?> fs-6">
                                <?php echo isset($order['status']) ? $status_text[$order['status']] : ''; ?>
                            </span>
                        </div>
                        <div class="mb-3">
                            <label>Cập nhật trạng thái mới:</label>
                            <select name="status" class="form-control">
                                <option value="pending" <?php echo (isset($order['status']) && $order['status'] == 'pending') ? 'selected' : ''; ?>>Chờ xử lý</option>
                                <option value="processing" <?php echo (isset($order['status']) && $order['status'] == 'processing') ? 'selected' : ''; ?>>Đang xử lý</option>
                                <option value="shipped" <?php echo (isset($order['status']) && $order['status'] == 'shipped') ? 'selected' : ''; ?>>Đang giao</option>
                                <option value="delivered" <?php echo (isset($order['status']) && $order['status'] == 'delivered') ? 'selected' : ''; ?>>Hoàn thành</option>
                                <option value="cancelled" <?php echo (isset($order['status']) && $order['status'] == 'cancelled') ? 'selected' : ''; ?>>Đã hủy</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Chi tiết sản phẩm</h5>
        </div>
        <div class="card-body">
            <?php if(isset($details) && count($details) > 0): ?>
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>STT</th>
                        <th>Tên sản phẩm</th>
                        <th>Loại</th>
                        <th>Số lượng</th>
                        <th>Đơn giá</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $stt = 1; 
                    $subtotal = 0; // Tổng tiền hàng
                    foreach($details as $item): 
                        $thanh_tien = (isset($item['quantity']) ? $item['quantity'] : 0) * (isset($item['price']) ? $item['price'] : 0);
                        $subtotal += $thanh_tien;
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $stt++; ?></td>
                        <td><strong><?php echo isset($item['name']) ? $item['name'] : 'Không có tên'; ?></strong></td>
                        <td><?php echo isset($item['type']) ? $item['type'] : ''; ?></td>
                        <td class="text-center"><?php echo isset($item['quantity']) ? $item['quantity'] : 0; ?></td>
                        <td class="text-end"><?php echo isset($item['price']) ? number_format($item['price']) : 0; ?>đ</a></td>
                        <td class="text-end text-danger fw-bold"><?php echo number_format($thanh_tien); ?>đ</a></td>
                    </a></tr>
                    <?php endforeach; ?>
                </tbody>
            </a></table>
            
            <!-- Bảng tổng kết chi tiết -->
            <div class="row mt-4">
                <div class="col-md-6 offset-md-6">
                    <table class="table table-bordered">
                        <tr class="table-light">
                            <th style="width: 60%;">Tổng tiền hàng:</th>
                            <td class="text-end fw-bold"><?php echo number_format($subtotal); ?>đ</td>
                        </tr>
                        <tr class="table-light">
                            <th>Phí vận chuyển:</th>
                            <td class="text-end">
                                <?php 
                                // Giả sử phí ship = tổng đơn - tổng tiền hàng
                                $shipping_fee = isset($order['total_amount']) ? $order['total_amount'] - $subtotal : 0;
                                if($shipping_fee > 0): 
                                ?>
                                    <span class="text-danger fw-bold"><?php echo number_format($shipping_fee); ?>đ</span>
                                <?php else: ?>
                                    <span class="text-success fw-bold">Miễn phí</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr class="table-active">
                            <th class="fs-5">Tổng cộng:</th>
                            <td class="text-end text-danger fs-5 fw-bold">
                                <?php echo isset($order['total_amount']) ? number_format($order['total_amount']) : 0; ?>đ
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <?php else: ?>
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle"></i> Không có sản phẩm nào trong đơn hàng này!
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>