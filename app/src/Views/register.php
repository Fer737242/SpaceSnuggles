<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpaceSnuggles - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<!-- see http://localhost/register -->

<body>

    <?php require __DIR__ . '/partials/header.php'; ?>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-header text-center py-3">
                        <h3>Join the Galaxy &#x1F30C;</h3>
                    </div>
                    <div class="card-body p-4">

                        <form action="/register" method="POST">

                            <div class="mb-3">
                                <label for="email" class="form-label text-light">Cosmic Email</label>
                                <input type="email" class="form-control" id="email" name="email" required
                                    placeholder="zog@mars.com">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label text-light">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <div class="mb-3 text-center">
                                <div class="d-grid">
                                    <a href="/login" class="btn btn-primary btn-lg">Login</a>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-danger btn-lg">Register</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>