<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary-dark mb-0"><i class="fas fa-chart-line me-2"></i>Thống kê doanh thu</h2>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="card-stats-premium bg-rev">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="text-white-50 fw-bold text-uppercase small mb-1">Tổng doanh thu</h6>
                            <h2 class="fw-bold mb-1" style="font-size: 1.8rem;"><?php echo number_format(array_sum(array_column($revenue, 'revenue'))); ?>đ</h2>
                            <small class="text-white-50">(Tiền hàng, không gồm ship)</small>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-coins fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card-stats-premium bg-ord">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h6 class="text-white-50 fw-bold text-uppercase small mb-1">Tổng đơn hàng</h6>
                            <h2 class="fw-bold mb-1" style="font-size: 1.8rem;"><?php echo array_sum(array_column($revenue, 'total_orders')); ?></h2>
                            <small class="text-white-50">Đã bán hoàn tất</small>
                        </div>
                        <div class="col-4 text-end">
                            <i class="fas fa-shopping-bag fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-chart-bar me-1"></i> Biểu đồ thống kê</h5>
                <div class="btn-group mt-2">
                    <a href="index.php?controller=order&action=revenue&period=day" class="btn btn-sm btn-outline-primary fw-bold <?php echo $period == 'day' ? 'active' : ''; ?>">Theo ngày</a>
                    <a href="index.php?controller=order&action=revenue&period=month" class="btn btn-sm btn-outline-primary fw-bold <?php echo $period == 'month' ? 'active' : ''; ?>">Theo tháng</a>
                    <a href="index.php?controller=order&action=revenue&period=year" class="btn btn-sm btn-outline-primary fw-bold <?php echo $period == 'year' ? 'active' : ''; ?>">Theo năm</a>
                </div>
            </div>
            <form class="row g-2 align-items-end mt-3" method="GET" action="index.php">
                <input type="hidden" name="controller" value="order">
                <input type="hidden" name="action" value="revenue">
                <input type="hidden" name="period" value="<?php echo htmlspecialchars($period); ?>">
                <div class="col-auto">
                    <label class="form-label mb-1 small fw-bold">Từ ngày</label>
                    <input type="date" class="form-control py-2" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
                </div>
                <div class="col-auto">
                    <label class="form-label mb-1 small fw-bold">Đến ngày</label>
                    <input type="date" class="form-control py-2" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary px-4 fw-bold btn-submit-order w-auto" style="margin-top: 0; padding: 10px 24px;">Lọc báo cáo</button>
                </div>
            </form>
        </div>
        <div class="card-body">
            <?php if(count($revenue) > 0): ?>
                <div style="max-width: 600px; margin: 0 auto;">
                    <canvas id="revenueChart" height="250"></canvas>
                </div>
            <?php else: ?>
                <div class="p-4 text-center text-muted">
                    <i class="fas fa-chart-bar fa-3x mb-2 d-block"></i>
                    <p class="mb-0">Chưa có dữ liệu doanh thu tương ứng.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if(count($revenue) > 0): ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header py-3">
            <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-file-invoice-dollar me-2"></i>Báo cáo doanh thu <?php echo $period == 'day' ? 'theo ngày' : ($period == 'month' ? 'theo tháng' : 'theo năm'); ?></h5>
            <?php if($start_date && $end_date): ?>
                <small class="text-muted">Từ <?php echo date('d/m/Y', strtotime($start_date)); ?> đến <?php echo date('d/m/Y', strtotime($end_date)); ?></small>
            <?php endif; ?>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th><?php echo $period == 'day' ? 'Ngày' : ($period == 'month' ? 'Tháng' : 'Năm'); ?></th>
                            <th>Doanh thu sản phẩm</th>
                            <th>Số lượng đơn hàng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($revenue as $item): ?>
                        <tr>
                            <td><strong>
                                <?php
                                if($period == 'day') {
                                    echo date('d/m/Y', strtotime($item['period']));
                                } elseif($period == 'month') {
                                    echo date('m/Y', strtotime($item['period'] . '-01'));
                                } else {
                                    echo $item['period'];
                                }
                                ?>
                            </strong></td>
                            <td class="fw-bold text-danger"><?php echo number_format($item['revenue']); ?>đ</td>
                            <td><span class="badge bg-light text-dark border"><?php echo $item['total_orders']; ?> đơn</span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header py-3">
            <h5 class="mb-0 fw-bold text-primary-dark"><i class="fas fa-award text-warning me-2"></i>Sản phẩm bán chạy nhất</h5>
        </div>
        <div class="card-body p-0">
            <?php if(count($bestSellers) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Phân loại</th>
                            <th class="text-center">Số lượng bán</th>
                            <th class="text-end">Tổng doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bestSellers as $item): ?>
                        <tr>
                            <td><strong class="text-primary-dark"><?php echo htmlspecialchars($item['name']); ?></strong></td>
                            <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($item['type']); ?></span></td>
                            <td class="text-center fw-bold text-secondary"><?php echo $item['total_sold']; ?> cái</td>
                            <td class="text-end fw-bold text-danger"><?php echo number_format($item['revenue']); ?>đ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="p-5 text-center text-muted">
                    <i class="fas fa-info-circle fa-2x mb-2 d-block"></i> Chưa có dữ liệu sản phẩm bán chạy
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

<?php if(count($revenue) > 0): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var labels = <?php echo json_encode(array_reverse(array_column($revenue, 'period'))); ?>;
        var data = <?php echo json_encode(array_reverse(array_column($revenue, 'revenue'))); ?>;
        
        var ctx = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: data,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: { size: 11 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.raw.toLocaleString('vi-VN') + 'đ';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('vi-VN') + 'đ';
                            },
                            font: { size: 10 }
                        }
                    },
                    x: {
                        ticks: {
                            font: { size: 10 },
                            rotation: 0,
                            autoSkip: true
                        }
                    }
                }
            }
        });
    });
</script>
<?php endif; ?>

<?php include dirname(__DIR__) . '/layouts/admin_footer.php'; ?>