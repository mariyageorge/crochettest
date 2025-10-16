<?php
require_once "Product.php";

class Cart {
    private $items = [];
    
    public function __construct() {
        $this->loadCart();
    }
    
    private function loadCart() {
        if (isset($_SESSION['cart'])) {
            $this->items = $_SESSION['cart'];
        }
    }
    
    private function saveCart() {
        $_SESSION['cart'] = $this->items;
    }
    
    public function addToCart($productId, $quantity = 1) {
        $productModel = new Product();
        $product = $productModel->getProductById($productId);
        
        if (!$product) {
            return false;
        }
        
        if (isset($this->items[$productId])) {
            $this->items[$productId]['quantity'] += $quantity;
        } else {
            $this->items[$productId] = [
                'product_id' => $productId,
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => $quantity,
                'stock' => $product['stock']
            ];
        }
        
        $this->saveCart();
        return true;
    }
    
    public function updateQuantity($productId, $quantity) {
        if (isset($this->items[$productId])) {
            if ($quantity <= 0) {
                $this->removeFromCart($productId);
            } else {
                $this->items[$productId]['quantity'] = $quantity;
                $this->saveCart();
            }
        }
    }
    
    public function removeFromCart($productId) {
        if (isset($this->items[$productId])) {
            unset($this->items[$productId]);
            $this->saveCart();
        }
    }
    
    public function getCartItems() {
        return $this->items;
    }
    
    public function getTotal() {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }
    
    public function getTotalItems() {
        $count = 0;
        foreach ($this->items as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }
    
    public function clearCart() {
        $this->items = [];
        $this->saveCart();
    }
    
    public function isEmpty() {
        return empty($this->items);
    }
}
?>