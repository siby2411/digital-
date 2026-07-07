<?php 
require_once '../../includes/header.php'; 
require_once '../../includes/sidebar.php'; 
require_once '../../includes/db.php';

// Récupération des données du planning
$query = "SELECT * FROM planning ORDER BY date_rendezvous ASC";
$plannings = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="p-4" style="margin-left: 250px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Planning des activités</h3>
        <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau rendez-vous</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Titre de l'événement</th>
                        <th>Date prévue</th>
                        <th>Date de création</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($plannings)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Aucun rendez-vous planifié pour le moment.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($plannings as $p): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark">
                                <i class="bi bi-calendar-event me-2 text-primary"></i>
                                <?= htmlspecialchars($p['titre']) ?>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-calendar-check me-1"></i><?= $p['date_rendezvous'] ?>
                                </span>
                            </td>
                            <td><small class="text-muted"><?= $p['created_at'] ?></small></td>
                            <td class="text-end pe-4">
                                <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once '../../includes/footer.php'; ?>
