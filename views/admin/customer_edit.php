<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Sửa thông tin khách hàng</h2>
        <a href="index.php?controller=customer&action=index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form action="" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Họ tên</label>
                        <input type="text" name="fullname" class="form-control" value="<?php echo $customer['fullname']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo $customer['phone']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $customer['email']; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Địa chỉ</label>
                        <textarea name="address" class="form-control" rows="3"><?php echo $customer['address']; ?></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </form>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>