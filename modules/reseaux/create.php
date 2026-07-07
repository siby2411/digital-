<?php 
require_once '../../includes/header.php'; 
require_once '../../includes/sidebar.php'; 
?>
<main class="p-4" style="margin-left:250px;">
    <h3 class="fw-bold mb-4">Ajouter un Réseau Social</h3>
    <form action="process.php" method="POST" class="card p-4 shadow-sm border-0 rounded-4">
        <div class="mb-3">
            <label class="form-label">Nom du réseau (ex: Facebook, Instagram)</label>
            <input type="text" name="nom" class="form-control" placeholder="Nom du réseau" required>
        </div>
        <div class="mb-3">
            <label class="form-label">URL de profil</label>
            <input type="url" name="url" class="form-control" placeholder="https://..." required>
        </div>
        <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
    </form>
</main>
<?php require_once '../../includes/footer.php'; ?>
