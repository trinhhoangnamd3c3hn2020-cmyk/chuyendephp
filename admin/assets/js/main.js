document.addEventListener('DOMContentLoaded', function() {
    // Show/hide promo category field in add modal
    const categoryIdSelect = document.getElementById('category_id');
    const promoCategoryDiv = document.getElementById('promo_category_div');
    const discountPercentDiv = document.getElementById('discount_percent_div');
    if (categoryIdSelect && promoCategoryDiv && discountPercentDiv) {
        categoryIdSelect.addEventListener('change', function() {
            if (this.value === '-1') {
                promoCategoryDiv.style.display = 'block';
                discountPercentDiv.style.display = 'block';
            } else {
                promoCategoryDiv.style.display = 'none';
                discountPercentDiv.style.display = 'none';
            }
        });
    }

    // Show/hide promo category field in edit modal
    const editCategoryIdSelect = document.getElementById('edit_category_id');
    const editDiscountPercentDiv = document.getElementById('edit_discount_percent_div');
    if (editCategoryIdSelect && editDiscountPercentDiv) {
        editCategoryIdSelect.addEventListener('change', function() {
            if (this.value === '-1') {
                editDiscountPercentDiv.style.display = 'block';
            } else {
                editDiscountPercentDiv.style.display = 'none';
            }
        });
    }

    // Add Product Form
    const addProductForm = document.getElementById('addProductForm');
    if (addProductForm) {
        addProductForm.addEventListener('submit', function(e) {
            e.preventDefault();
            // Client-side validation before sending
            if (!this.checkValidity()) {
                this.reportValidity();
                return;
            }

            const formData = new FormData(this);

            fetch('index.php?page=admin&action=add-product', {
                method: 'POST',
                body: formData
            })
            .then(async response => {
                const text = await response.text();
                let data = null;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    // Try to extract JSON substring if PHP warnings / HTML are prepended
                    const first = text.indexOf('{');
                    const last = text.lastIndexOf('}');
                    if (first !== -1 && last !== -1 && last > first) {
                        try {
                            data = JSON.parse(text.slice(first, last + 1));
                        } catch (e2) {
                            data = null;
                        }
                    }
                }

                if (data) {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message || 'Lỗi khi thêm sản phẩm');
                    }
                } else {
                    console.error('Add product non-JSON response', text);
                    alert('Lỗi server. Kiểm tra console để biết chi tiết.');
                }
            })
            .catch(err => {
                console.error('Add product error', err);
                alert('Lỗi mạng hoặc server. Kiểm tra console.');
            });
        });
    }

    // Inline category promo toggles on product listing (admin)
    document.querySelectorAll('.cat-promo-toggle').forEach(cb => {
        cb.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const percentInput = document.querySelector('.cat-promo-percent[data-id="' + id + '"]');
            const percent = percentInput ? parseInt(percentInput.value) || 0 : 0;
            const payload = {};
            payload[id] = { is_promo: this.checked ? 1 : 0, discount_percent: percent };

            const fd = new FormData();
            fd.append('categories', JSON.stringify(payload));

            fetch('index.php?controller=admin&action=updateCategoryPromos', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    if (!res.success) alert('Lưu khuyến mãi danh mục thất bại');
                    else location.reload();
                }).catch(()=> alert('Lỗi mạng'));
        });
    });

    document.querySelectorAll('.cat-promo-percent').forEach(input => {
        input.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const toggle = document.querySelector('.cat-promo-toggle[data-id="' + id + '"]');
            const payload = {};
            payload[id] = { is_promo: toggle && toggle.checked ? 1 : 0, discount_percent: parseInt(this.value) || 0 };

            const fd = new FormData();
            fd.append('categories', JSON.stringify(payload));

            fetch('index.php?controller=admin&action=updateCategoryPromos', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    if (!res.success) alert('Lưu phần trăm thất bại');
                    else location.reload();
                }).catch(()=> alert('Lỗi mạng'));
        });
    });

    // Delete Product
    document.querySelectorAll('.delete-product').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
                const productId = this.getAttribute('data-id');
                
                fetch('index.php?page=admin&action=delete-product', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + productId
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        });
    });

    // Delete User
    document.querySelectorAll('.delete-user').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Bạn có chắc chắn muốn xóa khách hàng này?')) {
                const userId = this.getAttribute('data-id');
                
                fetch('index.php?page=admin&action=delete-user', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + userId
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        });
    });

    // Delete Order
    document.querySelectorAll('.delete-order').forEach(button => {
        button.addEventListener('click', function() {
            const orderId = this.getAttribute('data-id');
            
            fetch('index.php?page=admin&action=delete-order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id=' + orderId
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    location.reload();
                }
            });
        });
    });

    // Update Order Status
    document.querySelectorAll('.order-status-select').forEach(select => {
        select.addEventListener('change', function() {
            const orderId = this.getAttribute('data-id');
            const status = this.value;
            
            fetch('index.php?page=admin&action=update-order-status', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + orderId + '&status=' + status
            })
            .then(r => r.json())
            .then(data => {
                if(!data.success) {
                    alert('Lỗi: ' + data.message);
                    location.reload(); // Revert change if failed
                }
            });
        });
    });

    // Quantity Controls for Cart
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.name.match(/\[(\d+)\]/)[1];
            const quantity = this.value;
            
            if (quantity < 1) {
                this.value = 1;
            }
        });
    });

    // Edit Product - open modal and populate
    document.querySelectorAll('.edit-product').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            fetch('index.php?page=admin&action=get-product&id=' + productId)
                .then(resp => resp.json())
                .then(product => {
                    if (!product) return alert('Không tải được sản phẩm');
                    
                    // Set form values using correct field names
                    document.getElementById('edit_id').value = product.id;
                    document.getElementById('edit_name').value = product.name;
                    document.getElementById('edit_price').value = product.price;
                    document.getElementById('edit_description').value = product.description || '';
                    document.getElementById('edit_stock_quantity').value = product.stock_quantity;
                    document.getElementById('edit_discount_percent').value = product.discount_percent || 0;
                    document.getElementById('current_image').value = product.image || '';
                    
                    if (document.getElementById('edit_category_id')) {
                        if (product.category_id && product.category_id !== '') {
                            document.getElementById('edit_category_id').value = product.category_id;
                            if (document.getElementById('edit_discount_percent_div')) {
                                document.getElementById('edit_discount_percent_div').style.display = 'none';
                            }
                        } else if (product.is_promo == 1 || product.is_promo === '1') {
                            document.getElementById('edit_category_id').value = -1;
                            if (document.getElementById('edit_discount_percent_div')) {
                                document.getElementById('edit_discount_percent_div').style.display = 'block';
                            }
                        } else {
                            document.getElementById('edit_category_id').value = '';
                            if (document.getElementById('edit_discount_percent_div')) {
                                document.getElementById('edit_discount_percent_div').style.display = 'none';
                            }
                        }
                    }

                    const modalEl = document.getElementById('editProductModal');
                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                })
                .catch(err => {
                    console.error('Error loading product:', err);
                    alert('Lỗi khi tải sản phẩm');
                });
        });
    });

    // Submit edit product
    const editProductForm = document.getElementById('editProductForm');
    if (editProductForm) {
        editProductForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!this.checkValidity()) {
                this.reportValidity();
                return;
            }

            const formData = new FormData(this);
            fetch('index.php?page=admin&action=update-product', {
                method: 'POST',
                body: formData
            })
            .then(async r => {
                const text = await r.text();
                let data = null;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    const first = text.indexOf('{');
                    const last = text.lastIndexOf('}');
                    if (first !== -1 && last !== -1 && last > first) {
                        try { data = JSON.parse(text.slice(first, last + 1)); } catch (e2) { data = null; }
                    }
                }

                if (data) {
                    alert(data.success ? 'Cập nhật thành công' : (data.message || 'Cập nhật thất bại'));
                    if (data.success) location.reload();
                } else {
                    console.error('Update product non-JSON response', text);
                    alert('Lỗi server. Kiểm tra console để biết chi tiết.');
                }
            })
            .catch(err => {
                console.error('Update product error', err);
                alert('Lỗi mạng hoặc server. Kiểm tra console.');
            });
        });
    }

    // Save category promotions (admin)
    const saveCategoryPromosBtn = document.getElementById('saveCategoryPromos');
    if (saveCategoryPromosBtn) {
        saveCategoryPromosBtn.addEventListener('click', function() {
            const rows = document.querySelectorAll('.cat-promo-percent');
            const payload = {};
            rows.forEach(input => {
                const id = input.getAttribute('data-id');
                const percent = parseInt(input.value) || 0;
                const isChecked = !!document.querySelector('.cat-promo-toggle[data-id="' + id + '"]').checked;
                payload[id] = { is_promo: isChecked ? 1 : 0, discount_percent: percent };
            });

            const fd = new FormData();
            fd.append('categories', JSON.stringify(payload));

            fetch('index.php?controller=admin&action=updateCategoryPromos', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                alert(res.success ? 'Lưu thành công' : 'Lưu thất bại');
                if (res.success) location.reload();
            });
        });
    }

    // Update Order Status via dropdown
    document.querySelectorAll('.update-status').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const orderId = this.getAttribute('data-id');
            const status = this.getAttribute('data-status');
            
            // Map status to display text and color
            const statusMap = {
                'pending': { text: 'Chờ xử lý', class: 'bg-warning text-dark' },
                'processing': { text: 'Đang xử lý', class: 'bg-info text-white' },
                'shipped': { text: 'Đã gửi', class: 'bg-primary text-white' },
                'delivered': { text: 'Đã giao', class: 'bg-success' },
                'cancelled': { text: 'Hủy', class: 'bg-danger' }
            };
            
            const newStatus = statusMap[status];
            
            fetch('index.php?page=admin&action=update-order-status', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + orderId + '&status=' + status
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    // Update the badge in the button without reloading
                    const container = document.querySelector('.status-container[data-id="' + orderId + '"]');
                    if (container) {
                        const badge = container.querySelector('.status-badge');
                        if (badge && newStatus) {
                            // Remove all status classes and add new ones
                            badge.className = 'badge status-badge ' + newStatus.class;
                            badge.textContent = newStatus.text;
                        }
                    }
                    alert('Cập nhật trạng thái thành công');
                } else {
                    alert('Lỗi: ' + (data.message || 'Không thể cập nhật trạng thái'));
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Lỗi mạng');
            });
        });
    });

    // Delete Order from user profile
    document.querySelectorAll('.delete-user-order').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Bạn có chắc chắn muốn xóa đơn hàng này?')) {
                const orderId = this.getAttribute('data-id');
                
                fetch('index.php?page=profile&action=delete-order', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id=' + orderId
                })
                .then(r => r.json())
                .then(data => {
                    alert(data.message);
                    if(data.success) {
                        location.reload();
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    alert('Lỗi mạng');
                });
            }
        });
    });
});
