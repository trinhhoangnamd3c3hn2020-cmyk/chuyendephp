<?php include 'views/layouts/admin_header.php'; ?>

<!-- Add Product Button -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Danh sách sản phẩm</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="fas fa-plus"></i> Thêm sản phẩm
    </button>
</div>

<!-- Products Table -->
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Danh mục</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if(isset($products) && !empty($products)): ?>
                <?php foreach($products as $product): ?>
                <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td>
                        <img src="../assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                             width="50" height="50" class="img-thumbnail" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             onerror="this.style.backgroundColor='#e9ecef'; this.style.objectFit='cover';">
                    </td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td class="fw-bold"><?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ</td>
                    <td><?php echo $product['stock_quantity']; ?></td>
                    <td>
                        <?php 
                        if (!empty($product['category_name'])) {
                            echo htmlspecialchars($product['category_name']);
                        } elseif($product['is_promo'] == 1) {
                            echo 'Khuyến mãi';
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning edit-product" data-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-edit"></i> Sửa
                        </button>
                        <button class="btn btn-sm btn-danger delete-product" data-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-trash"></i> Xóa
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">Chưa có sản phẩm nào</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Thêm Sản Phẩm -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm Sản Phẩm Mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addProductForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Tên Sản Phẩm <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Giá <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="price" name="price" min="0" step="1000" required>
                    </div>
                    <div class="mb-3">
                        <label for="stock_quantity" class="form-label">Số Lượng <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Mô Tả</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Hình Ảnh</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Danh Mục</label>
                        <select class="form-control" id="category_id" name="category_id">
                            <option value="">-- Chọn danh mục --</option>
                            <?php if(isset($categories)): ?>
                                <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3" id="promo_category_div" style="display: none;">
                        <label for="promo_category_id" class="form-label">Danh Mục Khuyến Mãi</label>
                        <select class="form-control" id="promo_category_id" name="promo_category_id">
                            <option value="">-- Chọn danh mục khuyến mãi --</option>
                            <?php if(isset($promoCategories)): ?>
                                <?php foreach($promoCategories as $promoCat): ?>
                                <option value="<?php echo $promoCat['id']; ?>"><?php echo htmlspecialchars($promoCat['name']); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3" id="discount_percent_div" style="display: none;">
                        <label for="discount_percent" class="form-label">Phần trăm giảm giá (%)</label>
                        <input type="number" class="form-control" id="discount_percent" name="discount_percent" min="0" max="100" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Thêm Sản Phẩm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Sửa Sản Phẩm -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sửa Sản Phẩm</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editProductForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Tên Sản Phẩm <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_price" class="form-label">Giá <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="edit_price" name="price" min="0" step="1000" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_stock_quantity" class="form-label">Số Lượng <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="edit_stock_quantity" name="stock_quantity" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Mô Tả</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit_image" class="form-label">Hình Ảnh</label>
                        <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
                        <input type="hidden" id="current_image" name="current_image">
                        <small class="text-muted">Để trống nếu không muốn thay đổi</small>
                    </div>
                    <div class="mb-3">
                        <label for="edit_category_id" class="form-label">Danh Mục</label>
                        <select class="form-control" id="edit_category_id" name="category_id">
                            <option value="">-- Chọn danh mục --</option>
                            <?php if(isset($categories)): ?>
                                <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3" id="edit_discount_percent_div" style="display: none;">
                        <label for="edit_discount_percent" class="form-label">Phần trăm giảm giá (%)</label>
                        <input type="number" class="form-control" id="edit_discount_percent" name="discount_percent" min="0" max="100" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Cập Nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="assets/js/main.js"></script>
<?php include 'views/layouts/admin_footer.php'; ?>