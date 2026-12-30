-- Base de données d'ELG Peinture. À importer une seule fois.

CREATE DATABASE IF NOT EXISTS elg_peinture CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE elg_peinture;

CREATE TABLE IF NOT EXISTS demandes_devis (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  travaux       VARCHAR(50)   NOT NULL,
  commune       VARCHAR(100)  NOT NULL,
  surface       VARCHAR(100)  NULL,
  description   TEXT          NOT NULL,
  nom           VARCHAR(100)  NOT NULL,
  telephone     VARCHAR(25)   NOT NULL,
  email         VARCHAR(200)  NOT NULL,
  statut        ENUM('nouvelle', 'en_cours', 'devis_envoye', 'acceptee', 'refusee') NOT NULL DEFAULT 'nouvelle',
  email_envoye  TINYINT(1)    NOT NULL DEFAULT 0,
  empreinte_ip  CHAR(64)      NOT NULL, -- limite les envois répétés sans garder l'adresse IP
  cree_le       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (empreinte_ip, cree_le),
  INDEX (statut, cree_le)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS photos_devis (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  demande_id   INT UNSIGNED  NOT NULL,
  fichier      VARCHAR(60)   NOT NULL,
  nom_origine  VARCHAR(150)  NOT NULL,
  FOREIGN KEY (demande_id) REFERENCES demandes_devis (id) ON DELETE CASCADE
) ENGINE = InnoDB;
