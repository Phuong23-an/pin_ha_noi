<?php
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'dashboard';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';
?>
<div class="col-md-2 p-0 sidebar-admin">
    <div class="text-center p-3 mb-3 border-bottom border-secondary">
        <h4 class="brand-title"><i class="fas fa-battery-full text-warning me-2"></i>Pin Hà Nội</h4>
        <p class="text-white-50 small mb-2">Hệ Thống Quản Trị</p>
        <?php if(isset($_SESSION['role'])): ?>
            <span class="badge bg-primary px-3 py-2">
                <i class="fas fa-shield-alt me-1"></i><?php echo $_SESSION['role'] == 'admin' ? 'Quản trị viên' : 'Nhân viên'; ?>
            </span>
        <?php endif; ?>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link <?php echo $controller === 'dashboard' ? 'active' : ''; ?>" href="index.php?controller=dashboard&action=index">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a class="nav-link <?php echo ($controller === 'order' && $action !== 'revenue') ? 'active' : ''; ?>" href="index.php?controller=order&action=index">
            <i class="fas fa-shopping-cart"></i> Đơn hàng
        </a>
        <a class="nav-link <?php echo $controller === 'customer' ? 'active' : ''; ?>" href="index.php?controller=customer&action=index">
            <i class="fas fa-users"></i> Khách hàng
        </a>
        
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <a class="nav-link <?php echo $controller === 'product' ? 'active' : ''; ?>" href="index.php?controller=product&action=index">
                <i class="fas fa-box"></i> Sản phẩm
            </a>
            <a class="nav-link <?php echo ($controller === 'order' && $action === 'revenue') ? 'active' : ''; ?>" href="index.php?controller=order&action=revenue">
                <i class="fas fa-chart-line"></i> Doanh thu
            </a>
            <a class="nav-link <?php echo $controller === 'user' ? 'active' : ''; ?>" href="index.php?controller=user&action=index">
                <i class="fas fa-user-tie"></i> Nhân viên
            </a>
        <?php endif; ?>
        
        <hr class="mx-3 text-secondary">
        <a class="nav-link text-danger" href="/pin_ha_noi/logout.php">
            <i class="fas fa-sign-out-alt"></i> Đăng xuất
        </a>
    </nav>
</div>