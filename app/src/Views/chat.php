<?php require __DIR__ . '/partials/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="/messages" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
                <h3 class="text-light m-0">Secure Link</h3>
                <div style="width: 60px;"></div>
            </div>

            <div class="card bg-black border-secondary mb-3" style="height: 500px;">
                <div class="card-body overflow-auto d-flex flex-column" id="chat-box">

                    <?php if (empty($messages)): ?>
                        <div class="text-center text-light mt-5">
                            <i class="bi bi-broadcast fs-1"></i>
                            <p>Channel open. Send a signal.</p>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($messages as $msg): ?>
                        <?php
                        $isMe = ((int)$msg['sender_id'] === (int)$_SESSION['user_id']);
                        ?>

                        <div class="d-flex mb-3 <?= $isMe ? 'justify-content-end' : 'justify-content-start' ?>">
                            <div class="p-3 rounded-3 shadow-sm" style="max-width: 75%; 
                                        background-color: <?= $isMe ? '#0dcaf0' : '#343a40' ?>; 
                                        color: <?= $isMe ? '#000' : '#fff' ?>;">

                                <p class="mb-1"><?= nl2br(htmlspecialchars($msg['content'])) ?></p>
                                <small class="<?= $isMe ? 'text-dark' : 'text-light' ?>" style="font-size: 0.75rem;">
                                    <?= date('M d, H:i', strtotime($msg['created_at'])) ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>

            <form action="/messages/<?= $otherUserId ?>" method="POST" class="d-flex gap-2">
                <input type="hidden" name="csrf_token" value="<?= \App\Security\CsrfToken::generate() ?>">
                <input type="text" name="content" class="form-control bg-dark text-light border-secondary"
                    placeholder="Type your transmission..." required autocomplete="off">
                <button type="submit" class="btn btn-info fw-bold">
                    <i class="bi bi-send-fill"></i> Send
                </button>
            </form>

        </div>
    </div>
</div>

<script>
    const chatBox = document.getElementById('chat-box');
    chatBox.scrollTop = chatBox.scrollHeight;
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>