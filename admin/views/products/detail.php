<?php include 'views/layouts/header.php'; ?>

<style>
    body {
        background-color: #f8f9fa;
    }
    .detail-page-wrapper {
        background-color: #fff;
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }

    /* Product Image Section */
    .product-detail-image-container {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        overflow: hidden;
        padding: 1rem;
        background-color: #fff;
    }
    .product-detail-image {
        width: 100%;
        height: auto;
        aspect-ratio: 1 / 1;
        object-fit: contain;
    }
    .img-thumbnail {
        cursor: pointer;
        border: 2px solid transparent;
        transition: border-color 0.2s;
    }
    .img-thumbnail:hover, .img-thumbnail.active {
        border-color: #0d6efd;
    }

    /* Product Info Section */
    .product-detail-title {
        font-weight: 600;
        font-size: 2rem;
        margin-bottom: 1rem;
        color: #212529;
    }

    .product-detail-rating {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
        font-size: 0.9rem;
    }
    .product-detail-rating .stars {
        color: #ffc107;
    }

    .price-box {
        background-color: #f8f9fa;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: baseline;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .price-box .display-6 {
        font-size: 2.25rem;
        color: #dc3545;
    }
    .price-box .text-decoration-line-through {
        font-size: 1.25rem;
    }
    .price-box .badge {
        font-size: 0.9rem;
        padding: 0.5em 0.8em;
    }

    /* Stock Status */
    .stock-status-row {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .stock-status-card {
        flex: 1;
        padding: 0.75rem 1rem;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background-color: #fff;
    }
    .stock-status-card i {
        font-size: 1.5rem;
        opacity: 0.7;
    }
    .stock-status-card .label {
        font-size: 0.85rem;
        color: #6c757d;
    }
    .stock-status-card .value {
        font-size: 1.1rem;
        font-weight: 600;
    }

    /* Promotion Box */
    .promotion-box {
        border: 2px dashed #198754;
        background-color: #f0fff8;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }
    .promotion-box h6 {
        color: #198754;
        font-weight: 600;
        margin-bottom: 0.75rem;
    }
    .promotion-box ul {
        margin-bottom: 0;
        padding-left: 1.2rem;
    }
    .promotion-box ul li {
        margin-bottom: 0.25rem;
    }

    /* Quantity and Actions */
    .product-quantity-section {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .product-quantity-section label {
        font-weight: 500;
    }
    .product-quantity-section span {
        color: #6c757d;
        font-size: 0.9rem;
    }

    /* Description */
    .product-description {
        margin-top: 2rem;
        border-top: 1px solid #e9ecef;
        padding-top: 2rem;
    }
    .product-description h5 {
        font-weight: 600;
        margin-bottom: 1rem;
    }
    .product-description p {
        line-height: 1.7;
        color: #495057;
    }

    /* Related Products */
    .related-products-section {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid #e9ecef;
    }
    .related-products-section h4 {
        font-weight: 600;
        margin-bottom: 1.5rem;
        text-align: center;
    }
    .related-products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1.5rem;
    }
    .related-product-card {
        background-color: #fff;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        overflow: hidden;
        text-align: center;
        padding: 1rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .related-product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .related-product-img-container {
        height: 150px;
        margin-bottom: 1rem;
    }
    .related-product-img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .related-product-name {
        font-size: 0.9rem;
        font-weight: 500;
        color: #212529;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        min-height: 2.7em; /* 2 lines */
        margin-bottom: 0.5rem;
    }
    .related-product-price {
        font-weight: 600;
        color: #dc3545;
    }
</style>

<div class="container">
    <div class="detail-page-wrapper">
        <div class="row">
            <!-- Product Image -->
            <div class="col-md-5 text-center">
                <div class="product-detail-image-container">
                    <img src="../assets/images/products/<?php echo $product['image']; ?>" class="product-detail-image" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.style.backgroundColor='#f5f5f5'; this.style.objectFit='contain';">
                </div>
                <div class="mt-3 row g-2">
                    <!-- Thumbnails placeholder -->
                    <div class="col-3"><img src="../assets/images/products/<?php echo $product['image']; ?>" class="img-thumbnail" onerror="this.style.backgroundColor='#e9ecef'; this.style.objectFit='cover';"></div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-md-7 ps-md-5">
                <h3 class="product-detail-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                
                <!-- Dynamic Rating Display -->
                <div class="product-detail-rating">
                    <div class="stars">
                        <?php 
                        $avgRating = $ratingInfo['avg_rating'] ?? 0;
                        $totalReviews = $ratingInfo['total_reviews'] ?? 0;
                        
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $avgRating) {
                                echo '<i class="fas fa-star"></i>'; // Full star
                            } else if ($i - 0.5 <= $avgRating) {
                                echo '<i class="fas fa-star-half-alt"></i>'; // Half star
                            } else {
                                echo '<i class="far fa-star"></i>'; // Empty star
                            }
                        }
                        ?>
                    </div>
                    <?php if ($totalReviews > 0): ?>
                        <a href="#reviews" class="review-count text-decoration-none text-muted">(Xem <?php echo $totalReviews; ?> đánh giá)</a>
                    <?php else: ?>
                     
                    <?php endif; ?>
                </div>

                <div class="price-box">
                    <?php if(isset($product['is_promo']) && $product['is_promo'] == 1): 
                        $newPrice = $product['price'] * (1 - $product['discount_percent']/100);
                    ?>
                        <span class="display-6 fw-bold"><?php echo number_format($newPrice, 0, ',', '.'); ?>₫</span>
                        <span class="text-decoration-line-through text-muted"><?php echo number_format($product['price'], 0, ',', '.'); ?>₫</span>
                        <span class="badge bg-danger">-<?php echo $product['discount_percent']; ?>%</span>
                    <?php else: ?>
                        <span class="display-6 fw-bold"><?php echo number_format($product['price'], 0, ',', '.'); ?>₫</span>
                    <?php endif; ?>
                </div>

                <!-- Sold Count & Stock Status -->
                <div class="stock-status-row">
                    <div class="stock-status-card" style="color: #28a745;">
                        <i class="fas fa-chart-line text-success"></i>
                        <div class="label">Đã bán</div>
                        <div class="value text-success"><?php echo isset($product['sold_quantity']) ? $product['sold_quantity'] : 0; ?></div>
                    </div>
                    <div class="stock-status-card" style="color: #0066cc;">
                        <i class="fas fa-box text-info"></i>
                        <div class="label">Còn lại</div>
                        <div class="value text-info"><?php echo $product['stock_quantity']; ?></div>
                    </div>
                </div>

                <!-- Promotion Box -->
                <div class="promotion-box">
                    <h6><i class="fas fa-gift"></i> KHUYẾN MÃI</h6>
                    <ul class="mb-0 ps-3 small">
                        <li>Miễn phí giao hàng cho đơn hàng từ 500k</li>
                        <li>Bảo hành chính hãng 12 tháng</li>
                        <li>Đổi trả trong 30 ngày nếu lỗi nhà sản xuất</li>
                    </ul>
                </div>

                <!-- Actions -->
                <form id="add-to-cart-form" method="POST" action="index.php?page=cart&action=add" class="mb-4 ajax-cart-form">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <div class="product-quantity-section">
                        <label>Số lượng:</label>
                        <div class="input-group" style="width: 130px;">
                            <button class="btn btn-outline-secondary" type="button" onclick="this.nextElementSibling.stepDown()">-</button>
                            <input type="number" id="quantity" name="quantity" class="form-control text-center" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>">
                            <button class="btn btn-outline-secondary" type="button" onclick="this.previousElementSibling.stepUp()">+</button>
                        </div>
                        <span class="ms-2">Còn <?php echo $product['stock_quantity']; ?> sản phẩm</span>
                    </div>
                    
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-outline-danger btn-lg flex-grow-1">
                            <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                        </button>
                        <button type="button" onclick="buyNow()" class="btn btn-danger btn-lg flex-grow-1">
                            MUA NGAY
                        </button>
                    </div>
                </form>

                <script>
                function buyNow() {
                    const form = document.getElementById('add-to-cart-form');
                    const productId = form.querySelector('input[name="product_id"]').value;
                    const quantity = form.querySelector('#quantity').value;

                    // Add to cart then go to checkout
                    fetch('index.php?page=cart&action=add', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                        body: 'product_id=' + encodeURIComponent(productId) + '&quantity=' + encodeURIComponent(quantity)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) window.location.href = 'index.php?page=checkout';
                        else if (data.redirect) window.location.href = data.redirect;
                        else alert('Có lỗi xảy ra: ' + (data.message || 'Vui lòng thử lại'));
                    })
                    .catch(err => {
                        console.error('Fetch error:', err);
                        alert('Có lỗi xảy ra. Vui lòng thử lại.');
                    });
                }
                </script>

                <!-- Description -->
                <div class="product-description">
                    <h5>Đặc điểm nổi bật</h5>
                    <p>
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if(!empty($related)): ?>
    <div class="related-products-section">
        <h4>Sản phẩm liên quan</h4>
        <div class="related-products-grid">
            <?php foreach($related as $rp): ?>
                <div class="related-product-card">
                    <div class="related-product-img-container">
                        <a href="index.php?page=product-detail&id=<?php echo $rp['id']; ?>">
                            <img src="../assets/images/products/<?php echo $rp['image']; ?>" class="related-product-img" alt="<?php echo htmlspecialchars($rp['name']); ?>" onerror="this.style.backgroundColor='#e9ecef'; this.style.objectFit='cover';">
                        </a>
                    </div>
                    <a href="index.php?page=product-detail&id=<?php echo $rp['id']; ?>" class="related-product-name text-decoration-none">
                        <?php echo htmlspecialchars($rp['name']); ?>
                    </a>
                    <div class="related-product-price">
                        <?php echo number_format($rp['price'], 0, ',', '.'); ?>₫
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'views/layouts/footer.php'; ?>