<?php
require_once '../../includes/header.php';
require_once '../../includes/db.php';

$id = $_GET['id'] ?? null;
$campagne = $pdo->prepare("SELECT * FROM campagnes WHERE id = ?");
$campagne->execute([$id]);
$c = $campagne->fetch();

if (!$c) die("Campagne non trouvée.");
?>

<div class="container p-4">
    <h3 class="fw-bold mb-4">Modifier : <?= e($c['nom']) ?></h3>
    <form action="process_edit.php" method="POST">
        <input type="hidden" name="id" value="<?= $c['id'] ?>">
        <div class="card p-4 shadow-sm border-0 rounded-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" value="<?= e($c['nom']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="brouillon" <?= $c['statut'] == 'brouillon' ? 'selected' : '' ?>>Brouillon</option>
                        <option value="en_cours" <?= $c['statut'] == 'en_cours' ? 'selected' : '' ?>>En cours</option>
                        <option value="terminee" <?= $c['statut'] == 'terminee' ? 'selected' : '' ?>>Terminée</option>
                    </select>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary px-4">Enregistrer les modifications</button>
                </div>
            </div>
        </div>
    </form>
</div>
