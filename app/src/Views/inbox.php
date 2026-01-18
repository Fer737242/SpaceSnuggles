<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="text-white mb-4">
                <i class="bi bi-inbox-fill text-info"></i> Subspace Frequencies
            </h2>

            <?php if (empty($conversations)): ?>
            <div class="alert alert-dark border-secondary text-center">
                <p class="mb-3">No active transmissions.</p>
                <a href="/browse" class="btn btn-outline-info">Scan for Lifeforms</a>
            </div>
            <?php else: ?>

            <div class="list-group bg-dark border-secondary">
                <?php foreach ($conversations as $chat): ?>
                <a href="/messages/<?= $chat['user_id'] ?>"
                    class="list-group-item list-group-item-action bg-black text-light border-secondary d-flex align-items-center p-3">

                    <img src="/uploads/<?= htmlspecialchars($chat['profile_picture'] ?? 'default.png') ?>" alt="Avatar"
                        class="rounded-circle me-3 border border-secondary"
                        style="width: 50px; height: 50px; object-fit: cover;">

                    <div class="flex-grow-1">
                        <h5 class="mb-0 text-info">
                            <?= htmlspecialchars($chat['first_name']) ?>
                        </h5>
                        <small class="text-muted">Click to open frequency</small>
                    </div>

                    <i class="bi bi-chevron-right text-muted"></i>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>