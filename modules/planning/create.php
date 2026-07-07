<?php require_once '../../includes/header.php'; require_once '../../includes/sidebar.php'; ?>
<main class="p-4" style="margin-left:250px;">
    <h3>Planifier une action</h3>
    <form action="process.php" method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label>Titre de l'événement</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Planifier</button>
    </form>
</main>
<?php require_once '../../includes/footer.php'; ?>
