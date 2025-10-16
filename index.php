<?php
session_start();
require_once __DIR__ . "/../app/models/Product.php";
require_once __DIR__ . "/../app/models/Cart.php";

$productModel = new Product();
$categories = $productModel->getAllCategories();
$featuredProducts = $productModel->getFeaturedProducts(8);

// Initialize cart
$cart = new Cart();
$cartCount = $cart->getTotalItems();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CROCHETSTORE - Handmade Crochet Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-card { transition: transform 0.2s; }
        .product-card:hover { transform: translateY(-2px); }
    </style>
</head>
<body>
    <!-- Navigation - Simplified -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">CROCHETSTORE</a>
            
            <div class="navbar-nav ms-auto">
                <a href="cart.php" class="nav-link position-relative">
                    Cart
                    <?php if ($cartCount > 0): ?>
                        <span class="badge bg-danger"><?php echo $cartCount; ?></span>
                    <?php endif; ?>
                </a>
                <a href="products.php" class="nav-link">All Products</a>
            </div>
        </div>
    </nav>

    <!-- Rest of the content remains the same -->
    <!-- Hero Section -->
    <div class="bg-primary text-white text-center py-5">
        <div class="container">
            <h1>Handmade Crochet Products</h1>
            <p>Beautiful handmade items crafted with love</p>
        </div>
    </div>

    <!-- Categories -->
    <div class="container py-4">
        <h3 class="text-center mb-4">Categories</h3>
        <div class="row">
            <?php foreach ($categories as $category): ?>
            <div class="col-md-2 col-6 mb-3">
                <a href="category.php?category=<?php echo $category['slug']; ?>" class="text-decoration-none">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6 class="card-title"><?php echo $category['name']; ?></h6>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Featured Products -->
    <div class="container py-4">
        <h3 class="text-center mb-4">Featured Products</h3>
        <div class="row">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card product-card h-100">
                    <div class="card-body">
                        <h6 class="card-title"><?php echo $product['name']; ?></h6>
                        <p class="card-text text-muted small"><?php echo substr($product['description'], 0, 60); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h6 text-primary">₹<?php echo $product['price']; ?></span>
                            <a href="product-detail.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p>&copy; 2024 CROCHETSTORE</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>