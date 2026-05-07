<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Каталог товарів</h1>
    <?php if (isset($_SESSION['isAdmin']) && $_SESSION['isAdmin']): ?>
        <a href="index.php?action=add" class="btn btn-success"><i class="bi bi-plus-lg"></i> Додати товар</a>
    <?php endif; ?>
</div>

<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-3 align-items-center">
            <input type="hidden" name="action" value="list">
            <?php if (!empty($filters['category'])): ?>
                <input type="hidden" name="category" value="<?= htmlspecialchars($filters['category']) ?>">
            <?php endif; ?>
            
            <div class="col-md-5">
                <input type="text" name="search" placeholder="Пошук (назва або бренд)" 
                       value="<?= htmlspecialchars($filters['search'] ?? '') ?>" 
                       class="form-control">
            </div>
            
            <div class="col-md-4">
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="">За замовчуванням (Нові)</option>
                    <option value="price_asc" <?= ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Від дешевих до дорогих</option>
                    <option value="price_desc" <?= ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Від дорогих до дешевих</option>
                    <option value="name_asc" <?= ($filters['sort'] ?? '') === 'name_asc' ? 'selected' : '' ?>>За назвою (А-Я)</option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Застосувати</button>
                <?php if (!empty($filters['search']) || !empty($filters['sort'])): ?>
                    <a href="index.php?action=list<?= !empty($filters['category']) ? '&category='.urlencode($filters['category']) : '' ?>" class="btn btn-outline-secondary">Скинути</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="mb-4 d-flex flex-wrap gap-2">
    <a href="index.php?action=list<?= !empty($filters['search']) ? '&search='.urlencode($filters['search']) : '' ?><?= !empty($filters['sort']) ? '&sort='.urlencode($filters['sort']) : '' ?>" 
       class="category-pill <?= empty($filters['category']) ? 'active' : '' ?>">Всі категорії</a>
    
    <?php if (isset($categories) && is_array($categories)): ?>
        <?php foreach ($categories as $cat): ?>
            <a href="index.php?action=list&category=<?= urlencode($cat) ?><?= !empty($filters['search']) ? '&search='.urlencode($filters['search']) : '' ?><?= !empty($filters['sort']) ? '&sort='.urlencode($filters['sort']) : '' ?>" 
               class="category-pill <?= ($filters['category'] ?? '') === $cat ? 'active' : '' ?>">
                <?= htmlspecialchars($cat) ?>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="row g-4">
    <?php if ($products && count($products) > 0): ?>
        <?php foreach ($products as $row): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm position-relative">


                    <?php if (!empty($row['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="Зображення товару">
                    <?php else: ?>
                        <div class="movie-poster-placeholder card-img-top"><i class="bi bi-image text-muted fs-1"></i></div>
                    <?php endif; ?>
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
                        <p class="card-text text-muted mb-1 small">
                            <i class="bi bi-tag"></i> <?= htmlspecialchars($row['category']) ?><br>
                            <i class="bi bi-building"></i> <?= htmlspecialchars($row['brand']) ?>
                        </p>
                        <h6 class="text-success mt-auto fw-bold mb-3">
                            від <?= $row['min_price'] ? number_format($row['min_price'], 2) . ' ₴' : 'Немає в наявності' ?>
                        </h6>
                        
                        <div class="mt-auto">
                            <div class="d-flex gap-2">
                                <a href="index.php?action=view&id=<?= $row['id'] ?>" class="btn btn-primary flex-grow-1">Деталі</a>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="index.php?action=wishlist_toggle&id=<?= $row['id'] ?>" class="btn btn-outline-danger <?= in_array($row['id'], $wishlist_ids ?? []) ? 'active' : '' ?>" title="В обране">
                                        <i class="bi <?= in_array($row['id'], $wishlist_ids ?? []) ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <?php if (isset($_SESSION['isAdmin']) && $_SESSION['isAdmin']): ?>
                                <div class="btn-group w-100 mt-2">
                                    <a href="index.php?action=edit&id=<?= $row['id'] ?>" class="btn btn-outline-secondary btn-sm">Змінити</a>
                                    <a href="index.php?action=delete&id=<?= $row['id'] ?>" 
                                       onclick="return confirm('Ви впевнені?')"
                                       class="btn btn-outline-danger btn-sm">Видалити</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-secondary text-center py-5" role="alert">
                <i class="bi bi-search display-4 d-block mb-3"></i>
                Товарів не знайдено
            </div>
        </div>
    <?php endif; ?>
</div>