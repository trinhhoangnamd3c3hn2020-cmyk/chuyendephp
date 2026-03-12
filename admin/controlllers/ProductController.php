<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'models/Product.php';
require_once 'models/Review.php';

class ProductController {
    private $productModel;
    private $reviewModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->reviewModel = new Review();
    }

    // Trang 2: Danh sách sản phẩm
    public function index() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        $selectedCategory = isset($_GET['category']) ? (int)$_GET['category'] : null;
        $currentPage = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        if ($currentPage < 1) $currentPage = 1;
        
        $itemsPerPage = 12;
        $promoOnly = isset($_GET['promo']) && $_GET['promo'] == '1';
        
        // Lấy danh sách danh mục
        $categories = $this->productModel->getAllCategories();
        
        // Lấy sản phẩm và phân trang theo danh mục hoặc tất cả
        if ($search) {
            $products = $this->productModel->searchProducts($search, $currentPage, $itemsPerPage);
            $totalProducts = $this->productModel->countSearchProducts($search);
        } elseif ($selectedCategory) {
            if ($promoOnly) {
                $all = $this->productModel->getProductsByCategory($selectedCategory);
                $promoFiltered = array_values(array_filter($all, function($p) {
                    $isPromo = isset($p['is_promo']) && ($p['is_promo'] == 1 || $p['is_promo'] === '1');
                    $hasDiscount = isset($p['discount_percent']) && (int)$p['discount_percent'] > 0;
                    return $isPromo || $hasDiscount;
                }));
                $totalProducts = count($promoFiltered);
                $offset = ($currentPage - 1) * $itemsPerPage;
                $products = array_slice($promoFiltered, $offset, $itemsPerPage);
            } else {
                $products = $this->productModel->getProductsByCategoryPaginated($selectedCategory, $currentPage, $itemsPerPage);
                $totalProducts = $this->productModel->countProductsByCategory($selectedCategory);
            }
        } else {
            $products = $this->productModel->getProductsShopPaginated($currentPage, $itemsPerPage);
            $totalProducts = $this->productModel->countAllProducts();
        }
        
        $totalPages = ceil($totalProducts / $itemsPerPage);
        
        include 'views/products/index.php';
    }

    // Trang 5: Chi tiết sản phẩm
    public function detail() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $product = $this->productModel->getProductById($id);
            
            if ($product) {
                // Xử lý thêm review
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_review'])) {
                    if (!isset($_SESSION['user'])) {
                        header('Location: index.php?page=login');
                        exit;
                    }
                    
                    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
                    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
                    
                    if ($rating >= 1 && $rating <= 5) {
                        $this->reviewModel->addReview($id, $_SESSION['user']['id'], $rating, $comment);
                    }
                }

                $pageTitle = $product['name'];
                
                // Lấy reviews và rating trung bình
                $reviews = $this->reviewModel->getProductReviews($id);
                $ratingInfo = $this->reviewModel->getAverageRating($id);
                $userReview = null;
                if (isset($_SESSION['user'])) {
                    $userReview = $this->reviewModel->getUserReview($id, $_SESSION['user']['id']);
                }
                
                // fetch related products (same category)
                $related = [];
                if (!empty($product['category_id'])) {
                    $related = $this->productModel->getRelatedProducts($product['category_id'], $product['id'], 4);
                } else {
                    // Nếu không có category, lấy 4 sản phẩm khác bất kỳ
                    $allProducts = $this->productModel->getAllProducts();
                    $related = array_filter($allProducts, function($p) use ($id) {
                        return $p['id'] != $id;
                    });
                    $related = array_slice(array_values($related), 0, 4);
                }
                // ensure at most 4 items (defensive in case model returned more)
                $related = array_slice($related, 0, 4);
                include 'views/products/detail.php';
            } else {
                header('Location: index.php?page=products');
            }
        } else {
            header('Location: index.php?page=products');
        }
    }

    // Trang: Thời trang khuyến mãi (tách riêng)
    public function promo() {
        $itemsPerPage = 12;
        $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        // Load categories for sidebar
        $categories = $this->productModel->getAllCategories();

        // Tìm danh mục "Phụ kiện" để làm mặc định nếu có
        $selectedCategory = null;
        foreach ($categories as $cat) {
            if (trim($cat['name']) === 'Phụ kiện') {
                $selectedCategory = (int)$cat['id'];
                break;
            }
        }

        // If user passed a category explicitly, respect it
        if (isset($_GET['category']) && (int)$_GET['category'] > 0) {
            $selectedCategory = (int)$_GET['category'];
        }

        // If no category found, show site-wide promo products (from getPromotionProducts)
        if ($selectedCategory) {
            $all = $this->productModel->getProductsByCategory($selectedCategory);
            $promoFiltered = array_values(array_filter($all, function($p) {
                $isPromo = isset($p['is_promo']) && ($p['is_promo'] == 1 || $p['is_promo'] === '1');
                $hasDiscount = isset($p['discount_percent']) && (int)$p['discount_percent'] > 0;
                return $isPromo || $hasDiscount;
            }));
            // Also include global promo-marked products (those with is_promo=1 but no category)
            $globalPromos = $this->productModel->getPromotionProducts(1000);
            // Merge and deduplicate by id
            $combined = [];
            foreach (array_merge($promoFiltered, $globalPromos) as $p) {
                $combined[$p['id']] = $p;
            }
            $combined = array_values($combined);
            $totalProducts = count($combined);
            $offset = ($currentPage - 1) * $itemsPerPage;
            $products = array_slice($combined, $offset, $itemsPerPage);
        } else {
            $products = $this->productModel->getPromotionProducts($itemsPerPage);
            $totalProducts = count($products);
        }

        $totalPages = $totalProducts ? ceil($totalProducts / $itemsPerPage) : 1;
        $isPromoPage = true;

        include 'views/products/index.php';
    }
}
