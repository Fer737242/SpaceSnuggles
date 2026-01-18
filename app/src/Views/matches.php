<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container py-5">
    <h2 class="text-center mb-5">Successful Transmissions</h2>

    <?php if (isset($_GET['unliked'])): ?>
        <div id="flash-message" class="alert alert-warning alert-dismissible fade show text-center shadow-sm" role="alert">
            ✅ Signal cancelled. The connection is now lost succesfully ✅.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['liked'])): ?>
        <div id="flash-message" class="alert alert-success alert-dismissible fade show text-center shadow-sm" role="alert">
            Signal sent successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['liked'])): ?>
        <div class="alert alert-success text-center shadow-sm">Signal sent successfully!</div>
    <?php endif; ?>

    <ul class="nav nav-tabs mb-4 border-bottom-0" id="matchTabs" role="tablist">
        <li class="nav-item">
            <button class="nav-link active bg-danger text-white fw-bold border-0" id="mutual-tab" data-bs-toggle="tab"
                data-bs-target="#mutual" type="button" aria-label="View mutual matches">Matches 💖</button>
        </li>
        <li class="nav-item">
            <button class="nav-link text-info fw-bold border-0" id="signals-tab" data-bs-toggle="tab"
                data-bs-target="#signals" type="button" aria-label="View sent signals">Sent Signals 📡</button>
        </li>
        <li class="nav-item">
            <button class="nav-link text-warning fw-bold border-0" id="received-signals-tab" data-bs-toggle="tab"
                data-bs-target="#received-signals" type="button" aria-label="View received signals">Received Signals 📥</button>
        </li>
    </ul>

    <div class="tab-content bg-dark p-4 rounded-bottom border border-top-0" id="matchTabsContent"
        style="border-color: #444 !important;">

        <div class="tab-pane fade show active" id="mutual" role="tabpanel">
            <div class="row">
                <?php if (empty($mutualMatches)): ?>
                    <p class="text-center text-muted mt-4">No mutual connections detected yet.</p>
                <?php else: ?>
                    <?php foreach ($mutualMatches as $match): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 bg-black border-danger text-white">
                                <img src="/uploads/<?= htmlspecialchars($match['profile_picture'] ?? 'default.png') ?>"
                                    class="card-img-top" alt="<?= htmlspecialchars($match['first_name']) ?>'s profile picture"
                                    title="<?= htmlspecialchars($match['first_name']) ?>" style="height: 200px; object-fit: cover;">
                                <div class="card-body text-center">
                                    <h5 class="card-title"><?= htmlspecialchars($match['first_name']) ?></h5>
                                    <p class="badge bg-danger"><?= htmlspecialchars($match['species'] ?? 'Unknown') ?></p>
                                    <p class="small text-muted">Intergalactic Match confirmed! 🚀</p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="tab-pane fade" id="signals" role="tabpanel">
            <div class="row">
                <?php if (empty($sentSignals)): ?>
                    <p class="text-center text-muted mt-4">You haven't sent any signals yet.</p>
                <?php else: ?>
                    <?php foreach ($sentSignals as $signal): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 bg-black border-info text-white">
                                <img src="/uploads/<?= htmlspecialchars($signal['profile_picture'] ?? 'default.png') ?>"
                                    class="card-img-top" alt="<?= htmlspecialchars($signal['first_name']) ?>'s profile picture"
                                    title="<?= htmlspecialchars($signal['first_name']) ?>" style="height: 200px; object-fit: cover;">
                                <div class="card-body text-center">
                                    <h5 class="card-title"><?= htmlspecialchars($signal['first_name']) ?></h5>
                                    <p class="badge bg-info text-dark"><?= htmlspecialchars($signal['species'] ?? 'Unknown') ?>
                                    </p>
                                    <form action="/unlike/<?= $signal['user_id'] ?>" method="POST"
                                        onsubmit="return confirm('Do you really want to sever this connection?');">
                                        <input type="hidden" name="csrf_token" value="<?= \App\Security\CsrfToken::generate() ?>">
                                        <button type="button" class="btn btn-warning btn-sm w-100 fw-bold"
                                            data-bs-toggle="modal" data-bs-target="#unlikeModal"
                                            data-userid="<?= $signal['user_id'] ?>"
                                            data-username="<?= htmlspecialchars($signal['first_name']) ?>"
                                            aria-label="Cancel signal to <?= htmlspecialchars($signal['first_name']) ?>">
                                            Cancel Signal
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="tab-pane fade" id="received-signals" role="tabpanel">
            <div class="row">
                <?php if (empty($receivedSignals)): ?>
                    <p class="text-center text-muted mt-4">No incoming signals yet.</p>
                <?php else: ?>
                    <?php foreach ($receivedSignals as $incoming): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 bg-black border-warning text-white">
                                <img src="/uploads/<?= htmlspecialchars($incoming['profile_picture'] ?? 'default.png') ?>"
                                    class="card-img-top" alt="<?= htmlspecialchars($incoming['first_name']) ?>'s profile picture"
                                    title="<?= htmlspecialchars($incoming['first_name']) ?>" style="height: 200px; object-fit: cover;">
                                <div class="card-body text-center">
                                    <h5 class="card-title"><?= htmlspecialchars($incoming['first_name']) ?></h5>
                                    <p class="badge bg-warning text-dark">Wants to Connect!</p>
                                    <form action="/like/<?= $incoming['user_id'] ?>" method="POST" class="mt-2">
                                        <input type="hidden" name="csrf_token" value="<?= \App\Security\CsrfToken::generate() ?>">
                                        <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold"
                                            aria-label="Send signal back to <?= htmlspecialchars($incoming['first_name']) ?>">Send Signal
                                            Back</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="unlikeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-light border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-danger">⚠️ Signal Interruption</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you wish to stop transmitting to <strong id="modalUserName" class="text-info"></strong>?
                <br>
                The connection will be lost in deep space.
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Cancel </button>

                <form id="unlikeForm" action="" method="POST">
                    <button type="submit" class="btn btn-danger">Sever Connection</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const unlikeModal = document.getElementById('unlikeModal');
    if (unlikeModal) {
        unlikeModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-userid');
            const userName = button.getAttribute('data-username');
            const modalNameSpan = unlikeModal.querySelector('#modalUserName');
            const form = unlikeModal.querySelector('#unlikeForm');
            modalNameSpan.textContent = userName;
            form.action = '/unlike/' + userId;
        });
    }
    const flashMessage = document.getElementById('flash-message');
    if (flashMessage) {
        setTimeout(() => {
            const alert = bootstrap.Alert.getOrCreateInstance(flashMessage);
            alert.close();
        }, 3000);
    }
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>