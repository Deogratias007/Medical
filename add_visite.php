<?php
require __DIR__ . '/includes/bootstrap.php';
require_auth();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_or_die();

    $date = trim((string)($_POST['dateVisite'] ?? ''));
    $prixRaw = trim((string)($_POST['prix'] ?? ''));
    $idDocRaw = trim((string)($_POST['id_docteur'] ?? ''));
    $idPatRaw = trim((string)($_POST['id_patient'] ?? ''));

    $prix = filter_var($prixRaw, FILTER_VALIDATE_FLOAT);
    $idDoc = filter_var($idDocRaw, FILTER_VALIDATE_INT);
    $idPat = filter_var($idPatRaw, FILTER_VALIDATE_INT);

    $validInput = is_valid_date($date) && $prix !== false && $prix >= 0 && $idDoc !== false && $idDoc > 0 && $idPat !== false && $idPat > 0;

    if (!$validInput) {
        $error = 'Veuillez fournir des informations valides dans tous les champs.';
    } else {
        try {
            $doctorExists = record_exists($pdo, 'docteur', 'id_docteur', (int)$idDoc);
            $patientExists = record_exists($pdo, 'patient', 'id_patient', (int)$idPat);
            if (!$doctorExists || !$patientExists) {
                $error = 'Docteur ou patient introuvable.';
            } else {
                $sql = 'INSERT INTO visite (dateVisite, prix, id_docteur, id_patient) VALUES (?, ?, ?, ?)';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$date, $prix, $idDoc, $idPat]);
                $message = 'Visite enregistree avec succes.';
            }
        } catch (PDOException $e) {
            error_log('add_visite insert error: ' . $e->getMessage());
            $error = safe_error_message();
        }
    }
}

try {
    $docteurs = $pdo->query('SELECT id_docteur, nom, prenom FROM docteur ORDER BY nom, prenom')->fetchAll();
    $patients = $pdo->query('SELECT id_patient, nom, prenom FROM patient ORDER BY nom, prenom')->fetchAll();
} catch (PDOException $e) {
    error_log('add_visite fetch data error: ' . $e->getMessage());
    $docteurs = [];
    $patients = [];
    $error = safe_error_message();
}

render_layout_start('Nouvelle visite - Medical', ['active' => 'visite']);
?>
<div class="mx-auto form-page">
    <section class="mb-3">
        <h2 class="h4 mb-1" style="font-family:'Sora',sans-serif;">Nouvelle visite</h2>
        <p class="text-muted mb-0">Enregistrer une consultation medicale avec patient et praticien.</p>
    </section>
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Nouvelle visite</h4>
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
                    <label class="form-label">Date de la visite</label>
                    <input type="date" name="dateVisite" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Prix (FCFA)</label>
                    <input type="number" name="prix" class="form-control" min="0" step="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Docteur</label>
                    <select name="id_docteur" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($docteurs as $d): ?>
                            <option value="<?= (int)$d['id_docteur'] ?>">Dr. <?= h($d['nom']) ?> <?= h($d['prenom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Patient</label>
                    <select name="id_patient" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($patients as $p): ?>
                            <option value="<?= (int)$p['id_patient'] ?>"><?= h($p['nom']) ?> <?= h($p['prenom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Enregistrer</button>
            </form>
        </div>
    </div>
</div>
<?php render_layout_end(); ?>
