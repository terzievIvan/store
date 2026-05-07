<div class="mb-4 d-flex justify-content-between align-items-center">
    <h1 class="h2 mb-0">Панель керування <i class="bi bi-shield-lock text-primary ms-2"></i></h1>
</div>

<div class="row g-4 mb-5">
    <div class="col-sm-6 col-lg-3">
        <div class="card bg-primary text-white h-100 shadow-sm border-0">
            <div class="card-body">
                <h6 class="card-title text-uppercase mb-2 text-white-50"><i class="bi bi-box"></i> Товарів</h6>
                <h2 class="mb-0 display-5 fw-bold"><?= $stats['total_products'] ?></h2>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card bg-success text-white h-100 shadow-sm border-0">
            <div class="card-body">
                <h6 class="card-title text-uppercase mb-2 text-white-50"><i class="bi bi-cart"></i> Замовлень</h6>
                <h2 class="mb-0 display-5 fw-bold"><?= $stats['total_orders'] ?></h2>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card bg-info text-dark h-100 shadow-sm border-0">
            <div class="card-body">
                <h6 class="card-title text-uppercase mb-2 text-black-50"><i class="bi bi-people"></i> Користувачів</h6>
                <h2 class="mb-0 display-5 fw-bold"><?= $stats['total_users'] ?></h2>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card bg-warning text-dark h-100 shadow-sm border-0">
            <div class="card-body">
                <h6 class="card-title text-uppercase mb-2 text-black-50"><i class="bi bi-cash"></i> Дохід</h6>
                <h2 class="mb-0 display-6 fw-bold"><?= number_format($stats['revenue'], 2) ?> ₴</h2>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($stats['low_stock'])): ?>
    <div class="alert alert-danger shadow-sm mb-5 border-0">
        <h5 class="alert-heading fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> Закінчуються запаси:</h5>
        <hr>
        <ul class="mb-0 ps-3">
            <?php foreach ($stats['low_stock'] as $item): ?>
                <li class="mb-1">
                    <strong><?= htmlspecialchars($item['title']) ?> (<?= htmlspecialchars($item['sku']) ?>)</strong> 
                    — Залишилося: <span class="badge bg-danger"><?= $item['stock'] ?> шт</span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm mb-5 border-0">
    <div class="card-header bg-body-tertiary pt-3 pb-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-list-ul"></i> Всі замовлення</h5>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($orders)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Користувач</th>
                            <th>Дата</th>
                            <th>Сума</th>
                            <th>Статус</th>
                            <th class="text-end">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong>#<?= $order['id'] ?></strong></td>
                                <td><i class="bi bi-person-circle text-muted me-1"></i><?= htmlspecialchars($order['user_login']) ?></td>
                                <td><small class="text-muted"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></small></td>
                                <td><strong class="text-success"><?= number_format($order['total_price'], 2) ?> ₴</strong></td>
                                <td>
                                    <form method="POST" action="index.php?action=update_order" class="m-0">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <select name="status" class="form-select form-select-sm d-inline-block w-auto shadow-none" onchange="this.form.submit()">
                                            <option value="new" <?= $order['status'] === 'new' ? 'selected' : '' ?>>New</option>
                                            <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                                            <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-outline-info btn-sm" onclick="alert('Деталі замовлення:\nАдреса: <?= addslashes(htmlspecialchars($order['address'] ?? '')) ?>\nОплата: <?= addslashes(htmlspecialchars($order['payment_method'] ?? '')) ?>\n\nТовари:\n<?= addslashes(implode('\n', array_map(function($i) { return '- ' . $i['title'] . ' (x' . $i['quantity'] . ')'; }, $order['items']))) ?>')">
                                        <i class="bi bi-info-circle"></i> Деталі
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="p-5 text-center text-muted">
                <i class="bi bi-inbox display-4 d-block mb-3 opacity-50"></i>
                Замовлень ще немає.
            </div>
        <?php endif; ?>
    </div>
</div>
