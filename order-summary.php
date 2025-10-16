<?php
session_start();
require_once __DIR__ . "/../app/models/Cart.php";

$cart = new Cart();

if (empty($_SESSION['order_data']) || $cart->isEmpty()) {
    header("Location: checkout.php");
    exit;
}

$orderData = $_SESSION['order_data'];
$cartItems = $cart->getCartItems();
$total = $cart->getTotal();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary - CROCHETSTORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">CROCHETSTORE</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Order Summary</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Note:</strong> Payment integration with Razorpay would be implemented here in a real application.
                        </div>
                        
                        <h5>Customer Information</h5>
                        <p><strong>Name:</strong> <?php echo $orderData['customer_name']; ?></p>
                        <p><strong>Email:</strong> <?php echo $orderData['email']; ?></p>
                        <p><strong>Phone:</strong> <?php echo $orderData['phone']; ?></p>
                        <p><strong>Address:</strong> <?php echo $orderData['address']; ?></p>
                        
                        <hr>
                        
                        <h5>Order Details</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                <tr>
                                    <td><?php echo $item['name']; ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>₹<?php echo $item['price']; ?></td>
                                    <td>₹<?php echo $item['price'] * $item['quantity']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div class="text-end">
                            <h4>Total Amount: ₹<?php echo $total; ?></h4>
                        </div>
                        
                        <div class="mt-4">
                            <a href="index.php" class="btn btn-primary">Return to Home</a>
                            <a href="cart.php" class="btn btn-secondary">Back to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php
    // Clear cart and session data after showing summary
    $cart->clearCart();
    unset($_SESSION['order_data']);
    ?>
</body>
</html>