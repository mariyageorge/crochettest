<?php
require_once "DB.php";

class Product {
    private $db;
    
    public function __construct() {
        $this->db = DB::getInstance()->getConnection();
    }
    
    public function getAllProducts($limit = null) {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM products p 
                JOIN categories c ON p.category_id = c.category_id 
                ORDER BY p.created_at DESC";
        
        if ($limit) {
            $stmt = $this->db->prepare($sql . " LIMIT ?");
            $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        }
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getProductsByCategory($category_slug) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.category_id 
                WHERE c.slug = ? 
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$category_slug]);
        return $stmt->fetchAll();
    }
    
    public function getProductById($id) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.category_id 
                WHERE p.product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getFeaturedProducts($limit = 6) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.category_id 
                WHERE p.featured = 1 
                ORDER BY p.created_at DESC 
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function searchProducts($keyword, $category = null) {
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.category_id 
                WHERE (p.name LIKE ? OR p.description LIKE ?)";
        $params = ["%$keyword%", "%$keyword%"];
        
        if ($category) {
            $sql .= " AND c.slug = ?";
            $params[] = $category;
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function addProduct($data) {
        $sql = "INSERT INTO products (category_id, name, description, price, image, stock, featured) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['category_id'], $data['name'], $data['description'], 
            $data['price'], $data['image'], $data['stock'], $data['featured']
        ]);
    }
    
    public function updateProduct($id, $data) {
        $sql = "UPDATE products SET category_id = ?, name = ?, description = ?, 
                price = ?, image = ?, stock = ?, featured = ? 
                WHERE product_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['category_id'], $data['name'], $data['description'], 
            $data['price'], $data['image'], $data['stock'], $data['featured'], $id
        ]);
    }
    
    public function deleteProduct($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE product_id = ?");
        return $stmt->execute([$id]);
    }
    
    public function getAllCategories() {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll();
    }
    
    public function updateStock($productId, $quantity) {
        $sql = "UPDATE products SET stock = stock - ? WHERE product_id = ? AND stock >= ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quantity, $productId, $quantity]);
    }
}
?>