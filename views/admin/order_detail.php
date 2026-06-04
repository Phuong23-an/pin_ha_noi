<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<<div class="col-md-10 main-content">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-file-invoice me-2"></i>Chi tiết đơn hàng #<?php echo isset($order['id']) ? $order['id'] : ''; ?></h5>
            <a href="index.php?controller=order&action=index" class="btn btn-sm btn-outline-secondary fw-bold" style="border-radius: 8px;">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
        <div class="card-body p-4">
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success mb-3"><i class="fas fa-check-circle me-1"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger mb-3"><i class="fas fa-exclamation-triangle me-1"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <h6 class="fw-bold text-primary-dark mb-3"><i class="fas fa-user-circle me-2"></i>Thông tin khách hàng</h6>
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td style="width: 140px;" class="text-muted">Họ tên:</td>
                                <td><strong class="text-primary-dark"><?php echo isset($order['fullname']) ? htmlspecialchars($order['fullname']) : ''; ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Số điện thoại:</td>
                                <td><strong><?php echo isset($order['phone']) ? htmlspecialchars($order['phone']) : ''; ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Địa chỉ:</td>
                                <td><?php echo isset($order['shipping_address']) ? htmlspecialchars($order['shipping_address']) : (isset($order['address']) ? htmlspecialchars($order['address']) : ''); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Ngày đặt:</td>
                                <td><?php echo isset($order['order_date']) ? date('d/m/Y H:i', strtotime($order['order_date'])) : ''; ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Phương thức:</td>
                                <td><span class="badge bg-light text-dark border"><?php echo isset($order['payment_method']) ? ($order['payment_method'] == 'COD' ? 'Thanh toán khi nhận hàng (COD)' : 'Chuyển khoản') : ''; ?></span></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <h6 class="fw-bold text-primary-dark mb-3"><i class="fas fa-cogs me-2"></i>Cập nhật trạng thái đơn hàng</h6>
                        <form action="index.php?controller=order&action=updateStatus" method="POST">
                            <input type="hidden" name="order_id" value="<?php echo isset($order['id']) ? $order['id'] : ''; ?>">
                            <div class="mb-3">
                                <label class="form-label text-muted">Trạng thái hiện tại:</label>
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
                                <span class="badge bg-<?php echo isset($order['status']) ? $status_class[$order['status']] : 'secondary'; ?> py-2 px-3 fs-6">
                                    <?php echo isset($order['status']) ? $status_text[$order['status']] : ''; ?>
                                </span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted">Chọn trạng thái mới:</label>
                                <select name="status" class="form-select">
                                    <option value="pending" <?php echo (isset($order['status']) && $order['status'] == 'pending') ? 'selected' : ''; ?>>Chờ xử lý</option>
                                    <option value="processing" <?php echo (isset($order['status']) && $order['status'] == 'processing') ? 'selected' : ''; ?>>Đang xử lý</option>
                                    <option value="shipped" <?php echo (isset($order['status']) && $order['status'] == 'shipped') ? 'selected' : ''; ?>>Đang giao</option>
                                    <option value="delivered" <?php echo (isset($order['status']) && $order['status'] == 'delivered') ? 'selected' : ''; ?>>Hoàn thành</option>
                                    <option value="cancelled" <?php echo (isset($order['status']) && $order['status'] == 'cancelled') ? 'selected' : ''; ?>>Đã hủy</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary px-4 fw-bold btn-submit-order w-auto mt-2">
                                <i class="fas fa-save me-1"></i> Cập nhật trạng thái
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold text-primary-dark mb-3 mt-5"><i class="fas fa-box-open me-2"></i>Chi tiết sản phẩm hàng</h6>
            <?php if(isset($details) && count($details) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 80px;" class="text-center">STT</th>
                            <th>Tên sản phẩm</th>
                            <th>Phân loại</th>
                            <th class="text-center">Số lượng</th>
                            <th class="text-end">Đơn giá</th>
                            <th class="text-end">Thành tiền</th>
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
                            <td><strong class="text-primary-dark"><?php echo isset($item['name']) ? htmlspecialchars($item['name']) : 'Không có tên'; ?></strong></td>
                            <td><span class="badge bg-light text-dark border"><?php echo isset($item['type']) ? htmlspecialchars($item['type']) : ''; ?></span></td>
                            <td class="text-center"><?php echo isset($item['quantity']) ? $item['quantity'] : 0; ?></td>
                            <td class="text-end"><?php echo isset($item['price']) ? number_format($item['price']) : 0; ?>đ</td>
                            <td class="text-end text-danger fw-bold"><?php echo number_format($thanh_tien); ?>đ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Bảng tổng kết chi tiết -->
            <div class="row mt-4">
                <div class="col-md-5 offset-md-7">
                    <div class="border rounded-3 p-3 bg-light">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tổng tiền hàng:</span>
                            <strong class="text-primary-dark"><?php echo number_format($subtotal); ?>đ</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Phí vận chuyển:</span>
                            <?php 
                            $shipping_fee = isset($order['total_amount']) ? $order['total_amount'] - $subtotal : 0;
                            if($shipping_fee > 0): 
                            ?>
                                <strong class="text-danger"><?php echo number_format($shipping_fee); ?>đ</strong>
                            <?php else: ?>
                                <strong class="text-success fw-bold">Miễn phí</strong>
                            <?php endif; ?>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <span class="fs-5 fw-bold text-primary-dark">Tổng cộng:</span>
                            <strong class="text-danger fs-4 fw-bold">
                                <?php echo isset($order['total_amount']) ? number_format($order['total_amount']) : 0; ?>đ
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php else: ?>
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle me-1"></i> Không có sản phẩm nào trong đơn hàng này!
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>