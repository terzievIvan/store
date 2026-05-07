<div class="mb-4">
    <a href="index.php?action=list" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Назад до каталогу</a>
</div>

<div class="row mb-5">
    <!-- Image -->
    <div class="col-md-5 mb-4 mb-md-0 position-relative">

        <?php if (!empty($product['image'])): ?>
            <img src="uploads/<?= htmlspecialchars($product['image']) ?>" alt="Зображення товару" class="product-img-large shadow-sm w-100">
        <?php else: ?>
            <div class="movie-poster-placeholder shadow-sm rounded" style="height: 400px;"><i class="bi bi-image text-muted" style="font-size: 5rem;"></i></div>
        <?php endif; ?>
    </div>

    <!-- Details -->
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <h1 class="h2 mb-0"><?= htmlspecialchars($product['title']) ?></h1>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php?action=wishlist_toggle&id=<?= $product['id'] ?>" class="btn btn-outline-danger <?= in_array($product['id'], $wishlist_ids ?? []) ? 'active' : '' ?>" title="В обране">
                    <i class="bi <?= in_array($product['id'], $wishlist_ids ?? []) ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                </a>
            <?php endif; ?>
        </div>
        
        <div class="mb-4">
            <span class="badge bg-secondary me-2"><i class="bi bi-tag"></i> <?= htmlspecialchars($product['category']) ?></span>
            <span class="badge bg-info"><i class="bi bi-building"></i> <?= htmlspecialchars($product['brand']) ?></span>
        </div>

        <?php if (!empty($product['description'])): ?>
            <div class="mb-4">
                <h5 class="fw-bold">Опис:</h5>
                <p class="text-muted" style="white-space: pre-line;"><?= htmlspecialchars($product['description']) ?></p>
            </div>
        <?php endif; ?>

        <!-- Cart Form -->
        <div class="card bg-body-tertiary border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Придбати:</h5>
                <?php if (isset($_GET['cart_error'])): ?>
                    <div class="alert alert-danger">
                        <?php if ($_GET['cart_error'] === 'no_stock') echo "Вибраного товару немає в такій кількості на складі."; ?>
                        <?php if ($_GET['cart_error'] === 'invalid_qty') echo "Некоректна кількість товару."; ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_GET['cart_success'])): ?>
                    <div class="alert alert-success">Товар додано до кошика! <a href="index.php?action=cart" class="alert-link">Перейти до кошика</a></div>
                <?php endif; ?>

                <?php if (!empty($variants)): ?>
                    <form method="POST" action="index.php?action=cart_add" class="row g-3 align-items-end">
                        <div class="col-md-7">
                            <label class="form-label">Оберіть варіант</label>
                            <select name="variant_id" class="form-select" required>
                                <?php foreach ($variants as $v): ?>
                                    <option value="<?= $v['id'] ?>" <?= $v['stock'] <= 0 ? 'disabled' : '' ?>>
                                        <?= htmlspecialchars($v['sku']) ?> — <?= number_format($v['price'], 2) ?> ₴
                                        (В наявності: <?= $v['stock'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Кількість</label>
                            <input type="number" name="quantity" value="1" min="1" class="form-control" required>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-cart-plus"></i></button>
                        </div>
                    </form>
                <?php else: ?>
                    <p class="text-danger fw-bold mb-0">Немає доступних варіантів.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-5">
        <h3 class="mb-4">Варіанти товару (Артикули)</h3>
        <?php if (!empty($variants)): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Артикул (SKU)</th>
                            <th>Ціна</th>
                            <th>Залишок на складі</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($variants as $v): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($v['sku']) ?></strong></td>
                                <td class="text-success fw-bold"><?= number_format($v['price'], 2) ?> ₴</td>
                                <td>
                                    <?php if ($v['stock'] > 10): ?>
                                        <span class="badge bg-success"><?= $v['stock'] ?> шт</span>
                                    <?php elseif ($v['stock'] > 0): ?>
                                        <span class="badge bg-warning text-dark">Закінчується (<?= $v['stock'] ?> шт)</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Немає в наявності</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted">Немає варіантів.</p>
        <?php endif; ?>
    </div>

    <div class="col-12">
        <h3 class="mb-4">Відгуки покупців</h3>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="card mb-4 shadow-sm border-0 bg-body-tertiary">
                <div class="card-body">
                    <h5 class="card-title">Залишити відгук</h5>
                    <form method="POST" action="index.php?action=add_review" class="mt-3">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label d-block">Оцінка</label>
                            <div class="btn-group" role="group">
                                <?php for ($i=1; $i<=5; $i++): ?>
                                    <input type="radio" class="btn-check" name="rating" id="rating<?= $i ?>" value="<?= $i ?>" <?= $i == 5 ? 'checked' : '' ?> required>
                                    <label class="btn btn-outline-warning" for="rating<?= $i ?>"><?= $i ?> <i class="bi bi-star-fill"></i></label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Коментар</label>
                            <textarea name="comment" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Відправити відгук</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                Щоб залишити відгук, <a href="index.php?action=login" class="alert-link">увійдіть</a> або <a href="index.php?action=register" class="alert-link">зареєструйтесь</a>.
            </div>
        <?php endif; ?>

        <?php if (!empty($reviews)): ?>
            <div class="row g-3">
                <?php foreach ($reviews as $rev): ?>
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0 fw-bold"><i class="bi bi-person-circle text-secondary me-2"></i> <?= htmlspecialchars($rev['login']) ?></h6>
                                    <span class="text-muted small"><?= date('d.m.Y', strtotime($rev['created_at'])) ?></span>
                                </div>
                                <div class="rating-stars mb-2 fs-5">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <i class="bi <?= $i <= $rev['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="card-text mb-0"><?= nl2br(htmlspecialchars($rev['comment'])) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted">Ще немає відгуків. Будьте першим!</p>
        <?php endif; ?>
    </div>
</div>
