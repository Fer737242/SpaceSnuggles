<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container">
    <h2 class="mb-4 text-center">Lifeforms Near You</h2>

    <div class="row justify-content-center mb-5">
        <div class="col-md-10">
            <form action="/browse" method="GET" class="row g-2 bg-dark p-3 rounded shadow-sm">
                <div class="col-md-4">
                    <select name="species" class="form-select bg-secondary text-white border-0">
                        <option value="">All Species</option>
                        <?php foreach ($attributes['species'] as $s): ?>
                        <option value="<?= htmlspecialchars($s) ?>" <?= ($selectedSpecies == $s) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="planet" class="form-select bg-secondary text-white border-0">
                        <option value="">All Planets</option>
                        <?php foreach ($attributes['planets'] as $p): ?>
                        <option value="<?= htmlspecialchars($p) ?>" <?= ($selectedPlanet == $p) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-danger w-100">Filter</button>
                    <a href="/browse" class="btn btn-outline-light">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <?php foreach ($aliens as $alien): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 alien-card bg-dark text-white border-secondary">
                <img src="/uploads/<?= htmlspecialchars($alien['profile_picture'] ?? 'default.png') ?>"
                    class="card-img-top" alt="Profile picture of <?= htmlspecialchars($alien['first_name']) ?>"
                    title="View <?= htmlspecialchars($alien['first_name']) ?>'s profile" style="height: 250px;
                object-fit: cover;">
                <div class="card-body text-center">
                    <h5><?= htmlspecialchars($alien['first_name']) ?></h5>
                    <p class="badge bg-danger"><?= htmlspecialchars($alien['species']) ?></p>
                    <p class="small"><?= htmlspecialchars($alien['planet']) ?></p>
                </div>
                <div class="card-footer d-grid">
                    <a href="/view-profile/<?= $alien['user_id'] ?>" class="btn btn-outline-info">View Profile</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>