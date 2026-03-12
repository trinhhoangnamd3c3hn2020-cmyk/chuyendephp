</main>

<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <h5>Về chúng tôi</h5>
                <p>Hệ thống bán lẻ linh kiện điện thoại chính hãng, uy tín hàng đầu Việt Nam.</p>
            </div>
            <div class="col-md-3">
                <h5>Hỗ trợ khách hàng</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-decoration-none text-dark">Hướng dẫn mua hàng</a></li>
                    <li><a href="#" class="text-decoration-none text-dark">Chính sách bảo hành</a></li>
                    <li><a href="#" class="text-decoration-none text-dark">Tra cứu đơn hàng</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Liên hệ</h5>
                <p>Hotline: 1800.1060 (7:30 - 22:00)</p>
                <p>Email: cskh@shoplinhkien.com</p>
            </div>
            <div class="col-md-3">
                <h5>Chứng nhận</h5>
                <img src="https://dangkywebvoibocongthuong.com/wp-content/uploads/2021/11/logo-da-thong-bao-bo-cong-thuong.png" width="150" alt="Bộ công thương">
            </div>
        </div>
        <div class="text-center mt-4 pt-3 border-top">
            &copy; 2023 Shop Linh Kiện. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- AJAX Cart Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Create Toast Element
    const toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.innerHTML = '<i class="fas fa-check-circle text-success"></i> <span></span>';
    document.body.appendChild(toast);

    function showToast(message) {
        toast.querySelector('span').innerText = message;
        toast.classList.add('show');
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    const forms = document.querySelectorAll('.ajax-cart-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // --- START: Fly to cart animation ---
            const formElement = this;
            let imgToFly = null;
            const productCard = formElement.closest('.product-card');
            
            // Tìm hình ảnh sản phẩm nguồn (hoạt động trên cả trang chủ/danh sách và trang chi tiết)
            if (productCard) {
                imgToFly = productCard.querySelector('.product-img');
            } else {
                const productRow = formElement.closest('.row');
                if (productRow) {
                    imgToFly = productRow.querySelector('.img-fluid');
                }
            }

            const cartIcon = document.getElementById('cart-count-badge');

            if (imgToFly && cartIcon) {
                const flyRect = imgToFly.getBoundingClientRect();
                const cartRect = cartIcon.getBoundingClientRect();

                const clone = imgToFly.cloneNode(true);
                clone.classList.add('fly-to-cart-clone');
                document.body.appendChild(clone);

                // Thiết lập vị trí và kích thước ban đầu của bản sao
                clone.style.left = `${flyRect.left}px`;
                clone.style.top = `${flyRect.top}px`;
                clone.style.width = `${flyRect.width}px`;
                clone.style.height = `${flyRect.height}px`;

                // Bắt đầu hoạt ảnh
                requestAnimationFrame(() => {
                    clone.style.left = `${cartRect.left + cartRect.width / 2}px`;
                    clone.style.top = `${cartRect.top + cartRect.height / 2}px`;
                    clone.style.width = '25px';
                    clone.style.height = '25px';
                    clone.style.opacity = '0.5';
                });

                // Xóa bản sao sau khi hoạt ảnh kết thúc
                setTimeout(() => {
                    clone.remove();
                }, 1000); // Phải khớp với thời gian transition trong CSS
            }
            // --- END: Fly to cart animation ---

            const formData = new FormData(this);
            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang thêm...';
            btn.disabled = true;

            fetch('index.php?page=cart&action=add', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    const badge = document.getElementById('cart-count-badge');
                    if(badge) {
                        badge.innerText = data.cart_count;
                        badge.style.display = 'inline-block';
                    }
                    showToast(data.message);
                }
            })
            .catch(err => console.error(err))
            .finally(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        });
    });
});
</script>

<!-- Floating Bee Icon (Customer Support) -->
<a href="https://dangkywebvoibocongthuong.com/wp-content/uploads/2021/11/logo-da-thong-bao-bo-cong-thuong.png" target="_blank" class="floating-bee" title="Liên hệ hỗ trợ">
    <i class="fas fa-comments"></i>
    <span class="bee-tooltip">Hỗ trợ</span>
</a>

</body>
</html>