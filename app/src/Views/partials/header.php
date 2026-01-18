    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $pageTitle ?? 'SpaceSnuggles'; ?></title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="/assets/css/style.css" rel="stylesheet">
        <link rel="icon" type="image/jpeg" href="/uploads/favicon.jpeg">
    </head>

    <body>
        <?php
        $incomingCount = 0;
        $messageCount = 0;
        if (isset($_SESSION['user_id'])) {
            $likeRepo = new \App\Repositories\LikeRepository();
            $incomingCount = $likeRepo->getReceivedCount($_SESSION['user_id']);

            $messageRepo = new \App\Repositories\MessageRepository();
            $messageCount = $messageRepo->getUnreadConversationsCount($_SESSION['user_id']);
        }
        ?>

        <nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-danger mb-4"
            aria-label="Main navigation">
            <div class="container">
                <a class="navbar-brand fw-bold text-danger" href="/">🛸 SPACE SNUGGLES</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-label="Toggle navigation menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li class="nav-item"><a class="nav-link" href="/browse">Browse</a></li>
                            <li class="nav-item">
                                <a class="nav-link position-relative" href="/matches">
                                    Matches & Signals
                                    <?php if ($incomingCount > 0): ?>
                                        <span class="badge rounded-pill bg-danger ms-1"><?= $incomingCount ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link position-relative" href="/messages">
                                    Messages
                                    <?php if ($messageCount > 0): ?>
                                        <span class="badge rounded-pill bg-info ms-1"><?= $messageCount ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <ul class="navbar-nav ms-auto align-items-center">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li class="nav-item me-3">
                                <span class="navbar-text me-3 text-white">
                                    Hi, <strong
                                        class="text-danger"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Lifeform') ?></strong>!
                                    👽
                                </span>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-info me-2" href="/profile">My Profile</a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-sm btn-outline-danger" href="#" data-bs-toggle="modal"
                                    data-bs-target="#logoutModal"> Logout </a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                            <li class="nav-item ms-lg-2"><a class="btn btn-danger btn-sm text-white" href="/register">Join
                                    Now</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
        <a href="https://www.youtube.com/watch?v=U9VNGHIqdN8" target="_blank" style="text-decoration:none;">👽</a>
        <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content bg-dark border-danger text-light">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title">Sever Connection?</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        Are you sure you want to go offline?
                    </div>
                    <div class="modal-footer border-secondary justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            aria-label="Stay logged in">Stay</button>
                        <a href="/logout" class="btn btn-danger">Logout</a>
                    </div>
                </div>
            </div>
        </div>