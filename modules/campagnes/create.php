<?php 
require_once '../../includes/header.php'; 
require_once '../../includes/sidebar.php'; 
require_once '../../includes/db.php';

// Récupération des clients pour le menu déroulant (pour éviter l'erreur client_id cannot be null)
$clients = $pdo->query("SELECT id, nom_entreprise FROM clients")->fetchAll();
?>

<main class="p-4" style="margin-left: 250px;">
    <h3 class="fw-bold mb-4 text-primary">Créer une nouvelle campagne</h3>
    
    <form action="process.php" method="POST" class="card p-4 shadow-sm border-0 rounded-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nom de la campagne</label>
                <input type="text" name="nom" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Client associé</label>
                <select name="client_id" class="form-select" required>
                    <?php foreach ($clients as $client): ?>
                        <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['nom_entreprise']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Objectif</label>
                <select name="objectif" class="form-select">
                    <option value="notoriete">Notoriété</option>
                    <option value="trafic">Trafic</option>
                    <option value="conversion">Conversion</option>
                    <option value="engagement">Engagement</option>
                    <option value="leads">Leads</option>
                    <option value="fidelisation">Fidélisation</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Budget (€)</label>
                <input type="number" name="budget" class="form-control" step="0.01" value="0.00">
            </div>

            <div class="col-md-4">
                <label class="form-label">Priorité</label>
                <select name="priorite" class="form-select">
                    <option value="basse">Basse</option>
                    <option value="normale" selected>Normale</option>
                    <option value="haute">Haute</option>
                    <option value="critique">Critique</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Date de début</label>
                <input type="date" name="date_debut" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Date de fin</label>
                <input type="date" name="date_fin" class="form-control" required>
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary px-5">Enregistrer la campagne</button>
            <a href="index.php" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</main>

<?php require_once '../../includes/footer.php'; ?>
