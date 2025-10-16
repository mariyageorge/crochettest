<?php
session_start();
require_once __DIR__ . "/../app/models/Product.php";
require_once __DIR__ . "/../app/models/Cart.php";

$productModel = new Product();
$cart = new Cart();

$product_id = $_GET['id'] ?? 0;
$product = $productModel->getProductById($product_id);

if (!$product) {
    header("Location: products.php");
    exit;
}

// Add to cart functionality
if ($_POST && isset($_POST['add_to_cart'])) {
    $quantity = $_POST['quantity'] ?? 1;
    if ($cart->addToCart($product_id, $quantity)) {
        $message = "Product added to cart!";
    } else {
        $error = "Failed to add product to cart";
    }
}

$cartCount = $cart->getTotalItems();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - CROCHETSTORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">CROCHETSTORE</a>
            <div class="navbar-nav ms-auto">
                <a href="cart.php" class="nav-link">Cart (<?php echo $cartCount; ?>)</a>
                <a href="product.php" class="nav-link">All Products</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <img src="images/<?php echo $product['image']; ?>" class="img-fluid" alt="<?php echo $product['name']; ?>" 
                             style="max-height: 400px; object-fit: cover;">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h2><?php echo $product['name']; ?></h2>
                        <p class="text-muted">Category: <?php echo $product['category_name']; ?></p>
                        <p><?php echo $product['description']; ?></p>
                        
                        <div class="mb-3">
                            <h3 class="text-primary">₹<?php echo $product['price']; ?></h3>
                            <p class="text-muted">Stock: <?php echo $product['stock']; ?> available</p>
                        </div>

                        <?php if (isset($message)): ?>
                            <div class="alert alert-success"><?php echo $message; ?></div>
                        <?php endif; ?>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Quantity:</label>
                                    <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                </div>
                            </div>
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg">Add to Cart</button>
<a href="product-detail.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View</a>                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>