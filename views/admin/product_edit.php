<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Sửa sản phẩm</h2>
        <a href="index.php?controller=product&action=index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $product['name']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Loại pin</label>
                        <input type="text" name="type" class="form-control" value="<?php echo $product['type']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Giá (VNĐ)</label>
                        <input type="number" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Số lượng tồn</label>
                        <input type="number" name="quantity" class="form-control" value="<?php echo $product['quantity']; ?>" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label>Mô tả</label>
                        <textarea name="description" class="form-control" rows="3"><?php echo $product['description']; ?></textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <label>Hình ảnh hiện tại</label><br>
                        <?php if(!empty($product['image']) && strpos($product['image'], 'data:image') === 0): ?>
                            <img src="<?php echo $product['image']; ?>" width="150" class="mb-2" style="border-radius: 5px;">
                            <br>
                        <?php else: ?>
                            <p class="text-muted">Chưa có ảnh</p>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                        <small class="text-muted">Để trống nếu không muốn thay đổi ảnh. Hỗ trợ: JPG, PNG, GIF, WEBP (tối đa 2MB)</small>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </form>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>