<?php

function render_layout_start(string $title, array $options = []): void
{
    $showNav = $options['show_nav'] ?? true;
    $active = $options['active'] ?? '';
    $containerClass = $options['container_class'] ?? 'container py-4';
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/app.css">
</head>
<body class="app-body">
    <div class="bg-orb orb-a"></div>
    <div class="bg-orb orb-b"></div>
    <?php if ($showNav): ?>
    <nav class="navbar navbar-expand-lg main-nav mb-4">
        <div class="container">
            <a class="navbar-brand brand-mark" href="list_prescription.php">
                <span class="brand-pill"><i class="bi bi-heart-pulse"></i></span>
                <span>Medical Desk</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appNav" aria-controls="appNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="appNav">
                <div class="navbar-nav me-auto">
                    <a class="nav-link <?= $active === 'list' ? 'active' : '' ?>" href="list_prescription.php">Prescriptions</a>
                    <a class="nav-link <?= $active === 'visite' ? 'active' : '' ?>" href="add_visite.php">Nouvelle visite</a>
                    <a class="nav-link <?= $active === 'prescription' ? 'active' : '' ?>" href="add_prescription.php">Nouvelle prescription</a>
                </div>
                <?php if (is_logged_in()): ?>
                    <div class="nav-user">
                        <span class="nav-user-name"><?= h(current_username()) ?></span>
                        <a class="btn btn-sm btn-soft" href="logout.php">Deconnexion</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    <main class="<?= h($containerClass) ?>">
    <?php
}

function render_layout_end(): void
{
    ?>
    </main>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
    <?php
}
