<?php
require_once __DIR__ . "/../app/models/DB.php";
require_once __DIR__ . "/../app/models/Product.php";

try {
    // Test DB connection
    $db = DB::getInstance()->getConnection();
    echo "✅ Database connection successful!<br>";
    
    // Test Product class
    $productModel = new Product();
    $categories = $productModel->getAllCategories();
    echo "✅ Categories loaded: " . count($categories) . "<br>";
    
    $products = $productModel->getAllProducts(3);
    echo "✅ Products loaded: " . count($products) . "<br>";
    
    // Display sample data
    echo "<h3>Sample Categories:</h3>";
    foreach ($categories as $cat) {
        echo "- {$cat['name']} ({$cat['slug']})<br>";
    }
    
    echo "<h3>Sample Products:</h3>";
    foreach ($products as $prod) {
        echo "- {$prod['name']} - ₹{$prod['price']}<br>";
    }
    
    echo "<br>🎉 All tests passed! You're ready to build your crochet store.";
    
} catch (Exception $e) {
    echo "❌ Test failed: " . $e->getMessage();
}
?>