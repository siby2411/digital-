<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
$pdo = getConnexion();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT ca.*, cl.nom_entreprise, cl.contact_nom, cl.contact_email, u.nom AS responsable_nom
    FROM campagnes ca
    JOIN clients cl ON cl.id = ca.client_id
    LEFT JOIN utilisateurs u ON u.id = ca.responsable_id
    WHERE ca.id = :id");
$stmt->execute(['id' => $id]);
$campagne = $stmt->fetch();
if (!$campagne) { flash('error', 'Campagne introuvable.'); redirect('index.php'); }

$stmtCrit = $pdo->prepare("SELECT * FROM criteres_criblage WHERE campagne_id = :id ORDER BY poids DESC");
$stmtCrit->execute(['id' => $id]);
$criteres = $stmtCrit->fetchAll();

$stmtCanaux = $pdo->prepare("SELECT c.* FROM campagne_canaux cc JOIN canaux c ON c.id = cc.canal_id WHERE cc.campagne_id = :id");
$stmtCanaux->execute(['id' => $id]);
$canaux = $stmtCanaux->fetchAll();

$stmtActions = $pdo->prepare("SELECT * FROM planning_actions WHERE campagne_id = :id ORDER BY date_debut ASC");
$stmtActions->execute(['id' => $id]);
$actions = $stmtActions->fetchAll();

$pageTitle = $campagne['nom'];
$eyebrow = 'Campagnes / Détail';
require __DIR__ . '/../../includes/header.php';
?>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card p-4 mb-3">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="text-muted small"><?= e($campagne['nom_entreprise']) ?></div>
                    <h2 class="h5"><?= e($campagne['nom']) ?></h2>
                    <div class="d-flex gap-2 flex-wrap">
                        <?= badgeStatutCampagne($campagne['statut']) ?>
                        <?= badgePriorite($campagne['priorite']) ?>
                        <span class="badge text-bg-light border"><?= ucfirst(str_replace('_',' ',$campagne['objectif'])) ?></span>
                    </div>
                </div>
                <a href="edit.php?id=<?= $id ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Modifier</a>
            </div>
            <p class="mt-3"><?= nl2br(e($campagne['description'])) ?></p>
            <div class="row g-3 mt-2">
                <div class="col-6 col-md-3">
                    <div class="text-muted small">Budget</div>
                    <div class="fw-semibold"><?= formatMontant($campagne['budget']) ?></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="text-muted small">Consommé</div>
                    <div class="fw-semibold"><?= formatMontant($campagne['budget_consomme']) ?></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="text-muted small">Début</div>
                    <div class="fw-semibold"><?= formatDate($campagne['date_debut']) ?></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="text-muted small">Fin</div>
                    <div class="fw-semibold"><?= formatDate($campagne['date_fin']) ?></div>
                </div>
            </div>
        </div>

        <div class="card p-4 mb-3">
            <h3 class="h6 mb-3"><i class="bi bi-radar me-1" style="color:#6C5CE7"></i> Grille de criblage</h3>
            <?php if (empty($criteres)): ?>
                <p class="text-muted small mb-0">Aucun critère défini pour cette campagne.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-modern align-middle">
                        <thead><tr><th>Critère</th><th>Valeur attendue</th><th>Poids</th><th>Validé</th></tr></thead>
                        <tbody>
                        <?php foreach ($criteres as $c): ?>
                            <tr>
                                <td><?= e($c['critere']) ?></td>
                                <td class="text-muted"><?= e($c['valeur_attendue']) ?: '—' ?></td>
                                <td><?= (int)$c['poids'] ?>%</td>
                                <td><?= $c['valide'] ? '<span class="text-success"><i class="bi bi-check-circle-fill"></i></span>' : '<span class="text-muted"><i class="bi bi-x-circle"></i></span>' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="card p-4">
            <h3 class="h6 mb-3"><i class="bi bi-calendar3-week me-1"></i> Actions planifiées</h3>
            <?php if (empty($actions)): ?>
                <p class="text-muted small mb-0">Aucune action de planning liée. <a href="../planning/create.php?campagne_id=<?= $id ?>">En ajouter une</a>.</p>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($actions as $a): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <div class="fw-semibold small"><?= e($a['titre']) ?></div>
                                <div class="text-muted" style="font-size:.78rem;"><?= formatDate($a['date_debut'],'d/m/Y H:i') ?></div>
                            </div>
                            <?= badgeStatutAction($a['statut']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4 mb-3 text-center">
            <div class="text-muted small mb-2">Score de criblage</div>
            <div class="score-ring mx-auto mb-2" style="--value: <?= (int)$campagne['score_criblage'] ?>; width:96px; height:96px;">
                <div class="inner" style="width:80px;height:80px;font-size:1.3rem;"><?= (int)$campagne['score_criblage'] ?></div>
            </div>
            <p class="text-muted small mb-0">Pertinence du ciblage sur <?= count($criteres) ?> critère(s)</p>
        </div>

        <div class="card p-4 mb-3">
            <h3 class="h6 mb-2">Ciblage</h3>
            <div class="small text-muted">Audience</div>
            <div class="mb-2"><?= e($campagne['audience_cible']) ?: '—' ?></div>
            <div class="small text-muted">Tranche d'âge</div>
            <div class="mb-2"><?= e($campagne['tranche_age']) ?: '—' ?></div>
            <div class="small text-muted">Zone géographique</div>
            <div><?= e($campagne['zone_geographique']) ?: '—' ?></div>
        </div>

        <div class="card p-4 mb-3">
            <h3 class="h6 mb-2">Canaux</h3>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($canaux as $ca): ?>
                    <span class="badge" style="background:<?= e($ca['couleur']) ?>;color:#fff;"><?= e($ca['nom']) ?></span>
                <?php endforeach; ?>
                <?php if (empty($canaux)): ?><span class="text-muted small">Aucun canal associé</span><?php endif; ?>
            </div>
        </div>

        <div class="card p-4">
            <h3 class="h6 mb-2">Responsable</h3>
            <p class="mb-0"><?= e($campagne['responsable_nom']) ?: 'Non assigné' ?></p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
