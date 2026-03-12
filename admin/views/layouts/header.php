<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : ''; ?>thegioilinhkien</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Header Top -->
<header>
    <div class="header-top">
        <div class="container header-main">
            <!-- Logo -->
            <a href="index.php?page=home" class="logo">
                <span style="color: #fff"><i>THEGIOILINHKIEN</i></span>
            </a>

            <!-- Search -->
            <div class="search-box">
                <form action="index.php" method="GET">
                    <input type="hidden" name="page" value="products">
                    <input type="text" name="search" placeholder="Bạn tìm gì hôm nay? (Ví dụ: Màn hình iPhone 13...)" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit" style="position: absolute; right: 5px; top: 5px; border: none; background: none; color: #333;"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <!-- Actions -->
            <div class="header-actions d-flex align-items-center">
                <a href="index.php?page=cart">
                    <i class="fas fa-shopping-cart"></i> Giỏ hàng
                    <?php $cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                    <span id="cart-count-badge" class="badge bg-danger rounded-pill" style="<?php echo $cartCount > 0 ? '' : 'display:none'; ?>"><?php echo $cartCount; ?></span>
                </a>
                <?php if(isset($_SESSION['user'])): ?>
                    <div class="dropdown d-inline-block">
                        <a href="#" class="dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user"></i> 
                            <?php
                                // Ưu tiên hiển thị Tên đầy đủ, nếu không có thì dùng Tên đăng nhập
                                $displayName = !empty($_SESSION['user']['full_name']) 
                                               ? $_SESSION['user']['full_name'] 
                                               : ($_SESSION['user']['username'] ?? 'Tài khoản');
                                echo htmlspecialchars($displayName);
                            ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="index.php?page=profile"><i class="fas fa-id-card me-2"></i> Hồ sơ cá nhân</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="index.php?page=logout"><i class="fas fa-sign-out-alt me-2"></i> Đăng xuất</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="index.php?page=login"><i class="fas fa-user"></i> Đăng nhập</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Navigation -->
    <nav class="main-nav">
        <div class="container">
            <ul>
                <li><a href="index.php?page=home"><i class="fas fa-home"></i> Trang chủ</a></li>
                <li><a href="index.php?page=products&category=1"><i class="fas fa-mobile-alt"></i> Màn hình</a></li>
                <li><a href="index.php?page=products&category=2"><i class="fas fa-battery-full"></i> Pin</a></li>
                <li><a href="index.php?page=products&category=3"><i class="fas fa-shield"></i> Vỏ - Khung</a></li>
                <li><a href="index.php?page=products&category=5"><i class="fas fa-headphones"></i> Phụ kiện</a></li>
                <li><a href="index.php?page=promo"><i class="fas fa-tags"></i> Khuyến mãi</a></li>
            </ul>
        </div>
    </nav>
</header>
<main class="py-4">