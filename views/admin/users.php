<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <div class="card border-0 shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-user-tie me-2"></i>Quản lý nhân viên</h5>
            <button class="btn btn-primary btn-submit-order w-auto" data-bs-toggle="modal" data-bs-target="#addUserModal" style="margin-top: 0; padding: 10px 24px;">
                <i class="fas fa-plus me-1"></i> Thêm nhân viên mới
            </button>
        </div>
        <div class="card-body p-0">
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success m-3"><i class="fas fa-check-circle me-1"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Tên đăng nhập</th>
                            <th>Họ tên</th>
                            <th>Vai trò</th>
                            <th>Ngày tạo</th>
                            <th style="width: 120px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                        <tr>
                            <td><strong class="text-muted">#<?php echo $user['id']; ?></strong></td>
                            <td><strong class="text-primary-dark"><?php echo htmlspecialchars($user['username']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                            <td>
                                <?php if($user['role'] == 'admin'): ?>
                                    <span class="badge bg-danger py-2 px-3"><i class="fas fa-shield-alt me-1"></i>Quản trị viên</span>
                                <?php else: ?>
                                    <span class="badge bg-info py-2 px-3"><i class="fas fa-user me-1"></i>Nhân viên</span>
                                <?php endif; ?>
                            </td>
                            <td><small class="text-muted"><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></small></td>
                            <td>
                                <?php if($user['id'] != 1): ?>
                                <a href="index.php?controller=user&action=delete&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản nhân viên này?')" style="border-radius: 8px;">
                                    <i class="fas fa-trash-alt me-1"></i> Xóa
                                </a>
                                <?php else: ?>
                                <span class="text-muted small">Mặc định</span>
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

<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden; box-shadow: 0 15px 50px rgba(0,0,0,0.15);">
            <form action="index.php?controller=user&action=create" method="POST">
                <div class="modal-header py-3 bg-light border-bottom">
                    <h5 class="modal-title fw-bold text-primary-dark"><i class="fas fa-plus-circle me-1"></i> Thêm nhân viên mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên đăng nhập *</label>
                        <input type="text" name="username" class="form-control" placeholder="Nhập email hoặc tên tài khoản" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mật khẩu *</label>
                        <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu truy cập" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Họ tên *</label>
                        <input type="text" name="fullname" class="form-control" placeholder="Nhập đầy đủ họ và tên" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Vai trò</label>
                        <select name="role" class="form-select">
                            <option value="staff">Nhân viên bán hàng</option>
                            <option value="admin">Quản trị viên</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer py-3 bg-light border-top">
                    <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal" style="border-radius: 10px;">Đóng</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold btn-submit-order w-auto m-0" style="margin-top: 0; padding: 12px 24px;">Tạo tài khoản</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>