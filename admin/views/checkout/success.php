<?php include 'views/layouts/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="bg-white p-5 rounded shadow-sm">
                <div class="mb-4 text-success">
                    <i class="fas fa-check-circle fa-5x"></i>
                </div>
                <h2 class="fw-bold text-success mb-3">Đặt hàng thành công!</h2>
                <p class="lead mb-4">Cảm ơn bạn đã mua hàng tại Shop Linh Kiện.</p>
                
                <div class="alert alert-light border">
                    <p class="mb-1">Mã đơn hàng của bạn:</p>
                    <h4 class="fw-bold text-primary">#<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : 'UNKNOWN'; ?></h4>
                </div>
                
                <p class="text-muted mb-4">
                    Chúng tôi đã gửi email xác nhận đơn hàng cho bạn.<br>
                    Nhân viên sẽ sớm liên hệ để xác nhận và giao hàng.
                </p>
                
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a href="index.php?page=home" class="btn btn-primary px-4 gap-3">Tiếp tục mua sắm</a>
                    <a href="index.php?page=profile" class="btn btn-outline-secondary px-4">Xem đơn hàng</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>