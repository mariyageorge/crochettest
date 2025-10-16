<?php
session_start();
require_once __DIR__ . "/../app/models/Cart.php";
require_once __DIR__ . "/../app/models/User.php";

$cart = new Cart();
$user = new User();

if ($cart->isEmpty()) {
    header("Location: cart.php");
    exit;
}

$errors = [];
if ($_POST) {
    $customer_name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    // Validation
    if (empty($customer_name)) $errors[] = "Name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($phone)) $errors[] = "Phone is required";
    if (empty($address)) $errors[] = "Address is required";
    
    if (empty($errors)) {
        // For now, just show order summary
        // In real implementation, you'd integrate with Razorpay here
        $orderData = [
            'customer_name' => $customer_name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'total_amount' => $cart->getTotal()
        ];
        
        $_SESSION['order_data'] = $orderData;
        header("Location: order-summary.php");
        exit;
    }
}

$cartItems = $cart->getCartItems();
$total = $cart->getTotal();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - CROCHETSTORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">CROCHETSTORE</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Checkout</h2>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <div><?php echo $error; ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="customer_name" class="form-control" 
                                           value="<?php echo $_POST['customer_name'] ?? ''; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" 
                                           value="<?php echo $_POST['email'] ?? ''; ?>" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone *</label>
                                    <input type="text" name="phone" class="form-control" 
                                           value="<?php echo $_POST['phone'] ?? ''; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Address *</label>
                                    <textarea name="address" class="form-control" required><?php echo $_POST['address'] ?? ''; ?></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Continue to Payment</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span><?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)</span>
                                <span>₹<?php echo $item['price'] * $item['quantity']; ?></span>
                            </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total:</strong>
                            <strong>₹<?php echo $total; ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>