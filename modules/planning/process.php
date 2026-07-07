<?php
require_once '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO planning (titre, date_rendezvous) VALUES (?, ?)");
        $stmt->execute([$_POST['title'], $_POST['date']]);
        header('Location: index.php?success=1');
        exit;
    } catch (PDOException $e) {
        die("Erreur base de données : " . $e->getMessage());
    }
}
?>
