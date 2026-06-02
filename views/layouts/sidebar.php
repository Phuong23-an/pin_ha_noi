<div class="col-md-2 p-0 sidebar">
    <div class="text-center p-3">
        <h4 class="text-white">Pin Hà Nội</h4>
        <p class="text-white-50">Admin Panel</p>
        <?php if(isset($_SESSION['role'])): ?>
            <span class="badge bg-light text-dark">
                <?php echo $_SESSION['role'] == 'admin' ? 'Quản trị viên' : 'Nhân viên'; ?>
            </span>
        <?php endif; ?>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="index.php?controller=dashboard&action=index">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a class="nav-link" href="index.php?controller=order&action=index">
            <i class="fas fa-shopping-cart"></i> Quản lý đơn hàng
        </a>
        
        <!-- Quản lý khách hàng - Cả Admin và Staff đều xem được -->
        <a class="nav-link" href="index.php?controller=customer&action=index">
            <i class="fas fa-users"></i> Quản lý khách hàng
        </a>
        
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <!-- Chỉ Admin mới thấy các mục này -->
            <a class="nav-link" href="index.php?controller=product&action=index">
                <i class="fas fa-box"></i> Quản lý sản phẩm
            </a>
            <a class="nav-link" href="index.php?controller=order&action=revenue">
                <i class="fas fa-chart-line"></i> Thống kê doanh thu
            </a>
            <a class="nav-link" href="index.php?controller=user&action=index">
                <i class="fas fa-user-md"></i> Quản lý nhân viên
            </a>
        <?php endif; ?>
        
        <a class="nav-link" href="logout.php">
            <i class="fas fa-sign-out-alt"></i> Đăng xuất
        </a>
    </nav>
</div>