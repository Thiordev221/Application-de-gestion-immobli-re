-- Database schema for the real-estate management app
-- Generated from PHP sources in the project (proprietaires, proprietes, locataires, contrats, user)

CREATE DATABASE IF NOT EXISTS `dbimmobilier` CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci;
USE `dbimmobilier`;

-- Users table (authentication)
CREATE TABLE IF NOT EXISTS `user` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_username` (`username`),
  UNIQUE KEY `uniq_user_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Proprietaires (owners)
CREATE TABLE IF NOT EXISTS `proprietaires` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL,
  `prenom` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `telephone` VARCHAR(50) DEFAULT NULL,
  `adresse` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_proprietaires_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Locataires (tenants)
CREATE TABLE IF NOT EXISTS `locataires` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL,
  `prenom` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `telephone` VARCHAR(50) DEFAULT NULL,
  `profession` VARCHAR(150) DEFAULT NULL,
  `salaire` DECIMAL(12,2) DEFAULT NULL,
  `date_naissance` DATE DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_locataires_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Proprietes (properties)
CREATE TABLE IF NOT EXISTS `proprietes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` VARCHAR(255) NOT NULL,
  `adresse` VARCHAR(255) NOT NULL,
  `type_propriete` VARCHAR(100) DEFAULT NULL,
  `superficie` VARCHAR(100) DEFAULT NULL,
  `nb_pieces` INT DEFAULT NULL,
  `prix_mensuel` DECIMAL(12,2) DEFAULT NULL,
  `proprietaire_id` INT UNSIGNED DEFAULT NULL,
  `statut` VARCHAR(50) DEFAULT NULL,
  `date_creation` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_proprietes_proprietaire` (`proprietaire_id`),
  CONSTRAINT `fk_proprietes_proprietaire` FOREIGN KEY (`proprietaire_id`) REFERENCES `proprietaires` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Contrats (rental contracts)
CREATE TABLE IF NOT EXISTS `contrats` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `propriete_id` INT UNSIGNED NOT NULL,
  `locataire_id` INT UNSIGNED NOT NULL,
  `date_debut` DATE NOT NULL,
  `date_fin` DATE NOT NULL,
  `loyer_mensuel` DECIMAL(12,2) DEFAULT NULL,
  `depot_garantie` DECIMAL(12,2) DEFAULT NULL,
  `statut` VARCHAR(50) DEFAULT 'actif',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_contrats_propriete` (`propriete_id`),
  KEY `idx_contrats_locataire` (`locataire_id`),
  CONSTRAINT `fk_contrats_propriete` FOREIGN KEY (`propriete_id`) REFERENCES `proprietes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_contrats_locataire` FOREIGN KEY (`locataire_id`) REFERENCES `locataires` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Example admin user (change password_hash before use)
-- INSERT INTO `user` (`username`, `email`, `password_hash`) VALUES ('admin', 'admin@example.com', 'replace_with_hashed_password');

-- End of schema
