<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Health Tracker</a>
            <div class="navbar-nav ms-auto">
                <?php if (session()->get('user_id')): ?>
                    <a class="nav-link" href="<?= base_url('health/dashboard') ?>">Dashboard</a>
                    <a class="nav-link" href="<?= base_url('auth/logout') ?>">Logout</a>
                <?php else: ?>
                    <a class="nav-link" href="<?= base_url('auth/login') ?>">Login</a>
                    <a class="nav-link" href="<?= base_url('auth/register') ?>">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?= $this->renderSection('content') ?>
    </div>

    <footer class="bg-light text-center py-3 mt-5">
        <p>&copy; 2023 Health Tracker. All rights reserved.</p>
    </footer>
</body>
</html>