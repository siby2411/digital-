<?php
require_once '../../includes/db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Suppression logique : mise à jour du statut au lieu de DELETE
    $stmt = $pdo->prepare("UPDATE campagnes SET statut = 'annulee' WHERE id = :id");
    $stmt->execute(['id' => $id]);
    
    header('Location: ../../index.php?message=archive');
    exit;
} else {
    header('Location: ../../index.php?error=invalid_id');
    exit;
}
?>
