<?php include 'views/layouts/header.php'; ?>

<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-dark">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Sản phẩm</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-md-3 mb-4">
            <div class="bg-white p-3 rounded shadow-sm">
                <h6 class="fw-bold">DANH MỤC</h6>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item <?php echo !$selectedCategory ? 'bg-light fw-bold' : ''; ?>">
                        <a href="index.php?page=products" class="text-decoration-none text-dark">Tất cả sản phẩm</a>
                    </li>
                    
                    <?php foreach($categories as $cat): ?>
                        <li class="list-group-item <?php echo ($selectedCategory == $cat['id']) ? 'bg-light fw-bold' : ''; ?>">
                            <a href="index.php?page=products&category=<?php echo $cat['id']; ?>" class="text-decoration-none text-dark">
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold m-0">
                    <?php echo isset($search) ? 'Kết quả tìm kiếm: "' . htmlspecialchars($search) . '"' : 'Danh sách sản phẩm'; ?>
                </h4>
                <span class="text-muted">Tìm thấy <?php echo $totalProducts; ?> sản phẩm</span>
            </div>

            <div class="row row-cols-2 row-cols-md-3 g-3">
                <?php foreach($products as $p): ?>
                    <div class="col">
                        <div class="product-card h-100">
                            <?php if(isset($p['is_promo']) && $p['is_promo'] == 1): ?>
                                <span class="badge-promo">Giảm <?php echo $p['discount_percent']; ?>%</span>
                            <?php endif; ?>
                            <a href="index.php?page=product-detail&id=<?php echo $p['id']; ?>" class="product-img-wrapper">
                                <img src="../assets/images/products/<?php echo $p['image']; ?>" class="product-img" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.style.backgroundColor='#e9ecef';">
                            </a>
                            <a href="index.php?page=product-detail&id=<?php echo $p['id']; ?>" class="text-decoration-none">
                                <div class="product-name"><?php echo htmlspecialchars($p['name']); ?></div>
                            </a>
                            <div class="mt-2">
                                <span class="product-price"><?php echo number_format($p['price'], 0, ',', '.'); ?>₫</span>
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

            <!-- Pagination -->
            <?php if($totalPages > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo ($currentPage == $i) ? 'active' : ''; ?>">
                            <a class="page-link" href="index.php?page=products<?php echo $selectedCategory ? '&category='.$selectedCategory : ''; ?>&p=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>