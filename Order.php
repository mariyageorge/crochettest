<?php
require_once "DB.php";

class Order {
    private $db;
    
    public function __construct() {
        $this->db = DB::getInstance()->getConnection();
    }
    
    public function createOrder($orderData, $cartItems) {
        try {
            $this->db->beginTransaction();
            
            // Insert order
            $sql = "INSERT INTO orders (customer_name, email, phone, address, total_amount) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $orderData['customer_name'],
                $orderData['email'],
                $orderData['phone'],
                $orderData['address'],
                $orderData['total_amount']
            ]);
            
            $orderId = $this->db->lastInsertId();
            
            // Insert order items
            $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                    VALUES (?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            
            foreach ($cartItems as $item) {
                $stmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['quantity'],
                    $item['price']
                ]);
            }
            
            $this->db->commit();
            return $orderId;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function updatePaymentStatus($orderId, $razorpayPaymentId, $status = 'paid') {
        $sql = "UPDATE orders SET razorpay_payment_id = ?, payment_status = ? WHERE order_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$razorpayPaymentId, $status, $orderId]);
    }
    
    public function getOrder($orderId) {
        $sql = "SELECT * FROM orders WHERE order_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetch();
    }
    
    public function getOrderItems($orderId) {
        $sql = "SELECT oi.*, p.name, p.image 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.product_id 
                WHERE oi.order_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
    
    public function getAllOrders() {
        $stmt = $this->db->query("SELECT * FROM orders ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
}
?>