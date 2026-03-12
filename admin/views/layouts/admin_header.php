<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Shop Linh Kiện</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        
        /* Sidebar Styling */
        .admin-sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            padding-top: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        
        .admin-sidebar h2 {
            color: #fff;
            padding: 15px 20px;
            font-size: 20px;
            border-bottom: 2px solid #1abc9c;
            margin-bottom: 20px;
        }
        
        .admin-sidebar .nav-item {
            margin: 0;
        }
        
        .admin-sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 20px;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }
        
        .admin-sidebar .nav-link:hover {
            background-color: #1abc9c;
            border-left-color: #fff;
            color: #fff;
        }
        
        .admin-sidebar .nav-link.active {
            background-color: #1abc9c;
            border-left-color: #fff;
            color: #fff;
            font-weight: bold;
        }
        
        .admin-sidebar .nav-link i {
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .admin-main {
            margin-left: 260px;
            flex: 1;
            padding: 20px;
        }
        
        .admin-header-top {
            background: #fff;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-header-top h1 {
            margin: 0;
            color: #2c3e50;
            font-size: 24px;
        }
        
        .admin-header-top .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-header-top .user-info a {
            color: #1abc9c;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .admin-header-top .user-info a:hover {
            background-color: #1abc9c;
            color: #fff;
        }
        
        /* Content Cards */
        .admin-content {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .card-dashboard {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .card-dashboard:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        /* Scrollbar styling */
        .admin-sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .admin-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: #1abc9c;
            border-radius: 3px;
        }
        
        .admin-sidebar::-webkit-scrollbar-thumb:hover {
            background: #16a085;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 200px;
            }
            
            .admin-main {
                margin-left: 200px;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <h2><i class="fas fa-cog"></i> Admin</h2>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo (!isset($_GET['action']) || $_GET['action'] === 'dashboard') ? 'active' : ''; ?>" 
                   href="index.php?page=admin">
                    <i class="fas fa-chart-line"></i> Tổng quan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['action']) && $_GET['action'] === 'products') ? 'active' : ''; ?>" 
                   href="index.php?page=admin&action=products">
                    <i class="fas fa-box"></i> Quản lý sản phẩm
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['action']) && $_GET['action'] === 'customers') ? 'active' : ''; ?>" 
                   href="index.php?page=admin&action=customers">
                    <i class="fas fa-users"></i> Quản lý khách hàng
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['action']) && $_GET['action'] === 'orders') ? 'active' : ''; ?>" 
                   href="index.php?page=admin&action=orders">
                    <i class="fas fa-shopping-cart"></i> Đơn hàng
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['action']) && $_GET['action'] === 'categories') ? 'active' : ''; ?>" 
                   href="index.php?page=admin&action=categories">
                    <i class="fas fa-list"></i> Danh mục
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=change-password">
                    <i class="fas fa-key"></i> Đổi mật khẩu
                </a>
            </li>
            <li class="nav-item border-top mt-3 pt-3">
                <a class="nav-link" href="index.php?page=logout">
                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <div class="admin-header-top">
            <div>
                <h1>
                    <?php 
                        $action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';
                        $titles = [
                            'dashboard' => 'Tổng quan hệ thống',
                            'products' => 'Quản lý sản phẩm',
                            'customers' => 'Quản lý khách hàng',
                            'orders' => 'Đơn hàng',
                            'categories' => 'Danh mục sản phẩm'
                        ];
                        echo isset($titles[$action]) ? $titles[$action] : 'Admin';
                    ?>
                </h1>
            </div>
            <div class="user-info">
                <span>Chào, <strong><?php echo htmlspecialchars($_SESSION['user']['full_name'] ?? 'Admin'); ?></strong></span>
                <a href="index.php?page=logout"><i class="fas fa-sign-out-alt"></i> Thoát</a>
            </div>
        </div>

        <div class="admin-content">
