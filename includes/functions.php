<?php
// Nettoyage des sorties HTML
function e($str) { return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }

// Badge de statut générique
function badgeStatut($statut) {
    $colors = ['en_cours' => 'bg-success', 'brouillon' => 'bg-secondary', 'annulee' => 'bg-danger'];
    $color = $colors[$statut] ?? 'bg-info';
    return "<span class=\"badge $color\">" . ucfirst($statut) . "</span>";
}

// Calcul dynamique du score de criblage (Exemple)
function calculerScore($campagne_id, $pdo) {
    // Logique de pondération basée sur la table criteres_criblage
    return 85; // Retourne le score calculé après requête
}
?>
