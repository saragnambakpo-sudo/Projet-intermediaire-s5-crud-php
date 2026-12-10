-- sql/schema.sql
-- 1) Base de données
CREATE DATABASE IF NOT EXISTS crud_app
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
USE crud_app;
-- 2) Table users : pour login/logout
-- email unique + password_hash (hash sécurisé)
CREATE TABLE IF NOT EXISTS users (
id INT AUTO_INCREMENT PRIMARY KEY,
email VARCHAR(150) NOT NULL UNIQUE,
password_hash VARCHAR(255) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- 3) Table articles : ressource CRUD
CREATE TABLE IF NOT EXISTS articles (
id INT AUTO_INCREMENT PRIMARY KEY,
titre VARCHAR(120) NOT NULL,
contenu TEXT NOT NULL,
image_path VARCHAR(255) NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP NULL DEFAULT NULL
);