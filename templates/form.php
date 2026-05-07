<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0"><?= isset($product) ? 'Змінити товар' : 'Додати новий товар' ?></h1>
            <a href="index.php?action=list" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Назад до каталогу</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="index.php?action=<?= isset($product) ? 'edit&id='.$product['id'] : 'add' ?>" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Назва товару</label>
                        <input type="text" name="title" value="<?= htmlspecialchars($product['title'] ?? '') ?>" required class="form-control">
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Категорія</label>
                            <input type="text" name="category" value="<?= htmlspecialchars($product['category'] ?? '') ?>" required class="form-control" placeholder="Наприклад: Оливи та рідини">
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0">
                            <label class="form-label">Бренд (Виробник)</label>
                            <input type="text" name="brand" value="<?= htmlspecialchars($product['brand'] ?? '') ?>" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Опис</label>
                        <textarea name="description" rows="5" class="form-control"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Зображення</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <?php if (!empty($product['image'])): ?>
                            <div class="mt-2 text-muted small">
                                Поточне зображення: <?= htmlspecialchars($product['image']) ?>
                                <br><img src="uploads/<?= htmlspecialchars($product['image']) ?>" alt="img" class="img-thumbnail mt-1" style="max-width: 100px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <hr class="mb-4">
                    <h5 class="mb-3">Варіанти товару (Артикули)</h5>
                    <div id="variants-container">
                        <?php if (!empty($variants)): ?>
                            <?php foreach ($variants as $v): ?>
                                <div class="row g-2 mb-3 variant-row align-items-end">
                                    <input type="hidden" name="variant_ids[]" value="<?= $v['id'] ?>">
                                    <div class="col-md-4">
                                        <label class="form-label small">Артикул (SKU)</label>
                                        <input type="text" name="variant_skus[]" value="<?= htmlspecialchars($v['sku']) ?>" required class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Ціна (₴)</label>
                                        <input type="number" step="0.01" name="variant_prices[]" value="<?= $v['price'] ?>" required class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Залишок</label>
                                        <input type="number" name="variant_stocks[]" value="<?= $v['stock'] ?>" required class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="this.closest('.variant-row').remove()"><i class="bi bi-trash"></i></button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <!-- Empty variant form for new product or adding more -->
                        <div class="row g-2 mb-3 variant-row align-items-end">
                            <input type="hidden" name="variant_ids[]" value="">
                            <div class="col-md-4">
                                <label class="form-label small">Артикул (SKU)</label>
                                <input type="text" name="variant_skus[]" required class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small">Ціна (₴)</label>
                                <input type="number" step="0.01" name="variant_prices[]" required class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Залишок</label>
                                <input type="number" name="variant_stocks[]" value="0" required class="form-control form-control-sm">
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="if(document.querySelectorAll('.variant-row').length > 1) this.closest('.variant-row').remove()"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="addVariant()"><i class="bi bi-plus-lg"></i> Додати варіант</button>
                    </div>

                    <script>
                    function addVariant() {
                        const container = document.getElementById('variants-container');
                        const rows = container.querySelectorAll('.variant-row');
                        const clone = rows[0].cloneNode(true);
                        clone.querySelectorAll('input').forEach(input => {
                            input.value = input.name === 'variant_stocks[]' ? '0' : '';
                        });
                        container.appendChild(clone);
                    }
                    </script>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Зберегти</button>
                        <a href="index.php?action=list" class="btn btn-outline-secondary">Скасувати</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>