<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container text-center py-5">
    <div class="row py-lg-5">
        <div class="col-lg-8 col-md-10 mx-auto">
            <h1 class="display-1 fw-bold text-danger mb-3">Love Beyond Earth</h1>
            <p class="lead text-light mb-5 fs-4">
                Whether you're from Mars, a moon of Jupiter, or the edge of the Andromeda Galaxy,
                your perfect match is waiting among the stars
            </p>

            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                    <a href="/register" class="btn btn-danger btn-lg px-5 fw-bold">Initialize Account</a>
                    <a href="/login" class="btn btn-outline-light btn-lg px-5">Log In</a>
                </div>
            <?php else: ?>
                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                    <a href="/browse" class="btn btn-danger btn-lg px-5 fw-bold">Start Scanning for Life</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container py-5 border-top border-secondary mt-5">
    <div class="row g-4 py-5 row-cols-1 row-cols-lg-3">
        <a href="/messages" class="col text-center text-decoration-none">
            <div class="feature-icon bg-danger bg-gradient mb-3 rounded-circle d-inline-flex align-items-center justify-content-center p-3"
                style="width: 60px; height: 60px;">
                📡
            </div>
            <h3 class="text-light">Find new signals</h3>
            <p class="text-light">Let the galaxy know you're looking for a connection</p>
        </a>
        <a href="/browse" class="col text-center text-decoration-none">
            <div class="feature-icon bg-info bg-gradient mb-3 rounded-circle d-inline-flex align-items-center justify-content-center p-3"
                style="width: 60px; height: 60px;">
                🔬
            </div>
            <h3 class="text-light">Scan</h3>
            <p class="text-light">Filter by species, planet, or atmosphere type to find compatible lifeforms.</p>
        </a>
        <a href="/matches" class="col text-center text-decoration-none">
            <div class="feature-icon bg-warning bg-gradient mb-3 rounded-circle d-inline-flex align-items-center justify-content-center p-3"
                style="width: 60px; height: 60px;">
                💖
            </div>
            <h3 class="text-light">Converge</h3>
            <p class="text-light">When two signals meet, a mutual transmission is established!</p>
        </a>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>