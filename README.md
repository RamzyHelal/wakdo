# Wakdo Combos (Ramzi)

Projet RNCP 37805. Borne de commande Wakdo + back-office staff.

## Les blocs

- `bloc1-frontend/` : la borne (HTML / CSS / JS vanilla)
- `bloc2-backend/` : back-office en PHP POO + MySQL
- `bloc5-devops/` : conteneurs Docker + CI

## Idée du projet

Borne de commande classique avec en plus la notion de **combo** : un menu composé
qu'un admin peut définir en back-office (burger + accompagnement + boisson + sauce,
prix fixe). Les clients commandent depuis la borne, le ticket part en cuisine.

## Pour lancer en local (sans Docker)

1. Importer `bloc2-backend/schema.sql` dans MySQL.
2. Vérifier les identifiants dans `bloc2-backend/classes/Cnx.php` (ou exporter
   les variables d'env DB_HOST, DB_NAME, DB_USER, DB_PASS).
3. Lancer un serveur PHP depuis `bloc2-backend/` :
   `php -S localhost:8000`
4. Ouvrir `bloc1-frontend/index.html` pour le front.

Avec Docker : voir `bloc5-devops/README.md`.

## Comptes de démo (mdp `wakdo2026`)

- admin
- preparation
- accueil
