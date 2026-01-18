<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card bg-dark text-white shadow border-info">
                <div class="card-header border-info">
                    <h3 class="mb-0 text-info text-center">Modify Lifeform Data</h3>
                </div>
                <div class="card-body p-4">
                    <form action="/profile" method="POST" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="mb-3">
                                <label for="first_name" class="form-label text-light">First Name</label>
                                <input type="text" class="form-control bg-dark text-white border-secondary"
                                    id="first_name" name="first_name"
                                    value="<?= htmlspecialchars($profile['first_name'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label text-light">Last Name</label>
                                <input type="text" name="last_name"
                                    class="form-control bg-secondary text-white border-0"
                                    value="<?= htmlspecialchars($profile['last_name'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Species</label>
                                <input type="text" name="species" class="form-control bg-secondary text-white border-0"
                                    value="<?= htmlspecialchars($profile['species'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label>Home Planet</label>
                                <input type="text" name="planet" class="form-control bg-secondary text-white border-0"
                                    value="<?= htmlspecialchars($profile['planet'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Biological Summary (Bio)</label>
                            <textarea name="bio" class="form-control bg-secondary text-white border-0"
                                rows="4"><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label>Transmission Image (Photo)</label>
                            <input type="file" name="profile_picture"
                                class="form-control bg-secondary text-white border-0">
                            <?php if (!empty($profile['profile_picture'])): ?>
                            <p class="mt-2 small text-muted">Current file:
                                <?= htmlspecialchars($profile['profile_picture']) ?></p>
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-info w-100 fw-bold">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>