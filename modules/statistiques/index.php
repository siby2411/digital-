<?php 
require_once '../../includes/header.php'; 
require_once '../../includes/sidebar.php'; 
require_once '../../includes/db.php';

try {
    $query = "SELECT c.nom, s.date_mesure, s.impressions, s.clics, s.conversions, s.engagement, s.depense 
              FROM statistiques s 
              JOIN campagnes c ON s.campagne_id = c.id 
              ORDER BY s.date_mesure DESC";
    $stats = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $stats = [];
}
?>

<main class="p-4" style="margin-left: 250px;">
    <h3 class="fw-bold mb-4">Rapport de Performance</h3>

    <?php if (empty($stats)): ?>
        <div class="card shadow-sm border-0 p-5 text-center">
            <i class="bi bi-graph-up text-muted" style="font-size: 3rem;"></i>
            <h5 class="mt-3">Aucune donnée disponible</h5>
            <p class="text-muted">Il semble qu'aucune campagne n'ait encore généré de statistiques.</p>
            <a href="/modules/campagnes/index.php" class="btn btn-outline-primary mt-3">Gérer mes campagnes</a>
        </div>
    <?php else: ?>
        <div class="card shadow-sm border-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Campagne</th>
                        <th>Date</th>
                        <th>Impressions</th>
                        <th>Clics</th>
                        <th>Conversions</th>
                        <th>Dépense</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($stats as $row): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-dark"><?= htmlspecialchars($row['nom']) ?></td>
                        <td><?= $row['date_mesure'] ?></td>
                        <td><?= number_format($row['impressions']) ?></td>
                        <td><?= number_format($row['clics']) ?></td>
                        <td><?= number_format($row['conversions']) ?></td>
                        <td class="text-danger fw-bold"><?= number_format($row['depense'], 2) ?> €</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php require_once '../../includes/footer.php'; ?>
