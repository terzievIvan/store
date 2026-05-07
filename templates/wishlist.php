<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Список бажаного <i class="bi bi-heart-fill text-danger"></i></h1>
</div>

<div class="row g-4">
    <?php if ($wishlist && count($wishlist) > 0): ?>
        <?php foreach ($wishlist as $row): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm position-relative">
                    <a href="index.php?action=wishlist_toggle&id=<?= $row['id'] ?>" class="wishlist-btn-overlay active">
                        <i class="bi bi-heart-fill"></i>
                    </a>

                    <?php if (!empty($row['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Зображення товару" class="card-img-top">
                    <?php else: ?>
                        <div class="movie-poster-placeholder card-img-top"><i class="bi bi-image text-muted fs-1"></i></div>
                    <?php endif; ?>
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
                        <p class="card-text text-muted mb-3 small">
                            <i class="bi bi-tag"></i> <?= htmlspecialchars($row['category']) ?><br>
                            <i class="bi bi-building"></i> <?= htmlspecialchars($row['brand']) ?>
                        </p>
                        
                        <div class="mt-auto d-grid">
                            <a href="index.php?action=view&id=<?= $row['id'] ?>" class="btn btn-primary">Деталі</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-secondary text-center py-5" role="alert">
                <i class="bi bi-heart display-4 d-block mb-3 text-muted"></i>
                У вашому списку бажаного поки що нічого немає. <br><br>
                <a href="index.php?action=list" class="btn btn-primary">Повернутися до покупок</a>
            </div>
        </div>
    <?php endif; ?>
</div>
