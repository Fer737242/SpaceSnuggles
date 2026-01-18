<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container py-5">
    <?php if (isset($_GET['liked'])): ?>
        <div id="flash-message" class="alert alert-success alert-dismissible fade show shadow mb-4" role="alert">
            <i class="bi bi-wifi"></i> <strong>Signal Transmitted!</strong> Awaiting response.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <a href="/browse" class="btn btn-outline-info mb-4">Back to Discover</a>

            <div class="card bg-dark border-danger shadow-lg">
                <div class="row g-0">
                    <div class="col-md-5">
                        <img src="/uploads/<?= htmlspecialchars($alien['profile_picture'] ?? 'default.png') ?>"
                            class="img-fluid rounded-start h-100"
                            alt="<?= htmlspecialchars($alien['first_name']) ?>'s profile picture"
                            title="<?= htmlspecialchars($alien['first_name']) ?>'s profile picture"
                            style="object-fit: cover; min-height: 400px;">
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-4 text-light">
                            <h1 class="display-5 fw-bold text-danger mb-0">
                                <?= htmlspecialchars($alien['first_name'] . ' ' . $alien['last_name']) ?></h1>
                            <p class="text-info fs-5 mb-4">Origin: <?= htmlspecialchars($alien['planet']) ?></p>

                            <div class="mb-4">
                                <h5 class="text-uppercase text-light small border-bottom border-secondary pb-1">Species
                                </h5>
                                <p class="fs-5 text-light"><?= htmlspecialchars($alien['species']) ?></p>
                            </div>

                            <div class="mb-4">
                                <h5 class="text-uppercase text-light small border-bottom border-secondary pb-1">Birth
                                    Date</h5>
                                <p class="fs-5 text-light mb-0">
                                    <?= htmlspecialchars($alien['birth_date'] ?? 'Unknown') ?>
                                </p>
                            </div>

                            <div class="mb-4">
                                <h5 class="text-uppercase text-light small border-bottom border-secondary pb-1">Bio</h5>
                                <p class="fs-5 text-light">"<?= nl2br(htmlspecialchars($alien['bio'])) ?>"</p>
                            </div>

                            <form action="/like/<?= htmlspecialchars($alien['user_id']) ?>" method="POST"
                                class="d-grid gap-2">
                                <input type="hidden" name="csrf_token"
                                    value="<?= \App\Security\CsrfToken::generate() ?>">
                                <input type="hidden" name="source" value="details">

                                <button type="submit" class="btn btn-primary btn-lg w-100 shadow"
                                    aria-label="Send signal to <?= htmlspecialchars($alien['first_name']) ?>">
                                    <i class="bi bi-broadcast"></i> Send Signal
                                </button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>