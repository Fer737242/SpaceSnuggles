<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card bg-dark text-white p-4 shadow border-danger">
                <h2 class="text-center mb-4">Identify Yourself</h2>
                <form action="/login" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= \App\Security\CsrfToken::generate() ?>">
                    <div class="mb-3">
                        <label>Email Transmission</label>
                        <input type="email" name="email" class="form-control bg-secondary text-white border-0" required>
                    </div>
                    <div class="mb-3">
                        <label>Security Code (Password)</label>
                        <input type="password" name="password" class="form-control bg-secondary text-white border-0"
                            required>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 py-2" aria-label="Log in to your account">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>