<?php include 'views/layouts/header.php'; ?>

<style>
    .category-card {
        transition: transform .2s, box-shadow .2s;
    }
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .product-card img {
        aspect-ratio: 1 / 1;
        object-fit: cover;
    }
    .price-row {
        min-height: 24px; /* Giữ chiều cao ổn định */
    }
</style>

<div class="container my-5">
    <!-- Hero Banner -->
    <div class="p-5 mb-5 bg-light rounded-3 text-center">
        <div class="container-fluid py-4">
            <h1 class="display-5 fw-bold">Shop Linh Kiện Điện Thoại</h1>
            <p class="fs-4">Nơi cung cấp linh kiện, phụ kiện điện thoại uy tín, chất lượng với giá tốt nhất.</p>
        </div>
    </div>

    <!-- Categories Section -->
    <h2 class="text-center mb-4">Danh Mục Sản Phẩm</h2>
    <div class="row g-3 justify-content-center mb-5">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $category): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="index.php?page=products&category=<?php echo $category['id']; ?>" class="text-decoration-none text-dark">
                        <div class="card text-center category-card h-100 justify-content-center p-2">
                            <div class="card-body">
                                <h6 class="card-title mb-0"><?php echo htmlspecialchars($category['name']); ?></h6>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Featured Products Section -->
    <h2 class="mb-4">Sản Phẩm Mới</h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php if (!empty($featuredProducts)): ?>
            <?php foreach ($featuredProducts as $product): ?>
                <div class="col">
                    <div class="card h-100 product-card">
                        <a href="index.php?page=product-detail&id=<?php echo $product['id']; ?>">
                            <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fs-6">
                                <a href="index.php?page=product-detail&id=<?php echo $product['id']; ?>" class="text-decoration-none text-dark">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </a>
                            </h5>
                            <div class="price-row mt-2">
                            <?php
                                // Logic tính giá khuyến mãi
                                $percent = 0;
                                if (!empty($product['discount_percent']) && (int)$product['discount_percent'] > 0 && !empty($product['is_promo'])) {
                                    $percent = (int)$product['discount_percent'];
                                } elseif (!empty($product['category_is_promo']) && (int)$product['category_discount_percent'] > 0) {
                                    $percent = (int)$product['category_discount_percent'];
                                }

                                if ($percent > 0) {
                                    $discountedPrice = $product['price'] - round($product['price'] * $percent / 100);
                                    echo '<span class="text-muted text-decoration-line-through">' . number_format($product['price']) . ' VNĐ</span>';
                                    echo '<br><span class="text-primary fw-bold">' . number_format($discountedPrice) . ' VNĐ</span>';
                                } else {
                                    echo '<span class="text-primary fw-bold">' . number_format($product['price']) . ' VNĐ</span>';
                                }
                            ?>
                            </div>
                            <div class="mt-auto pt-3">
                                <a href="index.php?page=product-detail&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary w-100">Xem Chi Tiết</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Chưa có sản phẩm mới.</p>
        <?php endif; ?>
    </div>

    <!-- Promo Products Section -->
    <h2 class="mb-4 mt-5">Sản Phẩm Khuyến Mãi</h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php if (!empty($promoProducts)): ?>
            <?php foreach ($promoProducts as $product): ?>
                <div class="col">
                    <div class="card h-100 product-card">
                        <a href="index.php?page=product-detail&id=<?php echo $product['id']; ?>">
                            <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fs-6">
                                <a href="index.php?page=product-detail&id=<?php echo $product['id']; ?>" class="text-decoration-none text-dark">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </a>
                            </h5>
                            <div class="price-row mt-2">
                            <?php
                                // Logic tính giá khuyến mãi
                                $percent = 0;
                                if (!empty($product['discount_percent']) && (int)$product['discount_percent'] > 0 && !empty($product['is_promo'])) {
                                    $percent = (int)$product['discount_percent'];
                                } elseif (!empty($product['category_is_promo']) && (int)$product['category_discount_percent'] > 0) {
                                    $percent = (int)$product['category_discount_percent'];
                                }

                                if ($percent > 0) {
                                    $discountedPrice = $product['price'] - round($product['price'] * $percent / 100);
                                    echo '<span class="text-muted text-decoration-line-through">' . number_format($product['price']) . ' VNĐ</span>';
                                    echo '<br><span class="text-primary fw-bold">' . number_format($discountedPrice) . ' VNĐ</span>';
                                } else {
                                    // Vẫn hiển thị giá gốc nếu không có % giảm giá cụ thể
                                    echo '<span class="text-primary fw-bold">' . number_format($product['price']) . ' VNĐ</span>';
                                }
                            ?>
                            </div>
                            <div class="mt-auto pt-3">
                                <a href="index.php?page=product-detail&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary w-100">Xem Chi Tiết</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Hiện chưa có sản phẩm khuyến mãi.</p>
        <?php endif; ?>
    </div>

</div>

<?php include 'views/layouts/footer.php'; ?>