<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow border-0 mt-5">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="bi bi-credit-card text-primary display-4 d-block mb-3"></i>
                    <h3 class="mb-1">Оплата замовлення</h3>
                    <p class="text-muted">Замовлення #<?= htmlspecialchars($order_id) ?></p>
                </div>

                <form method="POST" action="index.php?action=process_payment">
                    <input type="hidden" name="order_id" value="<?= htmlspecialchars($order_id) ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Номер картки</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-credit-card-2-front"></i></span>
                            <input type="text" class="form-control" placeholder="0000 0000 0000 0000" maxlength="19" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">Термін дії</label>
                            <input type="text" class="form-control" placeholder="MM/YY" maxlength="5" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">CVV</label>
                            <input type="text" class="form-control" placeholder="123" maxlength="3" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Ім'я на картці</label>
                        <input type="text" class="form-control" placeholder="IVAN IVANOV" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                        Оплатити замовлення
                    </button>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted"><i class="bi bi-shield-lock me-1"></i> Безпечний платіж</small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
