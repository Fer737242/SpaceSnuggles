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

                        <input type="hidden" name="csrf_token" value="<?= \App\Security\CsrfToken::generate() ?>">

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label text-info">First Name</label>
                                <input type="text" class="form-control bg-dark text-light border-secondary"
                                    id="first_name" name="first_name"
                                    value="<?= htmlspecialchars($profile['first_name'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label text-info">Last Name</label>
                                <input type="text" class="form-control bg-dark text-light border-secondary"
                                    id="last_name" name="last_name"
                                    value="<?= htmlspecialchars($profile['last_name'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="planet" class="form-label text-info">Home Planet</label>
                                <input type="text" class="form-control bg-dark text-light border-secondary" id="planet"
                                    name="planet" value="<?= htmlspecialchars($profile['planet'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="species" class="form-label text-info">Species</label>
                                <input type="text" class="form-control bg-dark text-light border-secondary" id="species"
                                    name="species" value="<?= htmlspecialchars($profile['species'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="birth_date" class="form-label text-info">Date of Birth (Earth Calendar)</label>
                            <input type="date" class="form-control bg-dark text-light border-secondary" id="birth_date"
                                name="birth_date" value="<?= htmlspecialchars($profile['birth_date'] ?? '') ?>">
                        </div>

                        <div class="mb-4">
                            <label for="bio" class="form-label text-info">Bio / Mission Statement</label>
                            <textarea class="form-control bg-dark text-light border-secondary" id="bio" name="bio"
                                rows="4"><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="profile_picture" class="form-label text-info">Profile Hologram</label>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="file" class="form-control bg-dark text-light border-secondary"
                                        id="profile_picture" name="profile_picture">
                                    <div class="form-text text-muted">Leave empty to keep current picture.</div>
                                </div>
                                <div class="col-md-6">
                                    <?php if (!empty($profile['profile_picture'])): ?>
                                        <div class="text-center">
                                            <p class="text-info small mb-2">Your current hologram:</p>
                                            <img src="/uploads/<?= htmlspecialchars($profile['profile_picture']) ?>"
                                                alt="Current profile picture" class="img-fluid rounded border border-info"
                                                style="max-height: 150px; object-fit: cover;">
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center text-muted">
                                            <p class="small">No hologram uploaded yet.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-outline-primary btn-lg" aria-label="Update profile information">
                                <i class="bi bi-save-fill"></i> Update Identity
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-5 border-secondary">
    <div class="card border-danger bg-dark mb-5">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title text-danger mb-0">Danger Zone</h5>
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                    data-bs-target="#deleteAccountModal" aria-label="Delete account">
                    Delete Account
                </button>
            </div>
            <p class="card-text text-muted mt-2">
                Once you delete your account, there is no going back.
                Your identity will be wiped from the database, but your sent messages
                will remain visible as "Deleted User".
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Cancel account deletion">Abort</button>
                    <form action="/delete-account" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= \App\Security\CsrfToken::generate() ?>">
                        <button type="submit" class="btn btn-danger" aria-label="Confirm account deletion">Confirm Deletion</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const flashMessage = document.getElementById('flash-message');
    if (flashMessage) {
        setTimeout(() => {
            const alert = bootstrap.Alert.getOrCreateInstance(flashMessage);
            alert.close();
        }, 3000);
    }
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>