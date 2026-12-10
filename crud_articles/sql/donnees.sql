-- sql/donnees.sql
USE crud_app;
-- Utilisateur de test
-- Remarque : le hash peut varier d’une machine à l’autre, c’est normal.
INSERT INTO users (email, password_hash) VALUES
('admin@demo.tn', '$2y$10$e0NRxOQq3r8z0Zb5z5VgDeH4K2Zk7Bq1r0Yc5xkqvY3b6xJq9vYgS');
-- Articles de test
INSERT INTO articles (titre, contenu, image_path) VALUES
('Premier article', 'Contenu de démonstration.', NULL),
('Deuxième article', 'Un autre contenu.', NULL);