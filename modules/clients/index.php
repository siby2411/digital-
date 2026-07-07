<?php require_once '../../includes/header.php'; require_once '../../includes/sidebar.php'; require_once '../../includes/db.php';
$clients = $pdo->query("SELECT * FROM clients")->fetchAll(); ?>
<main class="p-4" style="margin-left: 250px;">
    <h3 class="fw-bold mb-4">Gestion des Clients</h3>
    <div class="card shadow-sm border-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Entreprise</th><th>Contact</th><th>Email</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach($clients as $c): ?>
                <tr>
                    <td class="fw-bold text-dark"><?= htmlspecialchars($c['nom_entreprise']) ?></td>
                    <td><?= htmlspecialchars($c['contact_nom']) ?></td>
                    <td><?= htmlspecialchars($c['contact_email']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php require_once '../../includes/footer.php'; ?>
