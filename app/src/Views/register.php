<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card bg-dark text-white p-4 shadow border-success">
                <h2 class="text-center mb-4">Join the Galaxy</h2>
                <form action="/register" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= \App\Security\CsrfToken::generate() ?>">
                    <div class="mb-3">
                        <label>New Email Transmission</label>
                        <input type="email" name="email" class="form-control bg-secondary text-white border-0" required>
                    </div>
                    <div class="mb-3">
                        <label>Create Security Code</label>
                        <input type="password" name="password" class="form-control bg-secondary text-white border-0"
                            required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2" aria-label="Create new account">Initialize
                        Account</button>
                </form>
                <div class="mt-3 text-center">
                    <a href="/login" class="text-muted small">Already registered? Log in here.</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>