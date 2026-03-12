<?php
require_once __DIR__ . '/../config/database.php';

class Review {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function addReview($productId, $userId, $rating, $comment) {
        try {
            $query = "INSERT INTO reviews (product_id, user_id, rating, comment) 
                     VALUES (:product_id, :user_id, :rating, :comment)
                     ON DUPLICATE KEY UPDATE 
                        rating = :rating,
                        comment = :comment,
                        created_at = CURRENT_TIMESTAMP";
            
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                ':product_id' => $productId,
                ':user_id' => $userId,
                ':rating' => $rating,
                ':comment' => $comment
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getProductReviews($productId) {
        $query = "SELECT r.*, u.full_name, u.username 
                 FROM reviews r 
                 JOIN users u ON r.user_id = u.id 
                 WHERE r.product_id = :product_id 
                 ORDER BY r.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetchAll();
    }

    public function getAverageRating($productId) {
        $query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
                 FROM reviews 
                 WHERE product_id = :product_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetch();
    }

    public function getUserReview($productId, $userId) {
        $query = "SELECT * FROM reviews 
                 WHERE product_id = :product_id AND user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':product_id' => $productId,
            ':user_id' => $userId
        ]);
        return $stmt->fetch();
    }

    public function deleteReview($reviewId) {
        $query = "DELETE FROM reviews WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':id' => $reviewId]);
    }
}
