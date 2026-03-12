<?php include 'views/layouts/header.php'; ?>

<div class="container">
    <!-- Banner Slider -->
    <div id="homeCarousel" class="carousel slide mb-4 shadow-sm rounded overflow-hidden" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://img.tgdd.vn/imgt/f_webp,fit_outside,quality_100/https://cdn.tgdd.vn/2023/10/banner/IP15-720-220-720x220-1.png" class="d-block w-100" alt="Banner 1" style="height: 300px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="https://cdnv2.tgdd.vn/mwg-static/tgdd/Banner/5c/1d/5c1da1b698729435b2621987e026bfc8.png" class="d-block w-100" alt="Banner 2" style="height: 300px; object-fit: cover;">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>

    <!-- Featured Categories -->
    <div class="bg-white p-3 rounded shadow-sm mb-4">
        <h5 class="fw-bold mb-3 text-uppercase">Danh mục nổi bật</h5>
        <div class="d-flex justify-content-around text-center overflow-auto">
            <?php foreach($categories as $cat): ?>
                <a href="index.php?page=products&category=<?php echo $cat['id']; ?>" class="text-decoration-none text-dark">
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 60px; height: 60px;">
                        <i class="fas fa-mobile-alt fa-lg text-warning"></i>
                    </div>
                    <small class="fw-bold"><?php echo htmlspecialchars($cat['name']); ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Flash Sale / Promo -->
    <?php if(!empty($promoProducts)): ?>
    <div class="mb-4 p-3 rounded flash-sale">
        <h3 class="text-white fw-bold fst-italic"><i class="fas fa-bolt"></i> KHUYẾN MÃI HOT</h3>
        <div class="row row-cols-2 row-cols-md-5 g-3 mt-2">
            <?php foreach($promoProducts as $p): ?>
                <div class="col">
                    <div class="product-card h-100">
                        <span class="badge-promo">Giảm <?php echo $p['discount_percent']; ?>%</span>
                        <a href="index.php?page=product-detail&id=<?php echo $p['id']; ?>" class="product-img-wrapper">
                            <img src="../assets/images/products/<?php echo $p['image']; ?>" class="product-img" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.style.backgroundColor='#e9ecef';">
                        </a>
                        <a href="index.php?page=product-detail&id=<?php echo $p['id']; ?>" class="text-decoration-none">
                            <div class="product-name"><?php echo htmlspecialchars($p['name']); ?></div>
                        </a>
                        <div style="height: 28px; margin-bottom: 8px;">
                            <?php if(isset($p['sold_quantity']) && $p['sold_quantity'] > 0): ?>
                                <small class="text-success fw-bold">
                                    <i class="fas fa-check-circle"></i> Đã bán <?php echo $p['sold_quantity']; ?>
                                </small>
                            <?php endif; ?>
                        </div>
                        <div class="mt-2">
                            <?php 
                                $price = $p['price'];
                                $discount = $p['discount_percent'];
                                $newPrice = $price - ($price * $discount / 100);
                            ?>
                            <span class="product-price"><?php echo number_format($newPrice, 0, ',', '.'); ?>₫</span>
                            <span class="product-old-price"><?php echo number_format($price, 0, ',', '.'); ?>₫</span>
                        </div>
                        <form action="index.php?page=cart&action=add" method="POST" class="mt-2 ajax-cart-form">
                            <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100"><i class="fas fa-cart-plus"></i> Thêm vào giỏ</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Left Promo Banner (Fixed) -->
    <a href="index.php?page=promo" class="promo-banner promo-banner-left d-none d-lg-flex" style="text-decoration: none; color: inherit;">
        <div class="promo-banner-content">
            <div class="promo-title">KHUYẾN MÃI</div>
            <div class="promo-subtitle">Giảm đến</div>
            <div class="promo-discount">50%</div>
            <div class="promo-button">Xem ngay</div>
        </div>
    </a>

    <!-- Right Promo Banner (Fixed) -->
    <a href="index.php?page=promo" class="promo-banner promo-banner-right d-none d-lg-flex" style="text-decoration: none; color: inherit;">
        <div class="promo-banner-content">
            <div class="promo-title">KHUYẾN MÃI</div>
            <div class="promo-subtitle">Giảm đến</div>
            <div class="promo-discount">50%</div>
            <div class="promo-button">Xem ngay</div>
        </div>
    </a>

    <!-- Featured Products -->
    <div class="mb-4">
            <h4 class="fw-bold mb-3 border-start border-4 border-warning ps-2">GỢI Ý CHO BẠN</h4>
            <div class="row row-cols-2 row-cols-md-5 g-3">
                <?php foreach($featuredProducts as $p): ?>
                    <div class="col">
                        <div class="product-card h-100">
                            <a href="index.php?page=product-detail&id=<?php echo $p['id']; ?>" class="product-img-wrapper">
                                <img src="../assets/images/products/<?php echo $p['image']; ?>" class="product-img" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.style.backgroundColor='#e9ecef';">
                            </a>
                            <a href="index.php?page=product-detail&id=<?php echo $p['id']; ?>" class="text-decoration-none">
                                <div class="product-name"><?php echo htmlspecialchars($p['name']); ?></div>
                            </a>
                            <div class="mt-2">
                                <span class="product-price"><?php echo number_format($p['price'], 0, ',', '.'); ?>₫</span>
                            </div>
                            <div style="height: 28px; margin-bottom: 8px;">
                                <?php if(isset($p['sold_quantity']) && $p['sold_quantity'] > 0): ?>
                                    <small class="text-success fw-bold">
                                        <i class="fas fa-check-circle"></i> Đã bán <?php echo $p['sold_quantity']; ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                    <form action="index.php?page=cart&action=add" method="POST" class="mt-2 ajax-cart-form">
                        <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100"><i class="fas fa-cart-plus"></i> Thêm vào giỏ</button>
                    </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>