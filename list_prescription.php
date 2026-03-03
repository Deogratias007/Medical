<?php
require __DIR__ . '/includes/bootstrap.php';
require_auth();

$error = '';
$q = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

try {
    $where = '';
    $params = [];

    if ($q !== '') {
        $where = 'WHERE pat.nom LIKE :q OR pat.prenom LIKE :q OR doc.nom LIKE :q OR m.nom LIKE :q';
        $params[':q'] = '%' . $q . '%';
    }

    $countSql = "
        SELECT COUNT(*)
        FROM prescription p
        JOIN medicament m ON p.id_medicament = m.id_medicament
        JOIN visite v ON p.id_visite = v.id_visite
        JOIN patient pat ON v.id_patient = pat.id_patient
        JOIN docteur doc ON v.id_docteur = doc.id_docteur
        $where
    ";

    $stmtCount = $pdo->prepare($countSql);
    $stmtCount->execute($params);
    $totalPrescriptions = (int)$stmtCount->fetchColumn();
    $totalPages = max(1, (int)ceil($totalPrescriptions / $perPage));

    if ($page > $totalPages) {
        $page = $totalPages;
        $offset = ($page - 1) * $perPage;
    }

    $sql = "
        SELECT
            p.id_prescription,
            p.posologie,
            m.nom AS nom_medicament,
            m.forme,
            v.dateVisite,
            v.prix,
            pat.nom AS nom_patient,
            pat.prenom AS prenom_patient,
            doc.nom AS nom_docteur,
            doc.prenom AS prenom_docteur
        FROM prescription p
        JOIN medicament m ON p.id_medicament = m.id_medicament
        JOIN visite v ON p.id_visite = v.id_visite
        JOIN patient pat ON v.id_patient = pat.id_patient
        JOIN docteur doc ON v.id_docteur = doc.id_docteur
        $where
        ORDER BY v.dateVisite DESC, p.id_prescription DESC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $prescriptions = $stmt->fetchAll();

    $totalVisites = (int)$pdo->query('SELECT COUNT(*) FROM visite')->fetchColumn();
    $totalPatients = (int)$pdo->query('SELECT COUNT(*) FROM patient')->fetchColumn();
} catch (PDOException $e) {
    error_log('list_prescription query error: ' . $e->getMessage());
    $prescriptions = [];
    $totalPrescriptions = 0;
    $totalVisites = 0;
    $totalPatients = 0;
    $totalPages = 1;
    $error = safe_error_message();
}

render_layout_start('Liste des prescriptions - Medical', ['active' => 'list']);
?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= h($error) ?></div>
<?php endif; ?>

<section class="mb-4">
    <h2 class="h4 mb-1" style="font-family:'Sora',sans-serif;">Suivi des prescriptions</h2>
    <p class="text-muted mb-0">Vue globale des visites, patients et traitements enregistres.</p>
</section>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stats-card stats-primary">
            <div class="card-body d-flex align-items-center justify-content-between">
                <span><i class="bi bi-journal-medical me-2"></i>Prescriptions</span><strong><?= $totalPrescriptions ?></strong>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stats-card stats-success">
            <div class="card-body d-flex align-items-center justify-content-between">
                <span><i class="bi bi-calendar2-check me-2"></i>Visites</span><strong><?= $totalVisites ?></strong>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stats-card stats-info">
            <div class="card-body d-flex align-items-center justify-content-between">
                <span><i class="bi bi-people me-2"></i>Patients</span><strong><?= $totalPatients ?></strong>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="GET" class="d-flex gap-2 flex-grow-1">
            <input type="text" name="q" value="<?= h($q) ?>" class="form-control" placeholder="Rechercher patient, docteur, medicament">
            <button class="btn btn-outline-primary" type="submit">Rechercher</button>
        </form>
        <div class="d-flex gap-2">
            <a href="add_visite.php" class="btn btn-primary btn-sm">Nouvelle visite</a>
            <a href="add_prescription.php" class="btn btn-success btn-sm">Nouvelle prescription</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Date visite</th>
                    <th>Docteur</th>
                    <th>Medicament</th>
                    <th>Posologie</th>
                    <th>Prix</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($prescriptions) > 0): ?>
                <?php foreach ($prescriptions as $row): ?>
                    <tr>
                        <td><?= h($row['nom_patient']) ?> <?= h($row['prenom_patient']) ?></td>
                        <td><?= h(date('d/m/Y', strtotime($row['dateVisite']))) ?></td>
                        <td>Dr. <?= h($row['nom_docteur']) ?> <?= h($row['prenom_docteur']) ?></td>
                        <td><?= h($row['nom_medicament']) ?> (<?= h($row['forme']) ?>)</td>
                        <td><?= h($row['posologie']) ?></td>
                        <td><?= number_format((float)$row['prix'], 0, ',', ' ') ?> F</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center py-4">Aucune prescription trouvee.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small>Page <?= $page ?> / <?= $totalPages ?></small>
        <div class="btn-group">
            <?php
            $prev = max(1, $page - 1);
            $next = min($totalPages, $page + 1);
            $qParam = urlencode($q);
            ?>
            <a class="btn btn-outline-secondary btn-sm <?= $page <= 1 ? 'disabled' : '' ?>" href="?q=<?= $qParam ?>&page=<?= $prev ?>">Precedent</a>
            <a class="btn btn-outline-secondary btn-sm <?= $page >= $totalPages ? 'disabled' : '' ?>" href="?q=<?= $qParam ?>&page=<?= $next ?>">Suivant</a>
        </div>
    </div>
</div>
<?php render_layout_end(); ?>
