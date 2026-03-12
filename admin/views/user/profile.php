<?php include 'views/layouts/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-user-circle fa-5x text-secondary mb-3"></i>
                    <h5 class="card-title"><?php echo htmlspecialchars($user['full_name']); ?></h5>
                    <p class="card-text text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
                    <a href="index.php?page=change-password" class="btn btn-outline-primary btn-sm">Đổi mật khẩu</a>
                    <a href="index.php?page=logout" class="btn btn-outline-danger btn-sm">Đăng xuất</a>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Điện thoại:</strong> <?php echo htmlspecialchars($user['phone']); ?></li>
                    <li class="list-group-item"><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($user['address']); ?></li>
                </ul>
            </div>
        </div>
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4">Lịch sử đơn hàng</h4>
            
            <?php if (empty($orders)): ?>
                <div class="alert alert-info">Bạn chưa có đơn hàng nào.</div>
            <?php else: ?>
                <div class="accordion" id="ordersAccordion">
                    <?php foreach ($orders as $index => $order): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-<?php echo $order['id']; ?>">
                                <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo $order['id']; ?>" aria-expanded="<?php echo $index == 0 ? 'true' : 'false'; ?>" aria-controls="collapse-<?php echo $order['id']; ?>">
                                    <div class="d-flex w-100 justify-content-between align-items-center">
                                        <span class="fw-bold me-3">Đơn #<?php echo $order['id']; ?></span>
                                        <span class="text-muted me-auto"><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></span>
                                        <span class="badge <?php 
                                            switch($order['status']) {
                                                case 'pending': echo 'bg-warning text-dark'; break;
                                                case 'processing': echo 'bg-info text-dark'; break;
                                                case 'completed': echo 'bg-success'; break;
                                                case 'cancelled': echo 'bg-danger'; break;
                                                default: echo 'bg-secondary';
                                            }
                                        ?>"><?php echo ucfirst($order['status']); ?></span>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse-<?php echo $order['id']; ?>" class="accordion-collapse collapse <?php echo $index == 0 ? 'show' : ''; ?>" aria-labelledby="heading-<?php echo $order['id']; ?>" data-bs-parent="#ordersAccordion">
                        <div class="accordion-body">
                                    <ul class="list-group list-group-flush">
                                        <?php foreach ($order['details'] as $item): ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center">
                                                    <img src="../assets/images/products/<?php echo $item['product_image']; ?>" width="50" class="me-3 rounded border" onerror="this.style.backgroundColor='#e9ecef'; this.style.objectFit='cover';">
                                                    <div>
                                                        <?php echo htmlspecialchars($item['product_name']); ?><br>
                                                        <small class="text-muted">Số lượng: <?php echo $item['quantity']; ?> | Giá: <?php echo number_format($item['price'], 0, ',', '.'); ?>₫</small>
                                                    </div>
                                                </div>
                                                <span class="fw-bold"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>₫</span>
                                            </li>
                                        <?php endforeach; ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center fw-bold fs-5 text-danger pt-3">
                                            <span>Tổng cộng: <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>₫</span>
                                            <button class="btn btn-sm btn-outline-danger delete-user-order" data-id="<?php echo $order['id']; ?>">
                                                <i class="fas fa-trash"></i> Xóa đơn
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
