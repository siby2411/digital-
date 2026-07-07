# Digital Pilot — Application de pilotage de la communication digitale

Application Client-Serveur en **PHP natif** (procédural, sans framework MVC) connectée à **MariaDB/MySQL**, conçue pour piloter la communication digitale d'une société : campagnes multicanal, criblage/scoring de ciblage, planning éditorial avancé (calendrier interactif), canaux de diffusion, clients et statistiques.

## Arborescence

```
digital/
├── config/
│   └── database.php          # Connexion PDO centralisée + constantes
├── database/
│   └── digital.sql            # Schéma complet + données de démonstration
├── includes/
│   ├── header.php             # <head>, topbar
│   ├── sidebar.php             # Navigation latérale
│   ├── footer.php             # Scripts JS + fermeture HTML
│   └── functions.php          # Helpers (formatage, badges, scoring...)
├── assets/
│   ├── css/style.css          # Identité visuelle (design system "signal")
│   ├── js/
│   └── img/
├── modules/
│   ├── campagnes/             # CRUD campagnes + grille de criblage
│   │   ├── index.php
│   │   ├── create.php
│   │   ├── edit.php
│   │   ├── view.php
│   │   └── delete.php
│   ├── planning/               # Planning avancé (FullCalendar + API JSON)
│   │   ├── index.php
│   │   └── api.php
│   ├── reseaux/                # Réseaux & canaux de diffusion
│   │   └── index.php
│   ├── clients/                 # Portefeuille annonceurs
│   │   └── index.php
│   └── statistiques/            # KPIs de performance
│       └── index.php
├── auth/                        # (réservé pour authentification)
├── uploads/                     # (réservé pour logos/médias)
└── index.php                    # Dashboard principal
```

## Installation

```bash
# 1. Copier le projet dans le dossier web (ex. Apache/Nginx)
cp -r digital /var/www/html/

# 2. Créer la base et importer le schéma
service mariadb restart
mysql -u root < digital/database/digital.sql

# 3. Configurer les identifiants si nécessaire
# → digital/config/database.php (DB_HOST, DB_USER, DB_PASS)

# 4. Lancer un serveur de test (ou configurer Apache/Nginx)
cd digital
php -S 0.0.0.0:8080
```

Puis ouvrir : `http://localhost:8080/index.php`

## Modules livrés

- **Tableau de bord** : KPIs globaux (campagnes actives, budget engagé, actions du jour, score de criblage moyen), cards d'accès aux modules, top campagnes par pertinence, prochaines actions.
- **Campagnes** : liste filtrable par statut, fiche détaillée, création avec **grille de criblage dynamique** (critères pondérés ajoutés en JS, score calculé en temps réel côté client puis recalculé et persisté côté serveur), édition, suppression, association multicanal.
- **Planning avancé** : calendrier interactif (FullCalendar) — création par sélection de plage, glisser-déposer pour replanifier, redimensionnement pour ajuster la durée, modal d'édition complet (type d'action, canal, priorité, statut, récurrence), API JSON dédiée (`modules/planning/api.php`).
- **Réseaux & canaux** : gestion des canaux de diffusion (réseaux sociaux, email, ads...), activation/désactivation.
- **Clients** : portefeuille d'annonceurs, budgets, contacts.
- **Statistiques** : KPIs agrégés (impressions, clics, CTR, conversions) par campagne.

## Notes techniques

- Aucune dépendance Composer : PDO natif, requêtes préparées partout (protection injection SQL).
- Frontend : Bootstrap 5.3 + Bootstrap Icons + FullCalendar 6, chargés via CDN.
- Design system personnalisé (`assets/css/style.css`) : palette encre/violet/corail, logo "signal" animé, cards modules, jauges de score circulaires.
- Le score de criblage est stocké dans `campagnes.score_criblage` et recalculé à partir de la table `criteres_criblage` (poids % par critère × validation booléenne).
- Structure volontairement simple (pas de routeur, pas de Controllers) : chaque fichier PHP dans `modules/` est une page autonome, conformément à la demande.

## Comptes de démonstration (mot de passe haché en SHA2, à remplacer par password_hash() en production)

| Email | Rôle |
|---|---|
| aminata.diop@digital.sn | admin |
| moussa.fall@digital.sn | community_manager |
| fatou.ndiaye@digital.sn | analyste |
