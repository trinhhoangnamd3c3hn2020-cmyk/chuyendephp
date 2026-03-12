<?php include 'views/layouts/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 text-center">Đặt Lại Mật Khẩu</h4>
                </div>
                <div class="card-body p-4">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <p class="text-muted mb-4">Nhập mật khẩu mới để hoàn thành việc đặt lại mật khẩu.</p>

                    <form method="POST" action="index.php?page=reset-password">
                        <div class="mb-3">
                            <label for="password" class="form-label">Mật Khẩu Mới</label>
                            <input 
                                type="password" 
                                class="form-control" 
                                id="password" 
                                name="password" 
                                required 
                                minlength="6"
                                placeholder="Nhập mật khẩu mới"
                            >
                            <small class="form-text text-muted">Tối thiểu 6 ký tự</small>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Xác Nhận Mật Khẩu</label>
                            <input 
                                type="password" 
                                class="form-control" 
                                id="confirm_password" 
                                name="confirm_password" 
                                required 
                                minlength="6"
                                placeholder="Nhập lại mật khẩu"
                            >
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Đặt Lại Mật Khẩu</button>
                            <a href="index.php?page=login" class="btn btn-outline-secondary">Quay Lại Đăng Nhập</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
