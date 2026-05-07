<?php
class Model
{
    private $host = "127.0.0.1";
    private $user = "root";
    private $pass = "root";
    private $port = 8889;
    private $dbName = "automoto_db";
    private $connection = null;

    public function __construct()
    {
        try {
            $this->connection = new mysqli($this->host, $this->user, $this->pass, $this->dbName, $this->port);
            $this->connection->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            die("Помилка БД: " . $e->getMessage());
        }
    }

    // Users
    public function getUserByLogin($login)
    {
        $stmt = $this->connection->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function registerUser($login, $password) {
        $check = $this->connection->prepare("SELECT id FROM users WHERE login = ?");
        $check->bind_param("s", $login);
        $check->execute();
        if ($check->get_result()->num_rows > 0) return false;

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->connection->prepare("INSERT INTO users (login, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $login, $hash);
        return $stmt->execute();
    }

    // Products
    public function getProducts($filters = [])
    {
        $sql = "SELECT p.*, MIN(v.price) as min_price FROM products p LEFT JOIN product_variants v ON p.id = v.product_id WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($filters['search'])) {
            $sql .= " AND (p.title LIKE ? OR p.brand LIKE ?)";
            $params[] = "%" . $filters['search'] . "%";
            $params[] = "%" . $filters['search'] . "%";
            $types .= "ss";
        }

        if (!empty($filters['category'])) {
            $sql .= " AND p.category = ?";
            $params[] = $filters['category'];
            $types .= "s";
        }

        $sql .= " GROUP BY p.id";

        if (!empty($filters['sort'])) {
            if ($filters['sort'] == 'price_asc') $sql .= " ORDER BY min_price ASC";
            elseif ($filters['sort'] == 'price_desc') $sql .= " ORDER BY min_price DESC";
            elseif ($filters['sort'] == 'name_asc') $sql .= " ORDER BY p.title ASC";
        } else {
            $sql .= " ORDER BY p.id DESC";
        }

        if (!empty($params)) {
            $stmt = $this->connection->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $this->connection->query($sql);
        }

        $products = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        return $products;
    }

    public function getCategories()
    {
        $sql = "SELECT DISTINCT category FROM products ORDER BY category";
        $result = $this->connection->query($sql);
        $categories = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $categories[] = $row['category'];
            }
        }
        return $categories;
    }

    public function getProductById($id)
    {
        $stmt = $this->connection->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function addProduct($title, $category, $brand, $description, $image = null)
    {
        $stmt = $this->connection->prepare("INSERT INTO products (title, category, brand, description, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $category, $brand, $description, $image);
        $stmt->execute();
        return $this->connection->insert_id;
    }

    public function updateProduct($id, $title, $category, $brand, $description, $image = null)
    {
        if ($image) {
            $stmt = $this->connection->prepare("UPDATE products SET title = ?, category = ?, brand = ?, description = ?, image = ? WHERE id = ?");
            $stmt->bind_param("sssssi", $title, $category, $brand, $description, $image, $id);
        } else {
            $stmt = $this->connection->prepare("UPDATE products SET title = ?, category = ?, brand = ?, description = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $title, $category, $brand, $description, $id);
        }
        return $stmt->execute();
    }

    public function deleteProduct($id)
    {
        $stmt = $this->connection->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Variants
    public function getVariantsByProductId($product_id)
    {
        $stmt = $this->connection->prepare("SELECT * FROM product_variants WHERE product_id = ? ORDER BY price ASC");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $variants = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $variants[] = $row;
            }
        }
        return $variants;
    }

    public function getVariantById($id)
    {
        $stmt = $this->connection->prepare("SELECT * FROM product_variants WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function addVariant($product_id, $sku, $price, $stock)
    {
        $stmt = $this->connection->prepare("INSERT INTO product_variants (product_id, sku, price, stock) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isdi", $product_id, $sku, $price, $stock);
        return $stmt->execute();
    }

    public function deleteVariant($id)
    {
        $stmt = $this->connection->prepare("DELETE FROM product_variants WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Orders
    public function createOrder($user_id, $total_price, $cartItems, $address, $payment_method) {
        $this->connection->begin_transaction();
        try {
            $stmt = $this->connection->prepare("INSERT INTO orders (user_id, total_price, address, payment_method) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("idss", $user_id, $total_price, $address, $payment_method);
            $stmt->execute();
            $order_id = $this->connection->insert_id;

            $stmtItem = $this->connection->prepare("INSERT INTO order_items (order_id, variant_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmtStock = $this->connection->prepare("UPDATE product_variants SET stock = stock - ? WHERE id = ?");
            
            foreach ($cartItems as $variant_id => $item) {
                $qty = $item['quantity'];
                $price = $item['price'];
                $stmtItem->bind_param("iiid", $order_id, $variant_id, $qty, $price);
                $stmtItem->execute();

                $stmtStock->bind_param("ii", $qty, $variant_id);
                $stmtStock->execute();
            }

            $this->connection->commit();
            return $order_id;
        } catch (Exception $e) {
            $this->connection->rollback();
            return false;
        }
    }

    public function getUserOrders($user_id) {
        $stmt = $this->connection->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $row['items'] = $this->getOrderItems($row['id']);
            $orders[] = $row;
        }
        return $orders;
    }

    public function getAllOrders() {
        $sql = "SELECT o.*, u.login as user_login FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
        $result = $this->connection->query($sql);
        $orders = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $row['items'] = $this->getOrderItems($row['id']);
                $orders[] = $row;
            }
        }
        return $orders;
    }

    private function getOrderItems($order_id) {
        $stmt = $this->connection->prepare("SELECT oi.*, p.title, v.sku FROM order_items oi JOIN product_variants v ON oi.variant_id = v.id JOIN products p ON v.product_id = p.id WHERE oi.order_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $items = [];
        while ($r = $res->fetch_assoc()) $items[] = $r;
        return $items;
    }

    public function updateOrderStatus($order_id, $status) {
        $stmt = $this->connection->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $order_id);
        return $stmt->execute();
    }

    // Reviews
    public function addReview($product_id, $user_id, $rating, $comment) {
        $stmt = $this->connection->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $product_id, $user_id, $rating, $comment);
        return $stmt->execute();
    }

    public function getProductReviews($product_id) {
        $stmt = $this->connection->prepare("SELECT r.*, u.login FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $reviews = [];
        while ($r = $res->fetch_assoc()) $reviews[] = $r;
        return $reviews;
    }

    // Wishlist
    public function toggleWishlist($user_id, $product_id) {
        if ($this->isInWishlist($user_id, $product_id)) {
            $stmt = $this->connection->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("ii", $user_id, $product_id);
            $stmt->execute();
            return false; // Removed
        } else {
            $stmt = $this->connection->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $user_id, $product_id);
            $stmt->execute();
            return true; // Added
        }
    }

    public function isInWishlist($user_id, $product_id) {
        $stmt = $this->connection->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function getUserWishlist($user_id) {
        $stmt = $this->connection->prepare("SELECT p.*, w.created_at as w_date FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ? ORDER BY w.created_at DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $wishlist = [];
        while ($r = $res->fetch_assoc()) $wishlist[] = $r;
        return $wishlist;
    }

    // Admin Stats
    public function getAdminStats() {
        $stats = [];
        $stats['total_products'] = $this->connection->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
        $stats['total_orders'] = $this->connection->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
        $stats['total_users'] = $this->connection->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
        $stats['revenue'] = $this->connection->query("SELECT SUM(total_price) as s FROM orders WHERE status = 'completed'")->fetch_assoc()['s'] ?? 0;
        
        $low_stock_res = $this->connection->query("SELECT p.title, v.sku, v.stock FROM product_variants v JOIN products p ON v.product_id = p.id WHERE v.stock < 5");
        $stats['low_stock'] = [];
        while ($r = $low_stock_res->fetch_assoc()) $stats['low_stock'][] = $r;

        return $stats;
    }
}