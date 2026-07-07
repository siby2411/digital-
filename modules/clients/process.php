<?php
require_once '../../includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO clients (nom_entreprise, contact_nom, email) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['nom_entreprise'], $_POST['contact_nom'], $_POST['email']]);
    header('Location: index.php?success=1');
}
?>
