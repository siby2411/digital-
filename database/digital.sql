-- Structure de la base de données Digital Pilot
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_entreprise VARCHAR(255) NOT NULL,
    contact_nom VARCHAR(255),
    email VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS campagnes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    nom VARCHAR(255) NOT NULL,
    objectif VARCHAR(100),
    budget DECIMAL(15,2) DEFAULT 0,
    budget_consomme DECIMAL(15,2) DEFAULT 0,
    score_criblage INT DEFAULT 0,
    statut ENUM('brouillon', 'en_cours', 'terminee', 'annulee') DEFAULT 'brouillon',
    date_debut DATETIME,
    date_fin DATETIME,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS canaux (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    couleur VARCHAR(7) DEFAULT '#6C5CE7'
);

CREATE TABLE IF NOT EXISTS campagne_canaux (
    campagne_id INT,
    canal_id INT,
    PRIMARY KEY (campagne_id, canal_id),
    FOREIGN KEY (campagne_id) REFERENCES campagnes(id) ON DELETE CASCADE,
    FOREIGN KEY (canal_id) REFERENCES canaux(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS planning_actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campagne_id INT,
    canal_id INT,
    titre VARCHAR(255),
    date_debut DATETIME,
    statut ENUM('prevu', 'en_cours', 'termine') DEFAULT 'prevu',
    FOREIGN KEY (campagne_id) REFERENCES campagnes(id) ON DELETE CASCADE,
    FOREIGN KEY (canal_id) REFERENCES canaux(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS statistiques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campagne_id INT,
    impressions INT DEFAULT 0,
    clics INT DEFAULT 0,
    conversions INT DEFAULT 0,
    date_releve DATE,
    FOREIGN KEY (campagne_id) REFERENCES campagnes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin', 'community_manager', 'analyste') DEFAULT 'analyste'
);

SET FOREIGN_KEY_CHECKS = 1;
