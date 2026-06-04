<?php
require_once __DIR__ . '/../layouts/client_header.php';
require_once __DIR__ . '/../../models/Product.php';

$productModel = new Product();
$search = isset($_GET['search']) ? $_GET['search'] : '';

if($search) {
    $all_products = $productModel->search($search, 1, 1000);
    $total = count($all_products);
} else {
    $all_products = $productModel->getAll(1, 1000);
    $total = $productModel->getTotal();
}

// Chỉ hiển thị tối đa 4 sản phẩm ở trang chủ
$products = array_slice($all_products, 0, 4);
?>

<div class="main-content">
    <!-- Hero Banner -->
    <div class="hero-banner">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <span class="hero-badge">Ưu đãi tháng 12</span>
                <h1 class="hero-title">Năng lượng sạch - Giảm 20% cho pin sạc</h1>
                <p class="hero-subtitle">
                    Sử dụng pin sạc thông minh để bảo vệ môi trường và tối ưu hóa chi phí cho mọi thiết bị điện tử trong gia đình bạn.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#featured-products" class="hero-btn-primary">Mua ngay</a>
                    <a href="#" class="hero-btn-secondary">Xem công nghệ</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-image-container">
                    <img src="/pin_ha_noi/assets/images/battery_banner.png" alt="Rechargeable Batteries Banner" class="hero-image">
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show alert-auto-hide shadow-sm mb-4">
            <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show alert-auto-hide shadow-sm mb-4">
            <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if($search): ?>
        <div class="alert alert-info py-2 shadow-sm mb-4">
            Kết quả tìm kiếm: <strong><?php echo htmlspecialchars($search); ?></strong> (<?php echo $total; ?> sản phẩm)
            <a href="/pin_ha_noi/index.php" class="float-end text-decoration-none fw-bold">Xem tất cả</a>
        </div>
    <?php endif; ?>

    <!-- Section Heading -->
    <div class="section-header-custom" id="featured-products">
        <h2 class="section-title-custom">Sản phẩm nổi bật</h2>
        <a href="#" class="view-all-link" data-bs-toggle="modal" data-bs-target="#allProductsModal">Xem tất cả <i class="fas fa-arrow-right"></i></a>
    </div>

    <!-- Product Grid -->
    <div class="row g-4 mb-5">
        <?php if(count($products) > 0): ?>
            <?php foreach($products as $product): 
                // Xác định nếu sản phẩm là Best Seller để áp dụng styling nổi bật
                $isBestSeller = (strpos(strtolower($product['name']), 'combo') !== false || strpos(strtolower($product['name']), 'smart') !== false);
                $originalPrice = round($product['price'] * 1.25); // Giá gốc cao hơn 25% làm giá mồi
                $discountPercent = 20;
            ?>
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                <div class="product-card-custom" onclick="window.location.href='/pin_ha_noi/views/client/product_detail.php?id=<?php echo $product['id']; ?>'">

                    <div class="product-img-wrapper">
                        <?php if(!empty($product['image'])): ?>
                            <?php if(strpos($product['image'], 'data:image') === 0): ?>
                                <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php elseif(file_exists($_SERVER['DOCUMENT_ROOT'] . '/pin_ha_noi/' . $product['image'])): ?>
                                <img src="/pin_ha_noi/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php else: ?>
                                <img src="/pin_ha_noi/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="product-image-placeholder w-100"><i class="fas fa-battery-full fa-3x"></i></div>
                        <?php endif; ?>
                    </div>

                    <span class="product-category-tag"><?php echo htmlspecialchars($product['type']); ?></span>
                    <h3 class="product-title-custom"><?php echo htmlspecialchars($product['name']); ?></h3>

                    <div class="product-price-row">
                        <span class="price-sale"><?php echo number_format($product['price']); ?>đ</span>
                        <?php if($isBestSeller || $product['price'] >= 50000): ?>
                            <span class="price-original"><?php echo number_format($originalPrice); ?>đ</span>
                            <span class="price-discount-badge">-<?php echo $discountPercent; ?>%</span>
                        <?php endif; ?>
                    </div>

                    <!-- Chỉ số tồn kho -->
                    <div class="inventory-container">
                        <div class="inventory-text">
                            <i class="fas fa-boxes"></i>
                            <span>Còn lại: <?php echo $product['quantity']; ?> cái</span>
                        </div>
                        <div class="inventory-progress-bar">
                            <?php 
                                // Tạo thanh tiến trình tồn kho giả lập trực quan
                                $percentage = min(100, max(5, ($product['quantity'] / 10000) * 100));
                                if ($product['quantity'] <= 200) {
                                    $percentage = min(100, max(15, ($product['quantity'] / 200) * 100));
                                }
                            ?>
                            <div class="inventory-progress-fill <?php echo $product['quantity'] < 200 ? 'low-stock' : ''; ?>" style="width: <?php echo $percentage; ?>%;"></div>
                        </div>
                    </div>

                    <!-- Nút mua hàng / chọn số lượng -->
                    <?php if($product['quantity'] > 0): ?>
                    <form method="POST" action="/pin_ha_noi/add_to_cart.php" onclick="event.stopPropagation()">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <div class="buy-actions-wrapper">
                            <div class="quantity-control-custom">
                                <button type="button" class="qty-btn" onclick="changeQty(this, -1); event.stopPropagation();">-</button>
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>" class="qty-input-custom" onclick="event.stopPropagation();">
                                <button type="button" class="qty-btn" onclick="changeQty(this, 1); event.stopPropagation();">+</button>
                            </div>
                            <button type="submit" class="add-cart-btn-custom">
                                <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                            </button>
                        </div>
                    </form>
                    <?php else: ?>
                        <button class="add-cart-btn-custom w-100" disabled style="margin-top: auto;">Hết hàng</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted fs-5">Không tìm thấy sản phẩm nào phù hợp</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Dual Promo Banners -->
    <div class="row g-4 promo-section">
        <div class="col-lg-8">
            <div class="promo-panel-left">
                <h3 class="promo-title">Công nghệ Pin Lithium-ion</h3>
                <p class="promo-desc">
                    Khám phá sức mạnh từ những tế bào pin thế hệ mới với độ bền vượt trội và tính an toàn tuyệt đối cho thiết bị của bạn.
                </p>
                <a href="#" class="promo-btn-white">Tìm hiểu thêm</a>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="promo-panel-right">
                <div>
                    <h3 class="promo-title">Năng lượng bền bỉ</h3>
                    <p class="promo-desc">Dung lượng thực, hiệu suất cao suốt cả ngày dài.</p>
                </div>
                <a href="#" class="promo-arrow-btn"><i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Modal hiển thị tất cả sản phẩm -->
