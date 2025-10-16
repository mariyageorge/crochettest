<?php
session_start();
require_once __DIR__ . "/../app/models/Cart.php";
require_once __DIR__ . "/../app/models/Product.php";

$cart = new Cart();
$productModel = new Product();

// Update quantities
if ($_POST && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $productId => $quantity) {
        $cart->updateQuantity($productId, $quantity);
    }
}

// Remove item
if ($_GET && isset($_GET['remove'])) {
    $cart->removeFromCart($_GET['remove']);
    header("Location: cart.php");
    exit;
}

// Clear cart
if ($_GET && isset($_GET['clear'])) {
    $cart->clearCart();
    header("Location: cart.php");
    exit;
}

$cartItems = $cart->getCartItems();
$total = $cart->getTotal();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - CROCHETSTORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">CROCHETSTORE</a>
            <div class="navbar-nav ms-auto">
                <a href="products.php" class="nav-link">Continue Shopping</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Shopping Cart</h2>
        
        <?php if ($cart->isEmpty()): ?>
            <div class="alert alert-info">
                Your cart is empty. <a href="products.php">Start shopping</a>
            </div>
        <?php else: ?>
            <form method="post">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $item): ?>
                            <tr>
                                <td><?php echo $item['name']; ?></td>
                                <td>₹<?php echo $item['price']; ?></td>
                                <td>
                                    <input type="number" name="quantities[<?php echo $item['product_id']; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" min="1" 
                                           max="<?php echo $item['stock']; ?>" class="form-control" style="width: 80px;">
                                </td>
                                <td>₹<?php echo $item['price'] * $item['quantity']; ?></td>
                                <td>
                                    <a href="cart.php?remove=<?php echo $item['product_id']; ?>" 
                                       class="btn btn-danger btn-sm">Remove</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="row">
                    <div class="col-md-8">
                        <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                        <a href="cart.php?clear=1" class="btn btn-warning">Clear Cart</a>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5>Cart Total: ₹<?php echo $total; ?></h5>
                                <a href="checkout.php" class="btn btn-primary w-100 mt-2">Proceed to Checkout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>