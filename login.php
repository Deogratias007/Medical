<?php
require __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    header('Location: list_prescription.php');
    exit;
}

$error = '';
$maxAttempts = 5;
$lockSeconds = 300;
$attempts = (int)($_SESSION['login_attempts'] ?? 0);
$firstFailedAt = (int)($_SESSION['login_first_failed_at'] ?? 0);

if ($attempts > 0 && $firstFailedAt > 0 && (time() - $firstFailedAt) >= $lockSeconds) {
    unset($_SESSION['login_attempts'], $_SESSION['login_first_failed_at']);
    $attempts = 0;
    $firstFailedAt = 0;
}

if ($attempts >= $maxAttempts && (time() - $firstFailedAt) < $lockSeconds) {
    $remaining = $lockSeconds - (time() - $firstFailedAt);
    $error = 'Trop de tentatives. Reessayez dans ' . $remaining . ' secondes.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === '') {
    verify_csrf_or_die();

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $expectedUser = (string)($config['auth']['username'] ?? '');
    $expectedPass = (string)($config['auth']['password'] ?? '');
    $expectedHash = (string)($config['auth']['password_hash'] ?? '');

    $userOk = hash_equals($expectedUser, $username);
    $passOk = false;

    if ($expectedHash !== '') {
        $passOk = password_verify($password, $expectedHash);
    } else {
        $passOk = hash_equals($expectedPass, $password);
    }

    if ($userOk && $passOk) {
        $_SESSION['auth_user'] = $username;
        $_SESSION['last_activity'] = time();
        unset($_SESSION['login_attempts'], $_SESSION['login_first_failed_at']);
        session_regenerate_id(true);
        header('Location: list_prescription.php');
        exit;
    }

    $_SESSION['login_attempts'] = $attempts + 1;
    if (empty($_SESSION['login_first_failed_at'])) {
        $_SESSION['login_first_failed_at'] = time();
    }

    $error = 'Identifiants invalides.';
}

render_layout_start('Connexion - Medical', ['show_nav' => false, 'container_class' => 'container py-5']);
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="text-center mb-3">
            <div class="brand-pill mx-auto mb-2"><i class="bi bi-shield-lock"></i></div>
            <h1 class="h4 mb-1" style="font-family:'Sora',sans-serif;">Espace securise</h1>
            <p class="text-muted mb-0">Connectez-vous pour acceder au suivi medical.</p>
        </div>
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Connexion</div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= h($error) ?></div>
                <?php endif; ?>
                <form method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Utilisateur</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php render_layout_end(); ?>
