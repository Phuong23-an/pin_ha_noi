<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <div class="card border-0 shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-edit me-2"></i>Chỉnh sửa sản phẩm</h5>
            <a href="index.php?controller=product&action=index" class="btn btn-sm btn-outline-secondary fw-bold" style="border-radius: 8px;">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
        <div class="card-body p-4">
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger mb-4"><i class="fas fa-exclamation-triangle me-1"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tên sản phẩm *</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Loại pin *</label>
                        <input type="text" name="type" class="form-control" value="<?php echo htmlspecialchars($product['type']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Giá bán (VNĐ) *</label>
                        <input type="number" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Số lượng tồn kho *</label>
                        <input type="number" name="quantity" class="form-control" value="<?php echo $product['quantity']; ?>" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Mô tả sản phẩm</label>
                        <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
                    <div class="col-12 mb-4">
                        <label class="form-label fw-bold">Hình ảnh sản phẩm</label><br>
                        <?php if(!empty($product['image'])): ?>
                            <div class="mb-3 p-2 border rounded-3 bg-light d-inline-block">
                                <img src="/pin_ha_noi/<?php echo $product['image']; ?>" width="120" style="border-radius: 6px; object-fit: contain;">
                                <p class="mb-0 text-center text-muted small mt-1">Ảnh hiện tại</p>
                            </div>
                            <br>
                        <?php else: ?>
                            <div class="mb-3 p-3 bg-light rounded text-muted small d-inline-block"><i class="fas fa-image me-1"></i>Chưa có ảnh</div>
                            <br>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                        <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Để trống nếu không muốn thay đổi ảnh. Hỗ trợ: JPG, PNG, GIF, WEBP (tối đa 2MB)</small>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-submit-order w-auto px-4 py-2.5">
                    <i class="fas fa-save me-1"></i> Cập nhật sản phẩm
                </button>
            </form>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>