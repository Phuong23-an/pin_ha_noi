<?php
require_once __DIR__ . '/../layouts/client_header.php';
require_once __DIR__ . '/../../models/Product.php';

$productModel = new Product();
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$search = isset($_GET['search']) ? $_GET['search'] : '';

if($page < 1) $page = 1;

if($search) {
    $products = $productModel->search($search, $page, $limit);
    $total = count($productModel->search($search, 1, 999999));
} else {
    $products = $productModel->getAll($page, $limit);
    $total = $productModel->getTotal();
}
$totalPages = ceil($total / $limit);

if($page > $totalPages && $totalPages > 0) {
    $page = $totalPages;
}
?>

<div class="main-content">
    <div class="content-full mt-3">
        <div class="text-center mb-4">
            <h1 class="display-5 fw-bold" style="color: #2c3e50;">Cửa hàng Pin Hà Nội</h1>
            <p class="lead text-muted" style="font-size: 16px;">Chuyên cung cấp các loại pin chính hãng chất lượng cao</p>
        </div>

        <div class="row search-box">
            <div class="col-md-6 mx-auto">
                <form method="GET" action="">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Tìm kiếm sản phẩm..." value="<?php echo htmlspecialchars($search); ?>" style="border-radius: 30px 0 0 30px;">
                        <button class="btn btn-primary search-btn" type="submit" style="border-radius: 0 30px 30px 0;">
                            <i class="fas fa-search"></i> Tìm kiếm
                        </button>
                    </div>
                </form>
            </div>
        </div>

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

        <?php if($search): ?>
            <div class="alert alert-info py-2">
                Kết quả tìm kiếm: <strong><?php echo htmlspecialchars($search); ?></strong> (<?php echo $total; ?> sản phẩm)
                <a href="/pin_ha_noi/index.php" class="float-end">Xem tất cả</a>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php if(count($products) > 0): ?>
                <?php foreach($products as $product): ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="product-card" onclick="window.location.href='/pin_ha_noi/views/client/product_detail.php?id=<?php echo $product['id']; ?>'">
                        <div class="text-center">
                            <?php if(!empty($product['image'])): ?>
                                <?php if(strpos($product['image'], 'data:image') === 0): ?>
                                    <img src="<?php echo $product['image']; ?>" class="img-fluid product-image" alt="<?php echo $product['name']; ?>">
                                <?php elseif(file_exists($_SERVER['DOCUMENT_ROOT'] . '/pin_ha_noi/' . $product['image'])): ?>
                                    <img src="/pin_ha_noi/<?php echo $product['image']; ?>" class="img-fluid product-image" alt="<?php echo $product['name']; ?>">
                                <?php else: ?>
                                    <div class="product-image-placeholder"><i class="fas fa-battery-full fa-3x text-secondary"></i></div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="product-image-placeholder"><i class="fas fa-battery-full fa-3x text-secondary"></i></div>
                            <?php endif; ?>
                        </div>
                        <h5 class="text-center mt-2"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="text-muted text-center small mb-1"><?php echo htmlspecialchars($product['type']); ?></p>
                        <p class="product-price text-center mb-1"><?php echo number_format($product['price']); ?>đ</p>
                        <p class="text-center mb-2 small">Còn lại: <?php echo $product['quantity']; ?> cái</p>
                        <?php if($product['quantity'] > 0): ?>
                        <form method="POST" action="/pin_ha_noi/add_to_cart.php" onclick="event.stopPropagation()">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <div class="d-flex gap-2">
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>" class="form-control" style="width: 60px; border-radius: 8px;" onclick="event.stopPropagation()">
                                <button type="submit" class="btn btn-add-cart" style="border-radius: 8px;" onclick="event.stopPropagation()">
                                    <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                                </button>
                            </div>
                        </form>
                        <?php else: ?>
                        <button class="btn btn-secondary w-100" disabled>Hết hàng</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">Không có sản phẩm nào</div>
            <?php endif; ?>
        </div>

        <?php if($totalPages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php if($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page-1; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?>">
                        <i class="fas fa-chevron-left"></i> Trước
                    </a>
                </li>
                <?php endif; ?>
                
                <?php
                $start = max(1, $page - 2);
                $end = min($totalPages, $page + 2);
                for($i = $start; $i <= $end; $i++):
                ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
                <?php endfor; ?>
                
                <?php if($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page+1; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?>">
                        Sau <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>