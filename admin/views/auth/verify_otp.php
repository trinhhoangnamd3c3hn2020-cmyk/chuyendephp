<?php include 'views/layouts/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 text-center">Xác Minh Mã OTP</h4>
                </div>
                <div class="card-body p-4">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <p class="text-muted mb-4">
                        Chúng tôi đã gửi mã OTP gồm 6 chữ số tới email <strong><?php echo htmlspecialchars($_SESSION['reset_email'] ?? ''); ?></strong>
                    </p>

                    <form method="POST" action="index.php?page=verify-otp&action=verify-otp">
                        <div class="mb-3">
                            <label for="otp" class="form-label">Mã OTP</label>
                            <input 
                                type="text" 
                                class="form-control form-control-lg text-center" 
                                id="otp" 
                                name="otp" 
                                maxlength="6" 
                                placeholder="000000" 
                                required 
                                pattern="[0-9]{6}"
                                inputmode="numeric"
                                autocomplete="one-time-code"
                            >
                            <small class="form-text text-muted">Nhập 6 chữ số được gửi tới email của bạn</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Xác Minh</button>
                            <a href="index.php?page=forgot-password" class="btn btn-outline-secondary">Yêu Cầu Mã Mới</a>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <small class="text-muted">Không nhận được mã? <a href="index.php?page=forgot-password">Yêu cầu lại</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
