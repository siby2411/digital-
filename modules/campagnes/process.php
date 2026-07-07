<?php
require_once '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Récupération des données avec valeurs par défaut pour les champs NOT NULL
        $nom          = $_POST['nom'] ?? 'Nouvelle Campagne';
        $client_id    = $_POST['client_id'] ?? 1;
        $objectif     = $_POST['objectif'] ?? 'notoriete';
        $budget       = $_POST['budget'] ?? 0.00;
        $date_debut   = $_POST['date_debut'] ?? date('Y-m-d');
        $date_fin     = $_POST['date_fin'] ?? date('Y-m-d', strtotime('+30 days'));
        $statut       = $_POST['statut'] ?? 'brouillon';
        $priorite     = $_POST['priorite'] ?? 'normale';
        $description  = $_POST['description'] ?? '';

        // Préparation de la requête avec tous les champs requis
        $sql = "INSERT INTO campagnes (
                    nom, client_id, objectif, budget, date_debut, date_fin, statut, priorite, description
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $nom, 
            $client_id, 
            $objectif, 
            $budget, 
            $date_debut, 
            $date_fin, 
            $statut, 
            $priorite, 
            $description
        ]);

        // Redirection après succès
        header('Location: index.php?success=1');
        exit;

    } catch (PDOException $e) {
        // En cas d'erreur SQL, on affiche le message pour debug
        die("Erreur lors de l'enregistrement : " . $e->getMessage());
    }
} else {
    header('Location: create.php');
    exit;
}
?>
