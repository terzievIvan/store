<?php
$host = "127.0.0.1";
$user = "root";
$pass = "root";
$port = 8889;

$conn = new mysqli($host, $user, $pass, "", $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$sql = "CREATE DATABASE IF NOT EXISTS automoto_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "Database created or exists.<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

$conn->select_db("automoto_db");

$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    isAdmin TINYINT(1) DEFAULT 0
)";
$conn->query($sql);

$passAdmin = password_hash('admin', PASSWORD_DEFAULT);
$conn->query("INSERT IGNORE INTO users (login, password, isAdmin) VALUES ('admin', '$passAdmin', 1)");
$passUser = password_hash('user', PASSWORD_DEFAULT);
$conn->query("INSERT IGNORE INTO users (login, password, isAdmin) VALUES ('user', '$passUser', 0)");

$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("DROP TABLE IF EXISTS order_items");
$conn->query("DROP TABLE IF EXISTS orders");
$conn->query("DROP TABLE IF EXISTS reviews");
$conn->query("DROP TABLE IF EXISTS wishlist");
$conn->query("DROP TABLE IF EXISTS product_variants");
$conn->query("DROP TABLE IF EXISTS products");
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    brand VARCHAR(100),
    description TEXT,
    image VARCHAR(255) DEFAULT NULL
)";
$conn->query($sql);

$sql = "CREATE TABLE IF NOT EXISTS product_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    sku VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";
$conn->query($sql);

$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('new', 'processing', 'completed', 'cancelled') DEFAULT 'new',
    address TEXT,
    payment_method VARCHAR(50),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
$conn->query($sql);

$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    variant_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE CASCADE
)";
$conn->query($sql);

$sql = "CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
$conn->query($sql);

$sql = "CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY (user_id, product_id)
)";
$conn->query($sql);

echo "Populating demo data...<br>";

// We assume images are copied into uploads folder via terminal
$products = [
    ['Premium Synthetic Motor Oil 5W-30', 'Оливи та рідини', 'Quantic', 'Повністю синтетична моторна олива для сучасних двигунів. Забезпечує максимальний захист.', 'premium_motor_oil_1777764594966.png'],
    ['High-Performance Sports Tire', 'Шини та диски', 'Pirelli', 'Спортивна шина з агресивним малюнком протектора для максимального зчеплення з дорогою.', 'performance_tire_1777764607047.png'],
    ['Carbon Fiber Moto Helmet', 'Екіпірування', 'MotoX', 'Преміальний карбоновий мотошолом з темним візором. Аеродинамічний дизайн.', 'motorcycle_helmet_1777764620684.png'],
    ['Гальмівні колодки керамічні', 'Запчастини', 'Brembo', 'Високоефективні керамічні гальмівні колодки для спортивної їзди.', null],
    ['Свічка запалювання Iridium', 'Запчастини', 'NGK', 'Іридієва свічка запалювання для покращеної ефективності згоряння палива.', null],
    ['Мотокуртка шкіряна', 'Екіпірування', 'Alpinestars', 'Надійна шкіряна куртка з вбудованим захистом для безпечної їзди.', null],
    ['Акумулятор 12V 60Ah', 'Електрика', 'Bosch', 'Надійний акумулятор з високим пусковим струмом.', null],
    ['Очисник двигуна', 'Автохімія', 'Liqui Moly', 'Ефективний засіб для очищення зовнішніх поверхонь двигуна від бруду та мастила.', null],
    ['Мото рукавиці', 'Екіпірування', 'Fox Racing', 'Легкі та міцні рукавиці для мотокросу.', null]
];

$stmtProduct = $conn->prepare("INSERT INTO products (title, category, brand, description, image) VALUES (?, ?, ?, ?, ?)");
$stmtVariant = $conn->prepare("INSERT INTO product_variants (product_id, sku, price, stock) VALUES (?, ?, ?, ?)");

foreach ($products as $p) {
    $stmtProduct->bind_param("sssss", $p[0], $p[1], $p[2], $p[3], $p[4]);
    if (!$stmtProduct->execute()) {
        echo "Error inserting product: " . $stmtProduct->error . "<br>";
    }
    $productId = $conn->insert_id;

    for ($i = 1; $i <= 3; $i++) {
        $sku = strtoupper(substr($p[2], 0, 3)) . '-' . rand(1000, 9999);
        $price = rand(15, 250) * 10.5; // Random price
        $stock = rand(5, 50);
        $stmtVariant->bind_param("isdi", $productId, $sku, $price, $stock);
        if (!$stmtVariant->execute()) {
            echo "Error inserting variant: " . $stmtVariant->error . "<br>";
        }
    }
}
echo "Demo data populated successfully.<br>";

echo "Setup completed successfully.<br>";
$conn->close();
?>