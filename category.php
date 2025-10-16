<?php
session_start();
require_once __DIR__ . "/../app/models/Product.php";
require_once __DIR__ . "/../app/models/Cart.php";

$productModel = new Product();
$cart = new Cart();

$category_slug = $_GET['category'] ?? '';
$category_products = $productModel->getProductsByCategory($category_slug);
$categories = $productModel->getAllCategories();

// Get current category name
$current_category = '';
foreach ($categories as $cat) {
    if ($cat['slug'] == $category_slug) {
        $current_category = $cat['name'];
        break;
    }
}

$cartCount = $cart->getTotalItems();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_category; ?> - CROCHETSTORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">CROCHETSTORE</a>
            <div class="navbar-nav ms-auto">
                <a href="cart.php" class="nav-link">Cart (<?php echo $cartCount; ?>)</a>
                <a href="products.php" class="nav-link">All Products</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2><?php echo $current_category; ?></h2>
        
        <div class="row mt-4">
            <?php if (empty($category_products)): ?>
                <div class="col-12">
                    <div class="alert alert-info">No products found in this category.</div>
                </div>
            <?php else: ?>
                <?php foreach ($category_products as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="card-title"><?php echo $product['name']; ?></h6>
                            <p class="card-text text-muted small"><?php echo substr($product['description'], 0, 80); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h6 text-primary">₹<?php echo $product['price']; ?></span>
<a href="product-detail.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View</a>                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>