<?php include 'views/layouts/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 text-center">Quên Mật Khẩu</h4>
                </div>
                <div class="card-body p-4">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if (isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                        <div class="text-center mt-3">
                            <a href="index.php?page=login" class="btn btn-primary">Quay lại đăng nhập</a>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-4">Nhập địa chỉ email của bạn và chúng tôi sẽ gửi cho bạn liên kết để đặt lại mật khẩu.</p>
                        <form method="POST" action="index.php?page=forgot-password&action=forgot-password">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email đăng ký</label>
                                <input type="email" class="form-control" id="email" name="email" required placeholder="name@example.com">
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Gửi liên kết</button>
                                <a href="index.php?page=login" class="btn btn-outline-secondary">Quay lại</a>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>