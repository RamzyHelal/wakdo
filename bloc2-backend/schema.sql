-- BDD wakdo_combos (MySQL 8)
CREATE DATABASE IF NOT EXISTS wakdo_combos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wakdo_combos;

CREATE TABLE IF NOT EXISTS membre_equipage (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom_login   VARCHAR(60) NOT NULL UNIQUE,
    secret_hash VARCHAR(255) NOT NULL,
    poste       ENUM('admin','preparation','accueil') NOT NULL,
    cree_le     DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS plat (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    intitule    VARCHAR(120) NOT NULL,
    famille     VARCHAR(40) NOT NULL,
    prix        DECIMAL(5,2) NOT NULL,
    image       VARCHAR(255),
    en_carte    TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS combo (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(120) NOT NULL,
    burger_id    INT NOT NULL,
    accomp_id    INT NOT NULL,
    boisson_id   INT NOT NULL,
    sauce_id     INT,
    prix         DECIMAL(5,2) NOT NULL,
    FOREIGN KEY (burger_id)  REFERENCES plat(id),
    FOREIGN KEY (accomp_id)  REFERENCES plat(id),
    FOREIGN KEY (boisson_id) REFERENCES plat(id),
    FOREIGN KEY (sauce_id)   REFERENCES plat(id)
);

CREATE TABLE IF NOT EXISTS bon (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    num_client      INT NOT NULL,
    mode            ENUM('sur_place','emporter') NOT NULL,
    montant         DECIMAL(6,2) NOT NULL,
    etat            ENUM('nouveau','en_cours','prete','remise') DEFAULT 'nouveau',
    horodatage      DATETIME DEFAULT CURRENT_TIMESTAMP,
    livre_le        DATETIME
);

CREATE TABLE IF NOT EXISTS bon_ligne (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    bon_id          INT NOT NULL,
    designation     VARCHAR(255) NOT NULL,
    prix_unit       DECIMAL(5,2) NOT NULL,
    qte             INT DEFAULT 1,
    FOREIGN KEY (bon_id) REFERENCES bon(id) ON DELETE CASCADE
);

-- comptes de demo (mdp = wakdo2026)
INSERT INTO membre_equipage (nom_login, secret_hash, poste) VALUES
    ('admin',       '$2y$10$9Ruo.Wbwu/DmD3ur6W5yBeU1gOCUBAGyxAbYT7O7ZOFYZLh7Mizvu', 'admin'),
    ('preparation', '$2y$10$9Ruo.Wbwu/DmD3ur6W5yBeU1gOCUBAGyxAbYT7O7ZOFYZLh7Mizvu', 'preparation'),
    ('accueil',     '$2y$10$9Ruo.Wbwu/DmD3ur6W5yBeU1gOCUBAGyxAbYT7O7ZOFYZLh7Mizvu', 'accueil');

INSERT INTO plat (intitule, famille, prix, image) VALUES
    ('Le 280',          'burger',          6.80, 'assets/burgers/280.png'),
    ('Big Tasty',       'burger',          8.60, 'assets/burgers/BIG_TASTY_1_VIANDE.png'),
    ('Moyenne Frite',   'accompagnement',  2.75, 'assets/frites/MOYENNE_FRITE.png'),
    ('Coca Cola',       'boisson',         1.90, 'assets/boissons/coca-cola.png'),
    ('Classic Barbecue','sauce',           0.70, 'assets/sauces/classic-barbecue.png');
