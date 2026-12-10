CREATE DATABASE IF NOT EXISTS `bibliotheque_db` 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `bibliotheque_db`;

CREATE TABLE IF NOT EXISTS `livres` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `titre` VARCHAR(255) NOT NULL,
    `auteur` VARCHAR(255) NOT NULL,
    `annee_publication` INT NOT NULL,
    `categorie` VARCHAR(50) NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Données initiales de démonstration
INSERT INTO `livres` (`titre`, `auteur`, `annee_publication`, `categorie`, `image`) VALUES
('L\'Étranger', 'Albert Camus', 1942, 'Roman', 'couverture1.jpg'),
('Une si longue lettre', 'Mariama Bâ', 1979, 'Roman', 'couverture2.jpg'),
('Clean Code', 'Robert C. Martin', 2008, 'Informatique', 'couverture3.jpg');