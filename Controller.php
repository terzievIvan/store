<?php
require_once 'Model.php';

class Controller {
    private $model;

    public function __construct() {
        session_start(); 
        $this->model = new Model();
        
        // Initialize cart if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function route() {
        $action = $_GET['action'] ?? 'list';

        // Add non-auth allowed routes
        $public_actions = ['list', 'view', 'login', 'register', 'cart', 'cart_add', 'cart_remove', 'cart_update'];

        if (!isset($_SESSION['user_id']) && !in_array($action, $public_actions)) {
            header("Location: index.php?action=login");
            exit;
        }

        switch ($action) {
            case 'list':    $this->actionList(); break;
            case 'login':   $this->actionLogin(); break;
            case 'register':$this->actionRegister(); break;
            case 'logout':  $this->actionLogout(); break;
            case 'view':    $this->actionView(); break;
            case 'add':     $this->actionForm(); break;
            case 'edit':    $this->actionForm(); break;
            case 'save':    $this->actionSave(); break;
            case 'delete':  $this->actionDelete(); break;
            case 'add_variant': $this->actionAddVariant(); break;
            case 'delete_variant': $this->actionDeleteVariant(); break;
            case 'cart':    $this->actionCart(); break;
            case 'cart_add':$this->actionCartAdd(); break;
            case 'cart_remove':$this->actionCartRemove(); break;
            case 'cart_update':$this->actionCartUpdate(); break;
            case 'checkout':$this->actionCheckout(); break;
            case 'dashboard':$this->actionDashboard(); break;
            case 'admin_dashboard':$this->actionAdminDashboard(); break;
            case 'wishlist':$this->actionWishlist(); break;
            case 'wishlist_toggle':$this->actionWishlistToggle(); break;
            case 'add_review':$this->actionAddReview(); break;
            case 'update_order':$this->actionUpdateOrder(); break;
            case 'payment':     $this->actionPayment(); break;
            case 'process_payment':$this->actionProcessPayment(); break;
            case '404':     $this->render('404'); break;
            default:        header("Location: index.php?action=404");exit;
        }
    }

    private function actionLogin() {
        if (isset($_SESSION['user_id'])) {
            header("Location: index.php?action=list");
            return;
        }
        $data = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = $_POST['login'];
            $pass = $_POST['password'];
            $user = $this->model->getUserByLogin($login);
            if ($user && password_verify($pass, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['login'];
                $_SESSION['isAdmin'] = (bool)$user['isAdmin'];
                header("Location: index.php?action=list");
                return;
            } else {
                $data['error'] = "Невірний логін або пароль";
            }
        }
        $this->render('login', $data);
    }

