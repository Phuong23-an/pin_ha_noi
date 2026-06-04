<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <div class="card border-0 shadow-sm">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-box me-2"></i>Danh sách sản phẩm</h5>
            <button class="btn btn-primary btn-submit-order w-auto" data-bs-toggle="modal" data-bs-target="#addProductModal" style="margin-top: 0; padding: 10px 24px;">
                <i class="fas fa-plus me-1"></i> Thêm sản phẩm mới
            </button>
        </div>
        <div class="card-body p-0">
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success m-3"><i class="fas fa-check-circle me-1"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger m-3"><i class="fas fa-exclamation-triangle me-1"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th style="width: 100px;">Hình ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Phân loại</th>
                            <th>Đơn giá</th>
                            <th>Tồn kho</th>
                            <th style="width: 150px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $product): ?>
                        <tr>
                            <td><strong class="text-muted">#<?php echo $product['id']; ?></strong></td>
                            <td>
                                <?php if(!empty($product['image']) && strpos($product['image'], 'data:image') === 0): ?>
                                    <img src="<?php echo $product['image']; ?>" width="55" height="55" style="object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);">
                                <?php elseif(!empty($product['image'])): ?>
                                    <img src="/pin_ha_noi/<?php echo $product['image']; ?>" width="55" height="55" style="object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; border: 1px solid var(--border-color);">
                                        <i class="fas fa-battery-full text-secondary"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong class="text-primary-dark"><?php echo htmlspecialchars($product['name']); ?></strong></td>
                            <td><span class="badge bg-light text-dark border px-2 py-1.5"><?php echo htmlspecialchars($product['type']); ?></span></td>
                            <td class="fw-bold text-danger"><?php echo number_format($product['price']); ?>đ</td>
                            <td>
                                <?php if ($product['quantity'] <= 5): ?>
                                    <span class="badge bg-danger rounded-pill px-2.5 py-1.5">Chỉ còn <?php echo $product['quantity']; ?></span>
                                <?php else: ?>
                                    <span class="fw-bold text-secondary"><?php echo $product['quantity']; ?></span> cái
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?controller=product&action=edit&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-warning me-1" style="border-radius: 8px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="index.php?controller=product&action=delete&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')" style="border-radius: 8px;">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Phân trang -->
            <?php if($totalPages > 1): ?>
            <div class="p-3 border-top">
                <nav>
                    <ul class="pagination justify-content-center mb-0">
                        <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?controller=product&action=index&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal thêm sản phẩm -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden; box-shadow: 0 15px 50px rgba(0,0,0,0.15);">
            <form action="index.php?controller=product&action=create" method="POST" enctype="multipart/form-data">
                <div class="modal-header py-3 bg-light border-bottom">
                    <h5 class="modal-title fw-bold text-primary-dark"><i class="fas fa-plus-circle me-1"></i> Thêm sản phẩm mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tên sản phẩm *</label>
                            <input type="text" name="name" class="form-control" placeholder="Nhập tên sản phẩm" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Loại pin *</label>
                            <input type="text" name="type" class="form-control" placeholder="Nhập phân loại pin (ví dụ: Pin sạc)" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Giá bán (VNĐ) *</label>
                            <input type="number" name="price" class="form-control" placeholder="Nhập đơn giá sản phẩm" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Số lượng tồn kho *</label>
                            <input type="number" name="quantity" class="form-control" placeholder="Nhập số lượng ban đầu" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold">Mô tả sản phẩm</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Nhập mô tả sản phẩm chi tiết..."></textarea>
                        </div>
                        <div class="col-12 mb-2">
                            <label class="form-label fw-bold">Hình ảnh sản phẩm</label>
                            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                            <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Hỗ trợ các định dạng: JPG, PNG, GIF, WEBP (tối đa 2MB)</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-3 bg-light border-top">
                    <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal" style="border-radius: 10px;">Đóng</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold btn-submit-order w-auto m-0" style="margin-top: 0; padding: 12px 24px;">Thêm mới sản phẩm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>