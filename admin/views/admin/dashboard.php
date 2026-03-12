<?php include 'views/layouts/admin_header.php'; ?>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-sm-6 col-lg-3 mb-3">
        <div class="card card-dashboard border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Tổng sản phẩm</div>
                        <h5 class="mb-0"><?php echo isset($stats['total_products']) ? $stats['total_products'] : '0'; ?></h5>
                    </div>
                    <i class="fas fa-box fa-2x text-primary opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3 mb-3">
        <div class="card card-dashboard border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Doanh thu</div>
                        <h5 class="mb-0"><?php echo isset($stats['total_revenue']) ? number_format((int)$stats['total_revenue'], 0, ',', '.') : '0'; ?>₫</h5>
                    </div>
                    <i class="fas fa-dollar-sign fa-2x text-success opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3 mb-3">
        <div class="card card-dashboard border-start border-4 border-warning h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Tổng đơn hàng</div>
                        <h5 class="mb-0"><?php echo isset($stats['total_orders']) ? $stats['total_orders'] : '0'; ?></h5>
                    </div>
                    <i class="fas fa-shopping-cart fa-2x text-warning opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3 mb-3">
        <div class="card card-dashboard border-start border-4 border-info h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Tổng khách hàng</div>
                        <h5 class="mb-0"><?php echo isset($stats['total_users']) ? $stats['total_users'] : '0'; ?></h5>
                    </div>
                    <i class="fas fa-users fa-2x text-info opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 font-weight-bold">Đơn hàng gần đây</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(isset($orders) && !empty($orders)): ?>
                        <?php foreach(array_slice($orders, 0, 5) as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['full_name'] ?? 'N/A'); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            <td class="fw-bold"><?php echo number_format($order['total_amount'], 0, ',', '.'); ?>₫</td>
                            <td>
                                <?php 
                                    $status = $order['status'] ?? 'pending';
                                    $statusClass = '';
                                    switch($status) {
                                        case 'pending': $statusClass = 'bg-warning text-dark'; break;
                                        case 'completed': $statusClass = 'bg-success'; break;
                                        case 'cancelled': $statusClass = 'bg-danger'; break;
                                        default: $statusClass = 'bg-secondary';
                                    }
                                ?>
                                <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst($status); ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Chưa có đơn hàng nào</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="text-center">
            <a href="index.php?page=admin&action=orders" class="btn btn-sm btn-outline-primary">Xem tất cả đơn hàng</a>
        </div>
    </div>
</div>

<!-- Recent Products -->
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 font-weight-bold">Sản phẩm gần đây</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Tồn kho</th>
                        <th>Danh mục</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(isset($products) && !empty($products)): ?>
                        <?php foreach(array_slice($products, 0, 5) as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td class="fw-bold"><?php echo number_format($product['price'], 0, ',', '.'); ?>₫</td>
                            <td><?php echo $product['stock_quantity']; ?></td>
                            <td><?php echo htmlspecialchars($product['category_name'] ?? '-'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">Chưa có sản phẩm nào</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="text-center">
            <a href="index.php?page=admin&action=products" class="btn btn-sm btn-outline-primary">Xem tất cả sản phẩm</a>
        </div>
    </div>
</div>

<?php include 'views/layouts/admin_footer.php'; ?>
