<?php include dirname(__DIR__) . '/layouts/admin_header.php'; ?>
<?php include dirname(__DIR__) . '/layouts/admin_sidebar.php'; ?>

<div class="col-md-10 main-content">
    <h2>Thống kê doanh thu</h2>
    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Tổng doanh thu</h5>
                    <h2><?php echo number_format(array_sum(array_column($revenue, 'revenue'))); ?>đ</h2>
                    <small>(Chỉ tính tiền sản phẩm, không bao gồm phí ship)</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Tổng đơn hàng</h5>
                    <h2><?php echo array_sum(array_column($revenue, 'total_orders')); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h5>Biểu đồ doanh thu</h5>
                <div class="btn-group mt-2">
                    <a href="index.php?controller=order&action=revenue&period=day" class="btn btn-sm btn-outline-primary <?php echo $period == 'day' ? 'active' : ''; ?>">Theo ngày</a>
                    <a href="index.php?controller=order&action=revenue&period=month" class="btn btn-sm btn-outline-primary <?php echo $period == 'month' ? 'active' : ''; ?>">Theo tháng</a>
                    <a href="index.php?controller=order&action=revenue&period=year" class="btn btn-sm btn-outline-primary <?php echo $period == 'year' ? 'active' : ''; ?>">Theo năm</a>
                </div>
            </div>
            <form class="row g-2 align-items-end mt-3" method="GET" action="index.php">
                <input type="hidden" name="controller" value="order">
                <input type="hidden" name="action" value="revenue">
                <input type="hidden" name="period" value="<?php echo htmlspecialchars($period); ?>">
                <div class="col-auto">
                    <label class="form-label mb-1">Từ ngày</label>
                    <input type="date" class="form-control" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
                </div>
                <div class="col-auto">
                    <label class="form-label mb-1">Đến ngày</label>
                    <input type="date" class="form-control" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Lọc</button>
                </div>
            </form>
        </div>
        <div class="card-body">
            <?php if(count($revenue) > 0): ?>
                <!-- THU NHỎ BIỂU ĐỒ: thêm style max-width và margin auto -->
                <div style="max-width: 600px; margin: 0 auto;">
                    <canvas id="revenueChart" height="250"></canvas>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-chart-bar fa-2x mb-2"></i>
                    <p>Chưa có dữ liệu doanh thu. Hãy tạo đơn hàng và cập nhật trạng thái thành "Hoàn thành" để xem thống kê.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if(count($revenue) > 0): ?>
    <div class="card mt-4">
        <div class="card-header">
            <h5>Báo cáo doanh thu <?php echo $period == 'day' ? 'theo ngày' : ($period == 'month' ? 'theo tháng' : 'theo năm'); ?></h5>
            <?php if($start_date && $end_date): ?>
                <small class="text-muted">Từ <?php echo date('d/m/Y', strtotime($start_date)); ?> đến <?php echo date('d/m/Y', strtotime($end_date)); ?></small>
            <?php endif; ?>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th><?php echo $period == 'day' ? 'Ngày' : ($period == 'month' ? 'Tháng' : 'Năm'); ?></th>
                            <th>Doanh thu</th>
                            <th>Tổng đơn</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($revenue as $item): ?>
                        <tr>
                            <td>
                                <?php
                                if($period == 'day') {
                                    echo date('d/m/Y', strtotime($item['period']));
                                } elseif($period == 'month') {
                                    echo date('m/Y', strtotime($item['period'] . '-01'));
                                } else {
                                    echo $item['period'];
                                }
                                ?>
                            </td>
                            <td><?php echo number_format($item['revenue']); ?>đ</td>
                            <td><?php echo $item['total_orders']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="card mt-4">
        <div class="card-header">
            <h5>Sản phẩm bán chạy</h5>
        </div>
        <div class="card-body">
            <?php if(count($bestSellers) > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Loại</th>
                        <th>Số lượng bán</th>
                        <th>Doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bestSellers as $item): ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td><?php echo $item['type']; ?></td>
                        <td><?php echo $item['total_sold']; ?></td>
                        <td><?php echo number_format($item['revenue']); ?>đ</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <div class="alert alert-info text-center">Chưa có dữ liệu sản phẩm bán chạy</div>
            <?php endif; ?>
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