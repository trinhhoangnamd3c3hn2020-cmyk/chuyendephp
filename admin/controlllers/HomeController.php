<?php
require_once 'models/Product.php';
require_once 'models/Review.php';

class HomeController {
    private $productModel;
    private $reviewModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->reviewModel = new Review();
    }

    public function index() {
        // Lấy tất cả danh mục để hiển thị trên trang chủ
        $categories = $this->productModel->getAllCategories();

        // Get a larger recent set so we can choose featured (prefer non-promo)
        $recent = $this->productModel->getAllProducts(50);

        // Prefer non-promo products for featured/new collection
        $nonPromo = array_values(array_filter($recent, function($p) {
            return empty($p['is_promo']) || $p['is_promo'] == 0;
        }));
        $promoFromRecent = array_values(array_filter($recent, function($p) {
            return !empty($p['is_promo']) && $p['is_promo'] == 1;
        }));

        $itemsNeeded = 10;
        $featuredProducts = array_slice($nonPromo, 0, $itemsNeeded);
        if (count($featuredProducts) < $itemsNeeded) {
            $toAdd = array_slice($promoFromRecent, 0, $itemsNeeded - count($featuredProducts));
            $featuredProducts = array_merge($featuredProducts, $toAdd);
        }

        // Add rating info to featured products
        foreach ($featuredProducts as &$product) {
            $ratingInfo = $this->reviewModel->getAverageRating($product['id']);
            $product['avg_rating'] = $ratingInfo['avg_rating'] ?? 0;
            $product['review_count'] = $ratingInfo['review_count'] ?? 0;
        }

        // Promo section: explicit promo products (site-wide)
        $promoProducts = $this->productModel->getPromotionProducts(10);

        include 'views/home/index.php';
    }
}
?>
