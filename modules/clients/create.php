<?php 
require_once '../../includes/header.php'; 
require_once '../../includes/db.php';
?>
<div class="container p-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-5 border-0 shadow-sm rounded-4">
                <h4 class="mb-4">Ajouter un Annonceur</h4>
                <form action="process.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nom Entreprise</label>
                        <input type="text" name="nom_entreprise" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact</label>
                            <input type="text" name="contact_nom" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Enregistrer l'annonceur</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>
