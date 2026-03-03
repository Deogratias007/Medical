<?php
require __DIR__ . '/includes/bootstrap.php';
require_auth();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_or_die();

    $posologie = trim((string)($_POST['posologie'] ?? ''));
    $idVisiteRaw = trim((string)($_POST['id_visite'] ?? ''));
    $idMedRaw = trim((string)($_POST['id_medicament'] ?? ''));

    $idVisite = filter_var($idVisiteRaw, FILTER_VALIDATE_INT);
    $idMed = filter_var($idMedRaw, FILTER_VALIDATE_INT);

    $validInput = $posologie !== '' && mb_strlen($posologie) >= 3 && mb_strlen($posologie) <= 1000 && $idVisite !== false && $idVisite > 0 && $idMed !== false && $idMed > 0;

    if (!$validInput) {
        $error = 'Veuillez fournir des informations valides dans tous les champs.';
    } else {
        try {
            $visiteExists = record_exists($pdo, 'visite', 'id_visite', (int)$idVisite);
            $medExists = record_exists($pdo, 'medicament', 'id_medicament', (int)$idMed);
            if (!$visiteExists || !$medExists) {
                $error = 'Visite ou medicament introuvable.';
            } else {
                $sql = 'INSERT INTO prescription (posologie, id_visite, id_medicament) VALUES (?, ?, ?)';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$posologie, $idVisite, $idMed]);
                $message = 'Prescription enregistree avec succes.';
            }
        } catch (PDOException $e) {
            error_log('add_prescription insert error: ' . $e->getMessage());
            $error = safe_error_message();
        }
    }
}

try {
    $visites = $pdo->query(
        'SELECT v.id_visite, v.dateVisite, p.nom, p.prenom
         FROM visite v
         JOIN patient p ON v.id_patient = p.id_patient
         ORDER BY v.dateVisite DESC'
    )->fetchAll();

    $medocs = $pdo->query('SELECT id_medicament, nom, forme FROM medicament ORDER BY nom')->fetchAll();
} catch (PDOException $e) {
    error_log('add_prescription fetch data error: ' . $e->getMessage());
    $visites = [];
    $medocs = [];
    $error = safe_error_message();
}

render_layout_start('Nouvelle prescription - Medical', ['active' => 'prescription']);
?>
<div class="mx-auto form-page">
    <section class="mb-3">
        <h2 class="h4 mb-1" style="font-family:'Sora',sans-serif;">Nouvelle prescription</h2>
        <p class="text-muted mb-0">Associer un medicament a une visite et definir la posologie.</p>
    </section>
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="bi bi-prescription2 me-2"></i>Nouvelle prescription</h4>
        </div>
        <div class="card-body">
            <?php if ($message): ?>
                <div class="alert alert-success"><?= h($message) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= h($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Visite</label>
                    <select name="id_visite" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($visites as $v): ?>
                            <option value="<?= (int)$v['id_visite'] ?>">
                                <?= h($v['nom']) ?> <?= h($v['prenom']) ?> - <?= h(date('d/m/Y', strtotime($v['dateVisite']))) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Medicament</label>
                    <select name="id_medicament" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($medocs as $m): ?>
                            <option value="<?= (int)$m['id_medicament'] ?>"><?= h($m['nom']) ?> (<?= h($m['forme']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Posologie</label>
                    <textarea name="posologie" class="form-control" rows="4" maxlength="1000" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">Enregistrer</button>
            </form>
        </div>
    </div>
</div>
<?php render_layout_end(); ?>