    private function actionRegister() {
        if (isset($_SESSION['user_id'])) {
            header("Location: index.php?action=list");
            return;
        }
        $data = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = $_POST['login'];
            $pass = $_POST['password'];
            $pass_confirm = $_POST['password_confirm'] ?? '';

            if ($pass !== $pass_confirm) {
                $data['error'] = "Паролі не співпадають.";
            } else {
                if ($this->model->registerUser($login, $pass)) {
                    header("Location: index.php?action=login");
                    return;
                } else {
                    $data['error'] = "Користувач з таким логіном вже існує.";
                }
            }
        }
        $this->render('register', $data);
    }

    private function actionLogout() {
        session_destroy();
        header("Location: index.php?action=login");
    }

    private function actionList() {
        $filters = [
            'search' => $_GET['search'] ?? null,
            'category' => $_GET['category'] ?? null,
            'sort' => $_GET['sort'] ?? null
        ];
        if ($filters['category'] === '') $filters['category'] = null;

        $products = $this->model->getProducts($filters);
        $categories = $this->model->getCategories();

        $wishlist_ids = [];
        if (isset($_SESSION['user_id'])) {
            $wl = $this->model->getUserWishlist($_SESSION['user_id']);
            foreach ($wl as $w) $wishlist_ids[] = $w['id'];
        }

        $this->render('list', [
            'products' => $products, 
            'filters' => $filters,
            'categories' => $categories,
            'wishlist_ids' => $wishlist_ids
        ]);
    }

    private function actionView() {
        if (!isset($_GET['id'])) {
            header("Location: index.php?action=list");
            return;
        }
        $product = $this->model->getProductById($_GET['id']);
        if (!$product) {
            $this->render('404');
            return;
        }
        $variants = $this->model->getVariantsByProductId($product['id']);
        $reviews = $this->model->getProductReviews($product['id']);
        
        $in_wishlist = false;
        if (isset($_SESSION['user_id'])) {
            $in_wishlist = $this->model->isInWishlist($_SESSION['user_id'], $product['id']);
        }

        $this->render('view', [
            'product' => $product, 
            'variants' => $variants,
            'reviews' => $reviews,
            'in_wishlist' => $in_wishlist
        ]);
    }

    private function actionForm() {
        $this->checkAdmin();
        $data = [];
        if (isset($_GET['id'])) {
            $data['product'] = $this->model->getProductById($_GET['id']);
            if (!$data['product']) {
                $this->render('404');
                return;
            }
        }
        $this->render('form', $data);
    }

    private function actionSave() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $title = $_POST['title'] ?? '';
            $category = $_POST['category'] ?? '';
            $brand = $_POST['brand'] ?? '';
            $description = $_POST['description'] ?? '';

            $image = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9.\-_]/', '', basename($_FILES['image']['name']));
                $targetFile = $uploadDir . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $image = $filename;
                }
            }

            if ($id) $this->model->updateProduct($id, $title, $category, $brand, $description, $image);
            else $this->model->addProduct($title, $category, $brand, $description, $image);
        }
        header("Location: index.php?action=list");
    }

    private function actionDelete() {
        $this->checkAdmin();
        if (isset($_GET['id'])) $this->model->deleteProduct($_GET['id']);
        header("Location: index.php?action=list");
    }

    private function actionAddVariant() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $product_id = $_POST['product_id'];
            $sku = $_POST['sku'];
            $price = $_POST['price'];
            $stock = $_POST['stock'] ?? 0;
            if ($product_id && $sku && $price) {
                $this->model->addVariant($product_id, $sku, $price, $stock);
            }
            header("Location: index.php?action=view&id=" . $product_id);
            return;
        }
        header("Location: index.php?action=list");
    }

    private function actionDeleteVariant() {
        $this->checkAdmin();
        if (isset($_GET['id']) && isset($_GET['product_id'])) {
            $this->model->deleteVariant($_GET['id']);
            header("Location: index.php?action=view&id=" . $_GET['product_id']);
            return;
        }
        header("Location: index.php?action=list");
    }

    // --- CART ---
    private function actionCart() {
        $cartItems = [];
        $total = 0;
        foreach ($_SESSION['cart'] as $variant_id => $item) {
            $variant = $this->model->getVariantById($variant_id);
            if ($variant) {
                $product = $this->model->getProductById($variant['product_id']);
                $itemTotal = $variant['price'] * $item['quantity'];
                $total += $itemTotal;
                $cartItems[] = [
                    'variant_id' => $variant_id,
                    'quantity' => $item['quantity'],
                    'price' => $variant['price'],
                    'sku' => $variant['sku'],
                    'title' => $product['title'],
                    'image' => $product['image'],
                    'itemTotal' => $itemTotal
                ];
            }
        }
        $this->render('cart', ['cartItems' => $cartItems, 'total' => $total]);
    }

    private function actionCartAdd() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $variant_id = $_POST['variant_id'] ?? null;
            $quantity = (int)($_POST['quantity'] ?? 1);
            if ($variant_id && $quantity > 0) {
                $variant = $this->model->getVariantById($variant_id);
                if ($variant && $variant['stock'] >= $quantity) {
                    if (isset($_SESSION['cart'][$variant_id])) {
                        $_SESSION['cart'][$variant_id]['quantity'] += $quantity;
                    } else {
                        $_SESSION['cart'][$variant_id] = [
                            'quantity' => $quantity,
                            'price' => $variant['price']
                        ];
                    }
                }
            }
            header("Location: index.php?action=cart");
            return;
        }
        header("Location: index.php?action=list");
    }

    private function actionCartRemove() {
        $variant_id = $_GET['id'] ?? null;
        if ($variant_id && isset($_SESSION['cart'][$variant_id])) {
            unset($_SESSION['cart'][$variant_id]);
        }
        header("Location: index.php?action=cart");
    }

    private function actionCartUpdate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach ($_POST['qty'] as $variant_id => $qty) {
                $qty = (int)$qty;
                if ($qty > 0) {
                    $_SESSION['cart'][$variant_id]['quantity'] = $qty;
                } else {
                    unset($_SESSION['cart'][$variant_id]);
                }
            }
        }
        header("Location: index.php?action=cart");
    }

    private function actionCheckout() {
        if (empty($_SESSION['cart'])) {
            header("Location: index.php?action=cart");
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $city = $_POST['city'] ?? '';
            $street = $_POST['street'] ?? '';
            $building = $_POST['building'] ?? '';
            $apartment = $_POST['apartment'] ?? '';
            $zip = $_POST['zip'] ?? '';
            
            $addressParts = ["Місто: $city", "Вулиця: $street", "Буд: $building"];
            if (!empty($apartment)) {
                $addressParts[] = "Кв: $apartment";
            }
            $addressParts[] = "Індекс: $zip";
            $address = implode(", ", $addressParts);

            $payment_method = $_POST['payment_method'] ?? '';

            $total = 0;
            foreach ($_SESSION['cart'] as $v) $total += $v['price'] * $v['quantity'];

            $order_id = $this->model->createOrder($_SESSION['user_id'], $total, $_SESSION['cart'], $address, $payment_method);
            if ($order_id) {
                $_SESSION['cart'] = [];
                if ($payment_method === 'card') {
                    header("Location: index.php?action=payment&order_id=" . $order_id);
                } else {
                    header("Location: index.php?action=dashboard&success=order_created");
                }
            } else {
                header("Location: index.php?action=cart&error=checkout_failed");
            }
        } else {
            header("Location: index.php?action=cart");
        }
    }

    private function actionPayment() {
        if (!isset($_GET['order_id'])) {
            header("Location: index.php?action=dashboard");
            return;
        }
        $this->render('payment', ['order_id' => $_GET['order_id']]);
    }

    private function actionProcessPayment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $order_id = $_POST['order_id'] ?? null;
            if ($order_id) {
                $this->model->updateOrderStatus($order_id, 'processing');
            }
            header("Location: index.php?action=dashboard&success=payment_successful");
        } else {
            header("Location: index.php?action=dashboard");
        }
    }

    // --- DASHBOARDS ---
    private function actionDashboard() {
        $orders = $this->model->getUserOrders($_SESSION['user_id']);
        $this->render('dashboard', ['orders' => $orders]);
    }

    private function actionAdminDashboard() {
        $this->checkAdmin();
        $stats = $this->model->getAdminStats();
        $orders = $this->model->getAllOrders();
        $this->render('admin_dashboard', ['stats' => $stats, 'orders' => $orders]);
    }

    private function actionUpdateOrder() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $order_id = $_POST['order_id'];
            $status = $_POST['status'];
            $this->model->updateOrderStatus($order_id, $status);
        }
        header("Location: index.php?action=admin_dashboard");
    }

    // --- REVIEWS & WISHLIST ---
    private function actionAddReview() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $product_id = $_POST['product_id'];
            $rating = (int)$_POST['rating'];
            $comment = trim($_POST['comment']);
            if ($rating >= 1 && $rating <= 5) {
                $this->model->addReview($product_id, $_SESSION['user_id'], $rating, $comment);
            }
            header("Location: index.php?action=view&id=" . $product_id);
            return;
        }
        header("Location: index.php?action=list");
    }

    private function actionWishlist() {
        $wishlist = $this->model->getUserWishlist($_SESSION['user_id']);
        $this->render('wishlist', ['wishlist' => $wishlist]);
    }

    private function actionWishlistToggle() {
        $product_id = $_GET['id'] ?? null;
        if ($product_id) {
            $this->model->toggleWishlist($_SESSION['user_id'], $product_id);
            
            // Redirect back to referring page
            $referer = $_SERVER['HTTP_REFERER'] ?? "index.php?action=list";
            header("Location: $referer");
            return;
        }
        header("Location: index.php?action=list");
    }

    private function render($templateName, $data = []) {
        $data['globalCategories'] = $this->model->getCategories();
        extract($data);
        ob_start();
        require "templates/$templateName.php";
        $content = ob_get_clean();
        require "templates/base.php";
    }

    private function checkAdmin() {
        if (!isset($_SESSION['isAdmin']) || !$_SESSION['isAdmin']) {
            die("Доступ заборонено (тільки для адміністраторів)");
        }
    }
}