<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm border-0 mt-5">
            <div class="card-body p-4">
                <h2 class="text-center mb-4 fw-bold">Реєстрація</h2>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?action=register">
                    <div class="mb-3">
                        <label class="form-label">Логін</label>
                        <input type="text" name="login" required class="form-control" autocomplete="off" placeholder="Ваш логін">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="password" required class="form-control" placeholder="Мінімум 6 символів">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Підтвердження паролю</label>
                        <input type="password" name="password_confirm" required class="form-control" placeholder="Введіть пароль ще раз">
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100 py-2 fw-bold mb-3">
                        Зареєструватися
                    </button>
                </form>

                <div class="text-center">
                    <span class="text-muted">Вже є акаунт?</span> <a href="index.php?action=login" class="text-decoration-none fw-bold">Увійти</a>
                </div>
            </div>
        </div>
    </div>
</div>
