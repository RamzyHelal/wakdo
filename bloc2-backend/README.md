# Bloc 2 - Back-office

PHP from scratch en POO + MySQL. Architecture en classes simples.

## Classes (dans `classes/`)

- `Cnx` : connexion PDO (singleton)
- `Plat` : catalogue des produits
- `Bon` : les commandes + lignes + transitions d'état
- `MembreEquipage` : comptes équipiers (admin / preparation / accueil)

Chaque classe a ses propres méthodes statiques de lecture (`toutes`, `chercher`,
`parFamille`, etc.) et une méthode `enr()` pour insert/update.

## Schéma BDD

- `membre_equipage` : nom_login, secret_hash (bcrypt), poste
- `plat` : intitule, famille, prix, image, en_carte
- `combo` : nom, burger_id, accomp_id, boisson_id, sauce_id, prix
- `bon` : num_client, mode (sur_place/emporter), montant, etat (nouveau → en_cours → prete → remise), horodatage, livre_le
- `bon_ligne` : designation, prix_unit, qte (FK vers bon)

## Pages (dans `pages/`)

- `login.php`, `quitter.php` : auth
- `accueil-staff.php` : tableau de bord (selon le poste)
- `plats.php` (admin) : CRUD du catalogue
- `combos.php` (admin) : liste des combos
- `equipage.php` (admin) : gestion des membres
- `preparation.php` (admin + preparation) : file des bons à préparer
- `remise.php` (admin + accueil) : remise des bons prêts

## API (dans `api/`)

- `GET /api/plats.php` (`?famille=burger` optionnel) : catalogue JSON
- `POST /api/commande.php` : reçoit un bon depuis la borne

## Lancer

```bash
mysql -u root -p < schema.sql
cd bloc2-backend && php -S 0.0.0.0:8000
```

Comptes (mdp `wakdo2026`) : admin, preparation, accueil.
