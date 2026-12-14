-- =====================================================================
-- UnReal Games - Groupe 4
-- Script SECURISE et REEXECUTABLE (aucune donnee n'est supprimee).
--
-- Difference avec le script d'origine :
--   * pas de DROP DATABASE : la base et les tables sont creees seulement
--     si elles n'existent pas ;
--   * si les tables existent deja (script d'origine), elles sont securisees
--     sur place (contraintes CHECK, role limite) sans perdre les donnees ;
--   * le jeu d'essai n'est insere que si les 3 tables sont vides ;
--   * le compte applicatif est cree s'il n'existe pas, ses droits sont
--     toujours remis au bon niveau, son mot de passe n'est PAS modifie.
--
-- A executer avec un compte administrateur (jamais par l'application).
-- L'application se connecte UNIQUEMENT avec user_unreal_g4.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS bdd_unreal_games_groupe4
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
USE bdd_unreal_games_groupe4;

-- ---------------------------------------------------------------------
-- 1) TABLES (creees seulement si elles n'existent pas)
-- Les contraintes CHECK sont appliquees a partir de MySQL 8.0.16
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS participants (
    id_participant  INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(50)  NOT NULL,
    prenom          VARCHAR(50)  NOT NULL,
    sexe            ENUM('M','F') NOT NULL,
    date_naissance  DATE         NOT NULL,
    telephone       VARCHAR(14)  NOT NULL,
    ville           VARCHAR(80)  NOT NULL,
    mail            VARCHAR(100) NOT NULL UNIQUE,
    CONSTRAINT chk_nom       CHECK (TRIM(nom) <> ''),
    CONSTRAINT chk_prenom    CHECK (TRIM(prenom) <> ''),
    CONSTRAINT chk_ville     CHECK (TRIM(ville) <> ''),
    CONSTRAINT chk_naissance CHECK (date_naissance > '1900-01-01'),
    -- Format attendu : 02 31 45 34 61
    CONSTRAINT chk_telephone CHECK (telephone REGEXP '^[0-9]{2}( [0-9]{2}){4}$'),
    CONSTRAINT chk_mail      CHECK (mail LIKE '_%@_%._%')
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jeux_roles (
    id_jeu      INT AUTO_INCREMENT PRIMARY KEY,
    nom_jeu     VARCHAR(100) NOT NULL,
    theme_jeu   VARCHAR(50)  NOT NULL,
    description TEXT
) ENGINE=InnoDB;

-- Association : un participant peut s'inscrire a plusieurs jeux
CREATE TABLE IF NOT EXISTS jouer (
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

-- Organisateurs : mot_de_passe = HASH (password_hash), jamais en clair
-- role : liste fermee, le role par defaut n'est pas 'admin'
CREATE TABLE IF NOT EXISTS utilisateurs (
    id_user      INT AUTO_INCREMENT PRIMARY KEY,
    login        VARCHAR(50)  NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role         ENUM('admin','organisateur') NOT NULL DEFAULT 'organisateur'
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2) MISE EN SECURITE DES TABLES DEJA EXISTANTES + JEU D'ESSAI
-- Procedure temporaire, supprimee juste apres l'appel.
-- (Si les donnees existantes ne respectent pas les CHECK, MySQL
--  affichera une erreur : corriger les donnees puis relancer.)
-- ---------------------------------------------------------------------

DELIMITER //

DROP PROCEDURE IF EXISTS tmp_securiser_et_remplir //

CREATE PROCEDURE tmp_securiser_et_remplir()
BEGIN
    DECLARE v_vide BOOLEAN;

    -- a) CHECK sur participants si absents (table creee par l'ancien script)
    IF NOT EXISTS (SELECT 1 FROM information_schema.TABLE_CONSTRAINTS
                   WHERE CONSTRAINT_SCHEMA = DATABASE()
                     AND TABLE_NAME = 'participants'
                     AND CONSTRAINT_NAME = 'chk_mail') THEN
        ALTER TABLE participants
            ADD CONSTRAINT chk_nom       CHECK (TRIM(nom) <> ''),
            ADD CONSTRAINT chk_prenom    CHECK (TRIM(prenom) <> ''),
            ADD CONSTRAINT chk_ville     CHECK (TRIM(ville) <> ''),
            ADD CONSTRAINT chk_naissance CHECK (date_naissance > '1900-01-01'),
            ADD CONSTRAINT chk_telephone CHECK (telephone REGEXP '^[0-9]{2}( [0-9]{2}){4}$'),
            ADD CONSTRAINT chk_mail      CHECK (mail LIKE '_%@_%._%');
    END IF;

    -- b) role limite a une liste fermee si ce n'est pas deja un ENUM
    IF (SELECT DATA_TYPE FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'utilisateurs'
          AND COLUMN_NAME = 'role') <> 'enum' THEN
        ALTER TABLE utilisateurs
            MODIFY role ENUM('admin','organisateur') NOT NULL DEFAULT 'organisateur';
    END IF;

    -- c) jeu d'essai : seulement si les 3 tables sont vides
    SET v_vide = (SELECT COUNT(*) FROM participants)
               + (SELECT COUNT(*) FROM jeux_roles)
               + (SELECT COUNT(*) FROM jouer) = 0;

    IF v_vide THEN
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
        (11, 3);
    END IF;
END //

DELIMITER ;

CALL tmp_securiser_et_remplir();
DROP PROCEDURE tmp_securiser_et_remplir;

-- ---------------------------------------------------------------------
-- 3) SECURITE : compte applicatif au moindre privilege
-- ---------------------------------------------------------------------

-- Supprime l'eventuel compte ouvert a toutes les machines ('%')
DROP USER IF EXISTS 'user_unreal_g4'@'%';

-- Cree le compte seulement s'il n'existe pas (mot de passe existant conserve).
-- Remplacer le mot de passe AVANT la premiere execution, et ne jamais
-- pousser le vrai mot de passe sur GitHub.
CREATE USER IF NOT EXISTS 'user_unreal_g4'@'localhost'
    IDENTIFIED BY 'CHANGE_MOI_avant_execution!';

-- Repart de zero : retire tous les droits (globaux, base, tables) puis redonne
-- uniquement ceux qui sont necessaires
REVOKE ALL PRIVILEGES, GRANT OPTION FROM 'user_unreal_g4'@'localhost';

-- Droits table par table : rien de global, pas de DROP / ALTER / CREATE / GRANT
GRANT SELECT, INSERT, UPDATE, DELETE ON bdd_unreal_games_groupe4.participants TO 'user_unreal_g4'@'localhost';
GRANT SELECT, INSERT, DELETE         ON bdd_unreal_games_groupe4.jouer        TO 'user_unreal_g4'@'localhost';
GRANT SELECT, INSERT, UPDATE         ON bdd_unreal_games_groupe4.jeux_roles   TO 'user_unreal_g4'@'localhost';
GRANT SELECT, INSERT, UPDATE         ON bdd_unreal_games_groupe4.utilisateurs TO 'user_unreal_g4'@'localhost';

-- Verification
SHOW GRANTS FOR 'user_unreal_g4'@'localhost';

-- Pour changer le mot de passe plus tard (sans relancer tout le script) :
--   ALTER USER 'user_unreal_g4'@'localhost' IDENTIFIED BY 'NouveauMotDePasse';
--
-- Creer un organisateur (hash genere par PHP) :
--   php -r "echo password_hash('MotDePasseChoisi', PASSWORD_DEFAULT);"
--   INSERT INTO utilisateurs (login, mot_de_passe, role)
--   VALUES ('admin', 'COLLER_LE_HASH_ICI', 'admin');
