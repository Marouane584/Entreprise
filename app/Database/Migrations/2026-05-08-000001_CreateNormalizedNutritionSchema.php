<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNormalizedNutritionSchema extends Migration
{
    public function up()
    {
        $this->db->query(<<<SQL
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nom` VARCHAR(100) NOT NULL,
    `prenom` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    `porte_monnaie` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );

        $this->db->query(<<<SQL
CREATE TABLE IF NOT EXISTS `regimes` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nom` VARCHAR(120) NOT NULL,
    `description` TEXT NULL,
    `viande_pourcent` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `poisson_pourcent` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `volaille_pourcent` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );

        $this->db->query(<<<SQL
CREATE TABLE IF NOT EXISTS `regime_durees_prix` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `regime_id` INT UNSIGNED NOT NULL,
    `duree_jours` INT UNSIGNED NOT NULL,
    `prix` DECIMAL(10,2) NOT NULL,
    `variation_poids` DECIMAL(6,2) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `regime_durees_prix_regime_id_index` (`regime_id`),
    CONSTRAINT `regime_durees_prix_regime_id_foreign`
        FOREIGN KEY (`regime_id`) REFERENCES `regimes` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );

        $this->db->query(<<<SQL
CREATE TABLE IF NOT EXISTS `activites_sportives` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nom` VARCHAR(120) NOT NULL,
    `description` TEXT NULL,
    `calories_estimees` INT UNSIGNED NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );

        $this->db->query(<<<SQL
CREATE TABLE IF NOT EXISTS `codes_porte_monnaie` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(50) NOT NULL,
    `valeur` DECIMAL(10,2) NOT NULL,
    `statut` ENUM('non_utilise', 'utilise') NOT NULL DEFAULT 'non_utilise',
    `utilise_par` INT UNSIGNED NULL,
    `date_utilisation` DATETIME NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `codes_porte_monnaie_code_unique` (`code`),
    KEY `codes_porte_monnaie_utilise_par_index` (`utilise_par`),
    CONSTRAINT `codes_porte_monnaie_utilise_par_foreign`
        FOREIGN KEY (`utilise_par`) REFERENCES `users` (`id`)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );

        $this->db->query(<<<SQL
CREATE TABLE IF NOT EXISTS `parametres` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `cle` VARCHAR(100) NOT NULL,
    `valeur` VARCHAR(255) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `parametres_cle_unique` (`cle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL
        );
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS `codes_porte_monnaie`;');
        $this->db->query('DROP TABLE IF EXISTS `regime_durees_prix`;');
        $this->db->query('DROP TABLE IF EXISTS `parametres`;');
        $this->db->query('DROP TABLE IF EXISTS `activites_sportives`;');
        $this->db->query('DROP TABLE IF EXISTS `regimes`;');
        $this->db->query('DROP TABLE IF EXISTS `users`;');
    }
}