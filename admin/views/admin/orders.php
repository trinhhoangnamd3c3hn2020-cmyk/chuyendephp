<?php include 'views/layouts/admin_header.php'; ?>

<!-- Orders Table -->
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Email</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if(isset($orders) && !empty($orders)): ?>
                <?php foreach($orders as $order): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo htmlspecialchars($order['full_name'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                    <td class="fw-bold"><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VNĐ</td>
                    <td>
                        <?php 
                            $status = $order['status'] ?? 'pending';
                            $statusClass = '';
                            $statusText = '';
                            switch($status) {
                                case 'pending': 
                                    $statusClass = 'bg-warning text-dark'; 
                                    $statusText = 'Chờ xử lý';
                                    break;
                                case 'processing': 
                                    $statusClass = 'bg-info text-white'; 
                                    $statusText = 'Đang xử lý';
                                    break;
                                case 'shipped': 
                                    $statusClass = 'bg-primary text-white'; 
                                    $statusText = 'Đã gửi';
                                    break;
                                case 'delivered': 
                                    $statusClass = 'bg-success'; 
                                    $statusText = 'Đã giao';
                                    break;
                                case 'cancelled': 
                                    $statusClass = 'bg-danger'; 
                                    $statusText = 'Hủy';
                                    break;
                                default: 
                                    $statusClass = 'bg-secondary';
                                    $statusText = ucfirst($status);
                            }
                        ?>
                        <div class="status-container" data-id="<?php echo $order['id']; ?>">
                            <button class="btn btn-sm btn-link p-0 status-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="badge status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item update-status" href="#" data-id="<?php echo $order['id']; ?>" data-status="pending"><span class="badge bg-warning text-dark">Chờ xử lý</span></a></li>
                                <li><a class="dropdown-item update-status" href="#" data-id="<?php echo $order['id']; ?>" data-status="processing"><span class="badge bg-info text-white">Đang xử lý</span></a></li>
                                <li><a class="dropdown-item update-status" href="#" data-id="<?php echo $order['id']; ?>" data-status="shipped"><span class="badge bg-primary text-white">Đã gửi</span></a></li>
                                <li><a class="dropdown-item update-status" href="#" data-id="<?php echo $order['id']; ?>" data-status="delivered"><span class="badge bg-success">Đã giao</span></a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item update-status" href="#" data-id="<?php echo $order['id']; ?>" data-status="cancelled"><span class="badge bg-danger">Hủy</span></a></li>
                            </ul>
                        </div>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-danger delete-order" data-id="<?php echo $order['id']; ?>">
                            <i class="fas fa-trash"></i> Xóa
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">Chưa có đơn hàng nào</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="assets/js/main.js"></script>
<?php include 'views/layouts/admin_footer.php'; ?>
