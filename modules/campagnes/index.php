<?php require_once '../../includes/header.php'; require_once '../../includes/sidebar.php'; require_once '../../includes/db.php';
$campagnes = $pdo->query("SELECT * FROM campagnes")->fetchAll(); ?>
<main class="p-4" style="margin-left: 250px;">
    <h3 class="fw-bold mb-4">Campagnes Digitales</h3>
    <div class="card shadow-sm border-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Nom</th><th>Objectif</th><th>Budget</th><th>Statut</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($campagnes as $c): ?>
                <tr>
                    <td class="fw-bold"><?= htmlspecialchars($c['nom']) ?></td>
                    <td><span class="badge bg-primary-subtle text-primary"><?= $c['objectif'] ?></span></td>
                    <td><?= number_format($c['budget'], 2) ?> €</td>
                    <td><?= $c['statut'] ?></td>
                    <td class="text-end">
                        <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php require_once '../../includes/footer.php'; ?>
