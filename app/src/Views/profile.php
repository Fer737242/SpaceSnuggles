<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container py-4">

    <?php if (isset($_GET['updated'])): ?>
        <div id="flash-message" class="alert alert-success alert-dismissible fade show shadow" role="alert">
            <i class="bi bi-check-circle-fill"></i> <strong>Transmission Complete.</strong> Profile data updated.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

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

    <hr class="my-5 border-secondary">
    <div class="card border-danger bg-dark mb-5">
        <div class="card-body">
            <h5 class="card-title text-danger">Danger Zone</h5>
            <p class="card-text text-muted">
                Once you delete your account, there is no going back.
                Your identity will be wiped from the database, but your sent messages
                will remain visible as "Deleted User".
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                    data-bs-target="#deleteAccountModal">
                    Delete Account
                </button>
            </p>
        </div>
    </div>

    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-light border-danger">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-danger">⚠️ Self-Destruct Sequence</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you absolutely sure?</p>
                    <p>This action <strong>cannot</strong> be undone. Your profile will be permanently erased.</p>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abort</button>
                    <form action="/delete-account" method="POST">
                        <button type="submit" class="btn btn-danger">Confirm Deletion</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-close the alert after 3 seconds
    const flashMessage = document.getElementById('flash-message');
    if (flashMessage) {
        setTimeout(() => {
            const alert = bootstrap.Alert.getOrCreateInstance(flashMessage);
            alert.close();
        }, 3000);
    }
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>