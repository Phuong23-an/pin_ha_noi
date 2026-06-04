<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <div class="card border-0 shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-users me-2"></i>Quản lý khách hàng</h5>
            
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <!-- Chỉ Admin mới thấy nút Thêm -->
            <button class="btn btn-primary btn-submit-order w-auto" data-bs-toggle="modal" data-bs-target="#addCustomerModal" style="margin-top: 0; padding: 10px 24px;">
                <i class="fas fa-user-plus me-1"></i> Thêm khách hàng mới
            </button>
            <?php endif; ?>
        </div>
        <div class="card-body p-4">
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success mb-3"><i class="fas fa-check-circle me-1"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger mb-3"><i class="fas fa-exclamation-triangle me-1"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <!-- Form tìm kiếm -->
            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <form method="GET" action="index.php">
                        <input type="hidden" name="controller" value="customer">
                        <input type="hidden" name="action" value="search">
                        <div class="input-group">
                            <input type="text" name="keyword" class="form-control" placeholder="Tìm kiếm theo tên hoặc số điện thoại..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>" style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                            <button class="btn btn-primary px-3 fw-bold btn-submit-order w-auto" type="submit" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; margin-top: 0; padding: 0 16px;">
                                <i class="fas fa-search"></i> Tìm kiếm
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-2">
                    <a href="index.php?controller=customer&action=index" class="btn btn-update-cart text-decoration-none d-inline-flex align-items-center justify-content-center h-100 py-2">
                        <i class="fas fa-sync-alt me-1"></i> Làm mới
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Họ tên</th>
                            <th>Số điện thoại</th>
                            <th>Email</th>
                            <th>Địa chỉ</th>
                            <th>Ngày đăng ký</th>
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                            <th style="width: 130px;">Thao tác</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($customers) > 0): ?>
                            <?php foreach($customers as $customer): ?>
                            <tr>
                                <td><strong class="text-muted">#<?php echo $customer['id']; ?></strong></td>
                                <td><strong class="text-primary-dark"><?php echo htmlspecialchars($customer['fullname']); ?></strong></td>
                                <td><strong class="text-secondary"><?php echo htmlspecialchars($customer['phone']); ?></strong></td>
                                <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                <td><small class="text-muted"><?php echo htmlspecialchars($customer['address']); ?></small></td>
                                <td><?php echo date('d/m/Y', strtotime($customer['created_at'])); ?></td>
                                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                <td>
                                    <a href="index.php?controller=customer&action=edit&id=<?php echo $customer['id']; ?>" class="btn btn-sm btn-outline-warning me-1" style="border-radius: 8px;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="index.php?controller=customer&action=delete&id=<?php echo $customer['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng này?')" style="border-radius: 8px;">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr class="text-center py-5">
                                <td colspan="<?php echo (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') ? '7' : '6'; ?>" class="text-muted py-4">
                                    <i class="fas fa-info-circle fa-2x mb-2 d-block"></i> Không tìm thấy khách hàng nào phù hợp
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal thêm khách hàng - Chỉ hiển thị với Admin -->
<?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden; box-shadow: 0 15px 50px rgba(0,0,0,0.15);">
            <form action="index.php?controller=customer&action=create" method="POST">
                <div class="modal-header py-3 bg-light border-bottom">
                    <h5 class="modal-title fw-bold text-primary-dark"><i class="fas fa-user-plus me-1"></i> Thêm khách hàng mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Họ tên *</label>
                        <input type="text" name="fullname" class="form-control" placeholder="Nhập tên khách hàng" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Số điện thoại *</label>
                        <input type="text" name="phone" class="form-control" placeholder="Nhập số điện thoại" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Nhập địa chỉ email (tùy chọn)">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Địa chỉ</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Nhập địa chỉ của khách hàng..."></textarea>
                    </div>
                </div>
                <div class="modal-footer py-3 bg-light border-top">
                    <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal" style="border-radius: 10px;">Đóng</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold btn-submit-order w-auto m-0" style="margin-top: 0; padding: 12px 24px;">Thêm khách hàng</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>