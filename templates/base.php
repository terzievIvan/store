<!DOCTYPE html>
<html lang="uk" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoMoto Store</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">AutoMoto Store</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown">
                        Каталог
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item fw-bold" href="index.php?action=list">Всі товари</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php if (!empty($globalCategories)): ?>
                            <?php foreach ($globalCategories as $gCat): ?>
                                <li><a class="dropdown-item" href="index.php?action=list&category=<?= urlencode($gCat) ?>"><?= htmlspecialchars($gCat) ?></a></li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?action=about">Про нас</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?action=delivery">Доставка та оплата</a>
                </li>
            </ul>
            <ul class="navbar-nav align-items-center">
                <li class="nav-item me-3">
                    <a href="index.php?action=cart" class="nav-link position-relative">
                        <i class="bi bi-cart3 fs-5"></i>
                        <?php 
                            $cartCount = 0;
                            if (isset($_SESSION['cart'])) {
                                foreach ($_SESSION['cart'] as $item) $cartCount += $item['quantity'];
                            }
                        ?>
                        <?php if ($cartCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                <?= $cartCount ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item me-2">
                        <a class="nav-link" href="index.php?action=wishlist" title="Обране">
                            <i class="bi bi-heart fs-5"></i>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if ($_SESSION['isAdmin']): ?>
                                <li><a class="dropdown-item" href="index.php?action=admin_dashboard">Admin Panel</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="index.php?action=dashboard">Особистий кабінет</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="index.php?action=logout">Вийти</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=login">Увійти</a></li>
                    <li class="nav-item"><a class="btn btn-primary ms-2 btn-sm px-3" href="index.php?action=register">Реєстрація</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container mb-5 flex-grow-1">
    <?= $content ?> 
</main>

<footer class="bg-body-tertiary text-center py-4 mt-auto border-top">
    <div class="container">
        <p class="mb-0 text-muted">&copy; <?= date('Y') ?> AutoMoto Store. Преміум запчастини та екіпірування.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>