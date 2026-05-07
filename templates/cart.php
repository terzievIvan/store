<div class="mb-4 d-flex justify-content-between align-items-center">
    <h1 class="h2 mb-0">Кошик</h1>
</div>

<?php if (isset($_GET['error']) && $_GET['error'] === 'checkout_failed'): ?>
    <div class="alert alert-danger">Помилка оформлення замовлення. Можливо, товар закінчився.</div>
<?php endif; ?>

<?php if (!empty($cartItems)): ?>
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <form method="POST" action="index.php?action=cart_update">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Товар</th>
                                        <th>Ціна</th>
                                        <th style="width: 120px;">Кількість</th>
                                        <th>Сума</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <?php if (!empty($item['image'])): ?>
                                                        <img src="uploads/<?= htmlspecialchars($item['image']) ?>" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;"><i class="bi bi-image text-white"></i></div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <h6 class="mb-0"><?= htmlspecialchars($item['title']) ?></h6>
                                                        <small class="text-muted">Артикул: <?= htmlspecialchars($item['sku']) ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?= number_format($item['price'], 2) ?> ₴</td>
                                            <td>
                                                <input type="number" name="qty[<?= $item['variant_id'] ?>]" value="<?= $item['quantity'] ?>" min="1" class="form-control form-control-sm">
                                            </td>
                                            <td><strong><?= number_format($item['itemTotal'], 2) ?> ₴</strong></td>
                                            <td class="text-end">
                                                <a href="index.php?action=cart_remove&id=<?= $item['variant_id'] ?>" class="btn btn-outline-danger btn-sm"><i class="bi bi-x-lg"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 bg-body-tertiary border-top d-flex justify-content-between align-items-center">
                            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-clockwise"></i> Оновити кошик</button>
                            <div class="text-end">
                                <span class="text-muted me-3">Разом:</span>
                                <span class="fs-4 fw-bold text-success"><?= number_format($total, 2) ?> ₴</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title mb-4">Оформлення замовлення</h5>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form method="POST" action="index.php?action=checkout">
                            <h6 class="mb-3">Деталі доставки</h6>
                            <div class="mb-3">
                                <label class="form-label">Місто</label>
                                <input type="text" name="city" class="form-control" required placeholder="Наприклад: Київ">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Вулиця</label>
                                <input type="text" name="street" class="form-control" required placeholder="Наприклад: Хрещатик">
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label">Будинок</label>
                                    <input type="text" name="building" class="form-control" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Квартира</label>
                                    <input type="text" name="apartment" class="form-control" placeholder="Необов'язково">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Поштовий індекс</label>
                                <input type="text" name="zip" class="form-control" required>
                            </div>
                            <hr class="mb-4">
                            <div class="mb-4">
                                <label class="form-label">Спосіб оплати</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="card">Карткою онлайн</option>
                                    <option value="cash">При отриманні</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow-sm">Підтвердити замовлення</button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-info mb-0 text-center">
                            <i class="bi bi-info-circle fs-4 d-block mb-2"></i>
                            <a href="index.php?action=login" class="alert-link">Увійдіть</a>, щоб оформити замовлення.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-secondary text-center py-5 shadow-sm" role="alert">
        <i class="bi bi-cart-x display-1 d-block mb-3 text-muted"></i>
        <h3 class="text-muted">Ваш кошик порожній</h3>
        <a href="index.php?action=list" class="btn btn-primary mt-3">Перейти до покупок</a>
    </div>
<?php endif; ?>
