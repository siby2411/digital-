<?php
require_once '../../config/database.php';
header('Content-Type: application/json');
$sql = "SELECT pa.id, pa.titre AS title, pa.date_debut AS start, ca.couleur AS backgroundColor FROM planning_actions pa LEFT JOIN canaux ca ON pa.canal_id = ca.id";
$stmt = $pdo->query($sql);
echo json_encode($stmt->fetchAll());
