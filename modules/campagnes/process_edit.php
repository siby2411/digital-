<?php
require_once '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE campagnes SET nom = :nom, statut = :statut WHERE id = :id");
    $stmt->execute([
        'nom' => $_POST['nom'],
        'statut' => $_POST['statut'],
        'id' => $_POST['id']
    ]);
    
    header('Location: ../../index.php?message=updated');
    exit;
}
?>
