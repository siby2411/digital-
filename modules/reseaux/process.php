<?php
require_once '../../includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO reseaux (nom, url) VALUES (?, ?)");
    $stmt->execute([$_POST['nom'], $_POST['url']]);
    header('Location: index.php');
}
?>