<div class="modal fade" id="allProductsModal" tabindex="-1" aria-labelledby="allProductsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content custom-modal-content">
            <div class="modal-header custom-modal-header">
                <h5 class="modal-title custom-modal-title" id="allProductsModalLabel">
                    <i class="fas fa-battery-full me-2"></i> Danh sách tất cả sản phẩm
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body custom-modal-body">
                <div class="row g-4">
                    <?php if(count($all_products) > 0): ?>
                        <?php foreach($all_products as $product): 
                            $isBestSeller = (strpos(strtolower($product['name']), 'combo') !== false || strpos(strtolower($product['name']), 'smart') !== false);
                            $originalPrice = round($product['price'] * 1.25);
                            $discountPercent = 20;
                        ?>
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                            <div class="product-card-custom" onclick="window.location.href='/pin_ha_noi/views/client/product_detail.php?id=<?php echo $product['id']; ?>'">
                                <div class="product-img-wrapper">
                                    <?php if(!empty($product['image'])): ?>
                                        <?php if(strpos($product['image'], 'data:image') === 0): ?>
                                            <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        <?php elseif(file_exists($_SERVER['DOCUMENT_ROOT'] . '/pin_ha_noi/' . $product['image'])): ?>
                                            <img src="/pin_ha_noi/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        <?php else: ?>
                                            <img src="/pin_ha_noi/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="product-image-placeholder w-100"><i class="fas fa-battery-full fa-3x"></i></div>
                                    <?php endif; ?>
                                </div>

                                <span class="product-category-tag"><?php echo htmlspecialchars($product['type']); ?></span>
                                <h3 class="product-title-custom"><?php echo htmlspecialchars($product['name']); ?></h3>

                                <div class="product-price-row">
                                    <span class="price-sale"><?php echo number_format($product['price']); ?>đ</span>
                                    <?php if($isBestSeller || $product['price'] >= 50000): ?>
                                        <span class="price-original"><?php echo number_format($originalPrice); ?>đ</span>
                                        <span class="price-discount-badge">-<?php echo $discountPercent; ?>%</span>
                                    <?php endif; ?>
                                </div>

                                <div class="inventory-container">
                                    <div class="inventory-text">
                                        <i class="fas fa-boxes"></i>
                                        <span>Còn lại: <?php echo $product['quantity']; ?> cái</span>
                                    </div>
                                    <div class="inventory-progress-bar">
                                        <?php 
                                            $percentage = min(100, max(5, ($product['quantity'] / 10000) * 100));
                                            if ($product['quantity'] <= 200) {
                                                $percentage = min(100, max(15, ($product['quantity'] / 200) * 100));
                                            }
                                        ?>
                                        <div class="inventory-progress-fill <?php echo $product['quantity'] < 200 ? 'low-stock' : ''; ?>" style="width: <?php echo $percentage; ?>%;"></div>
                                    </div>
                                </div>

                                <?php if($product['quantity'] > 0): ?>
                                <form method="POST" action="/pin_ha_noi/add_to_cart.php" onclick="event.stopPropagation()">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <div class="buy-actions-wrapper">
                                        <div class="quantity-control-custom">
                                            <button type="button" class="qty-btn" onclick="changeQty(this, -1); event.stopPropagation();">-</button>
                                            <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>" class="qty-input-custom" onclick="event.stopPropagation();">
                                            <button type="button" class="qty-btn" onclick="changeQty(this, 1); event.stopPropagation();">+</button>
                                        </div>
                                        <button type="submit" class="add-cart-btn-custom">
                                            <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                                        </button>
                                    </div>
                                </form>
                                <?php else: ?>
                                    <button class="add-cart-btn-custom w-100" disabled style="margin-top: auto;">Hết hàng</button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <p class="text-muted fs-5">Không có sản phẩm nào</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function changeQty(btn, change) {
    const container = btn.closest('.quantity-control-custom');
    const input = container.querySelector('.qty-input-custom');
    let val = parseInt(input.value) || 1;
    val += change;
    const min = parseInt(input.getAttribute('min')) || 1;
    const max = parseInt(input.getAttribute('max')) || 99999;
    if (val < min) val = min;
    if (val > max) val = max;
    input.value = val;
}
</script>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>