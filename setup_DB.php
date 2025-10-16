<?php
require_once __DIR__ . "/../app/models/DB.php";

$db = DB::getInstance()->getConnection();

try {
    $db->exec("SET FOREIGN_KEY_CHECKS = 0");

    // Remove users and admins from tables list
    $tables = ['order_items','orders','products','categories'];
    foreach ($tables as $table) {
        $db->exec("DROP TABLE IF EXISTS $table");
    }

    $db->exec("SET FOREIGN_KEY_CHECKS = 1");

    // Create categories table (no changes)
    $db->exec("
        CREATE TABLE categories (
            category_id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            slug VARCHAR(100) UNIQUE
        )
    ");

    // Create products table (no changes)
    $db->exec("
        CREATE TABLE products (
            product_id INT AUTO_INCREMENT PRIMARY KEY,
            category_id INT NOT NULL,
            name VARCHAR(150) NOT NULL,
            description TEXT,
            price DECIMAL(10,2) NOT NULL,
            image VARCHAR(255),
            stock INT DEFAULT 0,
            featured BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE
        )
    ");

    // Remove admins table creation

    // Create orders table (remove user_id reference)
    $db->exec("
        CREATE TABLE orders (
            order_id INT AUTO_INCREMENT PRIMARY KEY,
            customer_name VARCHAR(100),
            email VARCHAR(100),
            phone VARCHAR(20),
            address TEXT,
            total_amount DECIMAL(10,2),
            razorpay_payment_id VARCHAR(100),
            razorpay_order_id VARCHAR(100),
            payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Create order_items table (no changes)
    $db->exec("
        CREATE TABLE order_items (
            item_id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT,
            product_id INT,
            quantity INT,
            price DECIMAL(10,2),
            FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
        )
    ");

    // Insert categories (no changes)
    $categories = [
        ['Keychains', 'Beautiful handmade crochet keychains', 'keychains'],
        ['Dresses', 'Elegant crochet dresses and outfits', 'dresses'],
        ['Home Decor', 'Crochet home decoration items', 'home-decor'],
        ['Accessories', 'Crochet bags, hats and accessories', 'accessories'],
        ['Amigurumi', 'Crochet stuffed toys and characters', 'amigurumi']
    ];

    $stmt = $db->prepare("INSERT INTO categories (name, description, slug) VALUES (?, ?, ?)");
    foreach ($categories as $category) {
        $stmt->execute($category);
    }

    // Remove admin insertion

    // Insert sample products (no changes)
    $products = [
        [1, 'Flower Keychain', 'Beautiful flower shaped crochet keychain', 5.99, 'keychain1.jpg', 50, 1],
        [1, 'Animal Keychain Set', 'Set of 3 animal keychains', 12.99, 'keychain2.jpg', 30, 1],
        [2, 'Summer Crochet Dress', 'Light and comfortable summer dress', 45.99, 'dress1.jpg', 15, 1],
        [2, 'Boho Style Top', 'Bohemian style crochet top', 25.99, 'dress2.jpg', 20, 0],
        [3, 'Crochet Wall Hanging', 'Macrame style wall decoration', 35.99, 'decor1.jpg', 10, 1],
        [3, 'Plant Hangers Set', 'Set of 2 plant hangers', 18.99, 'decor2.jpg', 25, 0],
        [4, 'Crochet Tote Bag', 'Handmade tote bag with floral patterns', 32.99, 'bag1.jpg', 12, 1],
        [4, 'Winter Beanie', 'Warm crochet beanie for winter', 15.99, 'hat1.jpg', 30, 1],
        [5, 'Teddy Bear', 'Soft crochet teddy bear', 22.99, 'toy1.jpg', 8, 1],
        [5, 'Animal Plushies', 'Cute animal plush collection', 28.99, 'toy2.jpg', 15, 1]
    ];

    $stmt = $db->prepare("INSERT INTO products (category_id, name, description, price, image, stock, featured) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($products as $product) {
        $stmt->execute($product);
    }

    echo "✅ Database setup completed successfully!<br>";
    echo "📊 Categories: 5<br>";
    echo "🛍️ Products: 10<br>";

} catch (PDOException $e) {
    die("❌ Database setup failed: " . $e->getMessage());
}
?>