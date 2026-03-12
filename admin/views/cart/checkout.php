<?php include 'views/layouts/header.php'; ?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center mb-4">
                <h4 class="fw-bold">THANH TOÁN</h4>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="index.php?page=checkout" method="POST">
                <div class="row">
                    <!-- Thông tin khách hàng -->
                    <div class="col-md-7">
                        <div class="bg-white p-4 rounded shadow-sm mb-3">
                            <h6 class="fw-bold border-bottom pb-2 mb-3 text-uppercase">Thông tin người nhận</h6>
                            
                            <?php 
                                $user = isset($_SESSION['user']) ? $_SESSION['user'] : [];
                            ?>
                            
                            <div class="mb-3">
                                <label class="form-label">Họ và tên</label>
                                <input type="text" name="full_name" class="form-control" value="<?php echo isset($user['full_name']) ? htmlspecialchars($user['full_name']) : ''; ?>" required placeholder="Ví dụ: Nguyễn Văn A">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Số điện thoại</label>
                                <input type="tel" name="phone" class="form-control" value="<?php echo isset($user['phone']) ? htmlspecialchars($user['phone']) : ''; ?>" required placeholder="Ví dụ: 0901234567">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email (để nhận thông báo)</label>
                                <input type="email" name="email" class="form-control" value="<?php echo isset($user['email']) ? htmlspecialchars($user['email']) : ''; ?>" placeholder="name@example.com">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Địa chỉ nhận hàng</label>
                                <textarea name="address" class="form-control" rows="3" required placeholder="Số nhà, tên đường, phường/xã, quận/huyện..."><?php echo isset($user['address']) ? htmlspecialchars($user['address']) : ''; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Ghi chú đơn hàng (tùy chọn)</label>
                                <textarea name="note" class="form-control" rows="2" placeholder="Ví dụ: Giao hàng giờ hành chính..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Đơn hàng -->
                    <div class="col-md-5">
                        <div class="bg-white p-4 rounded shadow-sm">
                            <h6 class="fw-bold border-bottom pb-2 mb-3 text-uppercase">Đơn hàng của bạn</h6>
                            
                            <div class="checkout-items mb-3" style="max-height: 300px; overflow-y: auto;">
                                <?php foreach ($cartItems as $item): ?>
                                    <div class="d-flex align-items-center mb-3">
                                        <div style="width: 60px; height: 60px; flex-shrink: 0;">
                                            <img src="../assets/images/products/<?php echo $item['image']; ?>" class="w-100 h-100 object-fit-contain border rounded" onerror="this.style.backgroundColor='#e9ecef'; this.style.objectFit='cover';">
                                        </div>
                                        <div class="ms-2 flex-grow-1">
                                            <div class="small fw-bold text-truncate" style="max-width: 150px;"><?php echo htmlspecialchars($item['name']); ?></div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">x<?php echo $item['quantity']; ?></small>
                                                <small class="fw-bold text-danger"><?php echo number_format($item['subtotal'], 0, ',', '.'); ?>₫</small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tạm tính</span>
                                    <span class="fw-bold"><?php echo number_format($total, 0, ',', '.'); ?>₫</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Phí vận chuyển</span>
                                    <span class="text-success">Miễn phí</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                    <span class="fw-bold fs-5">Tổng cộng</span>
                                    <span class="text-danger fw-bold fs-4"><?php echo number_format($total, 0, ',', '.'); ?>₫</span>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                                    <label class="form-check-label fw-bold" for="cod">
                                        <i class="fas fa-money-bill-wave text-success me-2"></i> Thanh toán khi nhận hàng (COD)
                                    </label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="bank" value="bank" disabled>
                                    <label class="form-check-label text-muted" for="bank">
                                        <i class="fas fa-university me-2"></i> Chuyển khoản ngân hàng (Đang bảo trì)
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-danger w-100 py-3 mt-3 fs-6 fw-bold">ĐẶT HÀNG</button>
                            <div class="text-center mt-2">
                                <a href="index.php?page=cart" class="text-decoration-none small text-muted">Quay lại giỏ hàng</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>