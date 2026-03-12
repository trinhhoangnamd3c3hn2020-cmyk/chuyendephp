<?php include 'views/layouts/header.php'; ?>

<div class="container mt-4">
    <h4 class="fw-bold mb-4">Giỏ hàng của bạn <small class="text-muted fs-6">(<?php echo count($cartItems); ?> sản phẩm)</small></h4>

    <?php if (empty($cartItems)): ?>
        <div class="text-center py-5 bg-white rounded shadow-sm">
            <img src="https://cdn.tgdd.vn/mwgcart/mwg-site/ContentMwg/images/no-cart.png" alt="Empty Cart" style="width: 150px;">
            <p class="mt-3">Không có sản phẩm nào trong giỏ hàng</p>
            <a href="index.php?page=home" class="btn btn-warning text-white fw-bold">VỀ TRANG CHỦ</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <form action="index.php?page=cart&action=update" method="POST" id="cart-form">
                    <div class="bg-white rounded shadow-sm p-3">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="row align-items-center mb-3 border-bottom pb-3">
                                <div class="col-3 col-md-2">
                                    <img src="../assets/images/products/<?php echo $item['image']; ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($item['name']); ?>" onerror="this.style.backgroundColor='#e9ecef'; this.style.objectFit='cover';">
                                </div>
                                <div class="col-9 col-md-10">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="fw-bold mb-1"><a href="index.php?page=product-detail&id=<?php echo $item['id']; ?>" class="text-decoration-none text-dark"><?php echo htmlspecialchars($item['name']); ?></a></h6>
                                            <?php if(isset($item['applied_discount_percent']) && $item['applied_discount_percent'] > 0): ?>
                                                <small class="text-danger">Giảm <?php echo $item['applied_discount_percent']; ?>%</small>
                                            <?php endif; ?>
                                        </div>
                                        <a href="index.php?page=cart&action=remove&id=<?php echo $item['id']; ?>" class="text-muted" onclick="return confirm('Xóa sản phẩm này?');"><i class="fas fa-trash-alt"></i></a>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-end mt-2">
                                        <div class="price-group">
                                            <span class="text-danger fw-bold"><?php echo number_format($item['effective_price'], 0, ',', '.'); ?>₫</span>
                                            <?php if($item['price'] > $item['effective_price']): ?>
                                                <span class="text-muted text-decoration-line-through small ms-1"><?php echo number_format($item['price'], 0, ',', '.'); ?>₫</span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="input-group input-group-sm" style="width: 100px;">
                                            <button class="btn btn-outline-secondary" type="button" onclick="updateQty(<?php echo $item['id']; ?>, -1)">-</button>
                                            <input type="number" name="quantities[<?php echo $item['id']; ?>]" id="qty-<?php echo $item['id']; ?>" class="form-control text-center" value="<?php echo $item['quantity']; ?>" min="1">
                                            <button class="btn btn-outline-secondary" type="button" onclick="updateQty(<?php echo $item['id']; ?>, 1)">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="text-end">
                            <button type="submit" class="btn btn-outline-primary btn-sm">Cập nhật giỏ hàng</button>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="col-md-4 mt-3 mt-md-0">
                <div class="bg-white rounded shadow-sm p-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tạm tính:</span>
                        <span class="fw-bold"><?php echo number_format($total, 0, ',', '.'); ?>₫</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Giảm giá:</span>
                        <span class="text-success">0₫</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Tổng tiền:</span>
                        <span class="text-danger fw-bold fs-5"><?php echo number_format($total, 0, ',', '.'); ?>₫</span>
                    </div>
                    
                    <a href="index.php?page=checkout" class="btn btn-danger py-2 text-uppercase w-100 fw-bold">Đặt Hàng</a>
                    <a href="index.php?page=products" class="btn btn-outline-secondary w-100 mt-2">Mua thêm sản phẩm khác</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function updateQty(id, delta) {
    const input = document.getElementById('qty-' + id);
    let newVal = parseInt(input.value) + delta;
    if (newVal < 1) newVal = 1;
    input.value = newVal;
}
</script>

<?php include 'views/layouts/footer.php'; ?>