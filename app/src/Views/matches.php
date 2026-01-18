<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container py-5">
    <h2 class="text-center mb-5">Successful Transmissions</h2>

    <?php if (isset($_GET['unliked'])): ?>
    <div class="alert alert-warning text-center shadow-sm">Signal cancelled. The connection won't proceed.</div>
    <?php endif; ?>

    <?php if (isset($_GET['liked'])): ?>
    <div class="alert alert-success text-center shadow-sm">Signal sent successfully!</div>
    <?php endif; ?>

    <ul class="nav nav-tabs mb-4 border-bottom-0" id="matchTabs" role="tablist">
        <li class="nav-item">
            <button class="nav-link active bg-danger text-white fw-bold border-0" id="mutual-tab" data-bs-toggle="tab"
                data-bs-target="#mutual" type="button">Mutual Matches 💖</button>
        </li>
        <li class="nav-item">
            <button class="nav-link text-info fw-bold border-0" id="signals-tab" data-bs-toggle="tab"
                data-bs-target="#signals" type="button">Sent Signals 📡</button>
        </li>
        <li class="nav-item">
            <button class="nav-link text-warning fw-bold border-0" id="received-signals-tab" data-bs-toggle="tab"
                data-bs-target="#received-signals" type="button">Received Signals 📥</button>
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
                            class="card-img-top" style="height: 200px; object-fit: cover;">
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
                            class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?= htmlspecialchars($signal['first_name']) ?></h5>
                            <p class="badge bg-info text-dark"><?= htmlspecialchars($signal['species'] ?? 'Unknown') ?>
                            </p>
                            <form action="/unlike/<?= $signal['user_id'] ?>" method="POST"
                                onsubmit="return confirm('Do you really want to sever this connection?');">
                                <button type="button" class="btn btn-outline-secondary btn-sm w-100"
                                    data-bs-toggle="modal" data-bs-target="#unlikeModal"
                                    data-userid="<?= $signal['user_id'] ?>"
                                    data-username="<?= htmlspecialchars($signal['first_name']) ?>">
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
                            class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?= htmlspecialchars($incoming['first_name']) ?></h5>
                            <p class="badge bg-warning text-dark">Wants to Connect!</p>
                            <form action="/like/<?= $incoming['user_id'] ?>" method="POST" class="mt-2">
                                <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold">Send Signal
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
        <div class="modal-content bg-dark border-info text-light shadow-lg">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-info">📡 Signal Termination</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you wish to stop transmitting to <strong id="modalUserName" class="text-info"></strong>?
                The connection will be lost in deep space.
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep Signal</button>
                <form id="unlikeForm" action="" method="POST">
                    <button type="submit" class="btn btn-info text-dark fw-bold">Confirm Cancellation</button>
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
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>