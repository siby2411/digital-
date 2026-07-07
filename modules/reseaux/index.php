<?php 
require_once '../../includes/header.php'; 
require_once '../../includes/sidebar.php'; 
require_once '../../includes/db.php';

try {
    $reseaux = $pdo->query("SELECT * FROM reseaux ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<main class="p-4" style="margin-left: 250px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Réseaux Sociaux</h3>
        <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Configurer réseau</a>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">Erreur : <?= htmlspecialchars($error) ?></div>
    <?php elseif (empty($reseaux)): ?>
        <div class="card shadow-sm border-0 p-5 text-center">
            <i class="bi bi-share text-muted" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Aucun réseau configuré</h5>
            <p class="text-muted">Commencez par ajouter un réseau social.</p>
        </div>
    <?php else: ?>
        <div class="card shadow-sm border-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nom</th>
                        <th>URL</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($reseaux as $r): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-dark"><i class="bi bi-globe me-2 text-primary"></i><?= htmlspecialchars($r['nom']) ?></td>
                        <td><a href="<?= htmlspecialchars($r['url']) ?>" target="_blank" class="text-decoration-none text-muted"><?= htmlspecialchars($r['url']) ?></a></td>
                        <td class="text-end pe-4">
                            <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <a href="delete.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

<?php require_once '../../includes/footer.php'; ?>
