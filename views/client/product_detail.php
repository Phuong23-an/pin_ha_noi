<?php
require_once __DIR__ . '/../layouts/client_header.php';
require_once __DIR__ . '/../../models/Product.php';

$productModel = new Product();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $productModel->getById($id);

if(!$product) {
    header("Location: /pin_ha_noi/index.php");
    exit();
}

$related_products = [];
$all_products = $productModel->getAll(1, 100);
foreach($all_products as $p) {
    if($p['id'] != $id && $p['type'] == $product['type']) {
        $related_products[] = $p;
        if(count($related_products) >= 4) break;
    }
}
?>

<div class="main-content">
    <div class="content-full mt-3">
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show alert-auto-hide">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show alert-auto-hide">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Hình ảnh sản phẩm -->
            <div class="col-md-5 mb-4">
                <div class="card text-center p-4">
                    <?php if(!empty($product['image'])): ?>
                        <?php if(strpos($product['image'], 'data:image') === 0): ?>
                            <img src="<?php echo $product['image']; ?>" class="img-fluid" style="max-height: 400px; object-fit: contain;" alt="<?php echo $product['name']; ?>">
                        <?php elseif(file_exists($_SERVER['DOCUMENT_ROOT'] . '/pin_ha_noi/' . $product['image'])): ?>
                            <img src="/pin_ha_noi/<?php echo $product['image']; ?>" class="img-fluid" style="max-height: 400px; object-fit: contain;" alt="<?php echo $product['name']; ?>">
                        <?php else: ?>
                            <div class="text-center py-5"><i class="fas fa-battery-full fa-5x text-secondary"></i></div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="text-center py-5"><i class="fas fa-battery-full fa-5x text-secondary"></i></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Thông tin sản phẩm -->
            <div class="col-md-7 mb-4">
                <div class="card p-4">
                    <h1 class="mb-3 fw-bold text-primary-dark"><?php echo htmlspecialchars($product['name']); ?></h1>
                    <p class="text-muted mb-3"><i class="fas fa-tag"></i> Phân loại: <strong><?php echo htmlspecialchars($product['type']); ?></strong></p>
                    
                    <div class="mb-3">
                        <span class="detail-product-price"><?php echo number_format($product['price']); ?>đ</span>
                    </div>
                    
                    <div class="mb-3">
                        <span class="badge bg-<?php echo $product['quantity'] > 0 ? 'success' : 'danger'; ?> py-2 px-3 fs-6">
                            <?php if($product['quantity'] > 0): ?>
                                <i class="fas fa-check-circle"></i> Còn hàng (<?php echo $product['quantity']; ?> cái)
                            <?php else: ?>
                                <i class="fas fa-times-circle"></i> Hết hàng
                            <?php endif; ?>
                        </span>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">Mô tả sản phẩm:</h6>
                        <p class="text-muted" style="line-height: 1.6;"><?php echo nl2br(htmlspecialchars($product['description'] ?: 'Chưa có mô tả cho sản phẩm này.')); ?></p>
                    </div>
                    
                    <?php if($product['quantity'] > 0): ?>
                    <div class="row g-3 align-items-center mb-4">
                        <div class="col-auto">
                            <label class="form-label fw-bold mb-0">Số lượng:</label>
                        </div>
                        <div class="col-auto">
                            <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>" class="quantity-input form-control">
                        </div>
                        <div class="col-auto">
                            <span class="text-muted">cái</span>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3">
                        <button onclick="addToCartAjax(<?php echo $product['id']; ?>)" class="btn-add-cart-detail btn">
                            <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                        </button>
                        <button onclick="buyNowDirect(<?php echo $product['id']; ?>)" class="btn-buy-now-detail btn">
                            <i class="fas fa-bolt"></i> Mua ngay
                        </button>
                    </div>
                    <?php else: ?>
                    <button class="btn btn-secondary w-100 py-3" disabled>Hết hàng</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if(count($related_products) > 0): ?>
        <div class="mt-5">
            <h4 class="mb-4 fw-bold">Sản phẩm liên quan</h4>
            <div class="row g-4">
                <?php foreach($related_products as $rel): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="product-card-custom" onclick="window.location.href='/pin_ha_noi/views/client/product_detail.php?id=<?php echo $rel['id']; ?>'">
                        <div class="product-img-wrapper">
                            <?php if(!empty($rel['image'])): ?>
                                <?php if(strpos($rel['image'], 'data:image') === 0): ?>
                                    <img src="<?php echo $rel['image']; ?>" alt="<?php echo htmlspecialchars($rel['name']); ?>">
                                <?php else: ?>
                                    <img src="/pin_ha_noi/<?php echo $rel['image']; ?>" alt="<?php echo htmlspecialchars($rel['name']); ?>">
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="product-image-placeholder w-100"><i class="fas fa-battery-full fa-3x"></i></div>
                            <?php endif; ?>
                        </div>
                        <span class="product-category-tag"><?php echo htmlspecialchars($rel['type']); ?></span>
                        <h3 class="product-title-custom"><?php echo htmlspecialchars($rel['name']); ?></h3>
                        <div class="product-price-row">
                            <span class="price-sale"><?php echo number_format($rel['price']); ?>đ</span>
                        </div>
                        <div class="inventory-text mt-2 small text-muted">
                            <i class="fas fa-boxes"></i>
                            <span>Còn lại: <?php echo $rel['quantity']; ?> cái</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>