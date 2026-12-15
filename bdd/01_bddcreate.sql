-- =====================================================================
-- ATTENTION : a lancer UNE SEULE FOIS, a l'installation.
-- Ce script SUPPRIME la base bdd_unreal_games_groupe4 (DROP DATABASE)
-- puis la recree : toutes les donnees existantes sont PERDUES.
-- Pour securiser la base ensuite, lancer 02_bdd_unreal_games_secure.sql
-- (celui-la peut etre relance sans risque).
-- =====================================================================
DROP DATABASE IF EXISTS bdd_unreal_games_groupe4;
CREATE DATABASE bdd_unreal_games_groupe4
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
USE bdd_unreal_games_groupe4;

-- ---------------------------------------------------------------------
-- 2) CREATION DES TABLES (noms en snake_case)
-- ---------------------------------------------------------------------

-- Table des participants
CREATE TABLE participants (
    id_participant  INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(50)  NOT NULL,
    prenom          VARCHAR(50)  NOT NULL,
    sexe            ENUM('M','F') NOT NULL,
    date_naissance  DATE         NOT NULL,
    telephone       VARCHAR(14)  NOT NULL,
    ville           VARCHAR(80)  NOT NULL,
    mail            VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Table des jeux de rôle
CREATE TABLE jeux_roles (
    id_jeu     INT AUTO_INCREMENT PRIMARY KEY,
    nom_jeu    VARCHAR(100) NOT NULL,
    theme_jeu  VARCHAR(50)  NOT NULL,
    description TEXT
) ENGINE=InnoDB;

-- Table d'association : un participant peut s'inscrire à plusieurs jeux
-- La clé primaire est composée des deux clés étrangères (évite les doublons)
CREATE TABLE jouer (
    id_participant INT NOT NULL,
    id_jeu         INT NOT NULL,
    PRIMARY KEY (id_participant, id_jeu),
    CONSTRAINT fk_jouer_participant FOREIGN KEY (id_participant)
        REFERENCES participants(id_participant)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_jouer_jeu FOREIGN KEY (id_jeu)
        REFERENCES jeux_roles(id_jeu)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Table des organisateurs (authentification)
-- mot_de_passe : 255 caractères car on y stocke un HASH (password_hash), jamais le mot de passe en clair
CREATE TABLE utilisateurs (
    id_user      INT AUTO_INCREMENT PRIMARY KEY,
    login        VARCHAR(50)  NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role         VARCHAR(20)  NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3) JEU D'ESSAI (Annexe 2)
-- ---------------------------------------------------------------------

-- 14 jeux de rôle (les thèmes et descriptions sont indicatifs, à ajuster si besoin)
INSERT INTO jeux_roles (nom_jeu, theme_jeu, description) VALUES
('Château Falkenstein', 'Steampunk', 'Jeu de rôle dans une Europe victorienne alternative mêlant magie, féerie et machines à vapeur.'),
('L''Appel de Cthulhu', 'Horreur', 'Enquêtes dans les années 1920 face aux horreurs cosmiques de H.P. Lovecraft.'),
('Tenebrae', 'Fantasy sombre', 'Jeu médiéval-fantastique sombre où les personnages affrontent le Mal et leurs propres démons.'),
('Deadlands', 'Western fantastique', 'Far West où les morts se relèvent, entre pistoleros, shamans et savants fous.'),
('WarsaW', 'Uchronie', 'Jeu se déroulant dans une Varsovie alternative et tourmentée.'),
('Terra Incognita : Voyages aux pays de nulle part', 'Fantasy', 'Exploration de contrées inconnues et merveilleuses.'),
('Cold City', 'Guerre froide', 'Berlin d''après-guerre, entre espionnage, tensions politiques et phénomènes étranges.'),
('La Brigade Chimérique (Éditions Sans Détour)', 'Super-héros', 'Super-héros européens du début du XXe siècle, dans un univers rétrofuturiste.'),
('Keltia', 'Fantasy celtique', 'Aventures inspirées des légendes et de la culture celtiques.'),
('Qin', 'Wuxia', 'Jeu d''arts martiaux et de légendes dans la Chine antique des Royaumes combattants.'),
('Aventures dans le Monde Intérieur', 'Fantastique', 'Voyage dans un monde imaginaire à explorer.'),
('Yggdrasill', 'Mythologie nordique', 'Jeu inspiré des mythes vikings et de l''arbre-monde Yggdrasill.'),
('Les Lames du Cardinal', 'Cape et épée', 'Intrigues et duels dans la France du XVIIe siècle, au service du Cardinal.'),
('Magic', 'Fantasy', 'Jeu de rôle dans l''univers fantasy de Magic : plans, mages et créatures.');

-- 11 participants (dates converties au format AAAA-MM-JJ attendu par MySQL)
INSERT INTO participants (nom, prenom, sexe, date_naissance, telephone, ville, mail) VALUES
('AGUINET',   'Maxence',  'M', '2005-07-26', '02 31 45 34 61', 'Caen',       'aguinem@gmail.com'),
('AVEL',      'Joyce',    'F', '2005-12-08', '03 12 42 36 54', 'Strasbourg', 'avelj@gmail.com'),
('BARBATIR',  'Tristan',  'M', '2005-03-06', '05 25 34 12 45', 'Bordeaux',   'barbatirt@gmail.com'),
('BATRIL',    'Nicolas',  'M', '2005-03-03', '02 33 12 09 11', 'Saint-Lô',   'batriln@gmail.com'),
('BENEAU',    'Fatima',   'F', '2005-01-15', '02 33 45 29 95', 'Coutances',  'beneauf@gmail.com'),
('BREAVOINE', 'Maxime',   'M', '2005-04-07', '02 33 74 12 34', 'Cherbourg',  'breavoinem@gmail.com'),
('BURELI',    'Martine',  'F', '2005-11-05', '02 31 31 23 22', 'Caen',       'burelim@gmail.com'),
('CHOUREAU',  'Kevin',    'M', '2005-12-24', '05 38 12 56 23', 'Toulouse',   'choureauk@gmail.com'),
('COMTE',     'Esteban',  'M', '2004-05-27', '05 47 26 12 58', 'Poitiers',   'comtee@gmail.com'),
('DUGRET',    'Marilyne', 'F', '2004-03-04', '01 25 36 45 33', 'Paris',      'dugretm@gmail.com'),
('ENALLIER',  'Mustapha', 'M', '2004-05-01', '01 78 56 48 95', 'Paris',      'enallierm@gmail.com');

-- Quelques inscriptions de test (id_participant, id_jeu)
INSERT INTO jouer (id_participant, id_jeu) VALUES
(1, 2), (1, 4),
(2, 1),
(3, 2), (3, 10),
(4, 7),
(5, 13), (5, 1),
(6, 4),
(7, 14),
(8, 2),
(9, 12), (9, 10),
(10, 8),
(11, 3)