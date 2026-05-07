<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Мій Кабінет</h1>
</div>

<?php if (isset($_GET['success']) && $_GET['success'] === 'order_created'): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <strong>Успіх!</strong> Замовлення успішно створено. Дякуємо за покупку!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<h3 class="mb-4">Історія замовлень</h3>

<?php if (!empty($orders)): ?>
    <div class="row g-4">
        <?php foreach ($orders as $order): ?>
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center border-bottom-0 pt-3 pb-3">
                        <div>
                            <h5 class="mb-0 fw-bold">Замовлення #<?= $order['id'] ?></h5>
                            <small class="text-muted"><i class="bi bi-clock"></i> <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></small>
                        </div>
                        <div class="text-end">
                            <?php 
                                $statusClass = match($order['status']) {
                                    'new' => 'bg-primary',
                                    'processing' => 'bg-warning text-dark',
                                    'completed' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            ?>
                            <span class="badge <?= $statusClass ?> fs-6 mb-1"><?= ucfirst($order['status']) ?></span>
                            <div class="fw-bold text-success fs-5"><?= number_format($order['total_price'], 2) ?> ₴</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3 bg-body rounded p-2 border">
                            <div class="col-md-6">
                                <span class="text-muted d-block small"><i class="bi bi-geo-alt"></i> Адреса доставки:</span>
                                <strong><?= htmlspecialchars($order['address'] ?? 'Не вказана') ?></strong>
                            </div>
                            <div class="col-md-6 text-md-end mt-2 mt-md-0">
                                <span class="text-muted d-block small"><i class="bi bi-credit-card"></i> Спосіб оплати:</span>
                                <strong><?= $order['payment_method'] === 'card' ? 'Карткою онлайн' : ($order['payment_method'] === 'cash' ? 'При отриманні' : htmlspecialchars($order['payment_method'] ?? 'Не вказана')) ?></strong>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Товар</th>
                                        <th>Артикул</th>
                                        <th>Ціна</th>
                                        <th>Кількість</th>
                                        <th>Сума</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order['items'] as $item): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($item['title']) ?></td>
                                            <td><span class="badge bg-secondary"><?= htmlspecialchars($item['sku']) ?></span></td>
                                            <td><?= number_format($item['price'], 2) ?> ₴</td>
                                            <td><?= $item['quantity'] ?></td>
                                            <td><strong><?= number_format($item['price'] * $item['quantity'], 2) ?> ₴</strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-secondary text-center py-5 shadow-sm">
        <i class="bi bi-box-seam display-4 d-block mb-3 text-muted"></i>
        Ви ще не робили жодних замовлень.
    </div>
<?php endif; ?>
