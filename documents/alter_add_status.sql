-- =========================
-- Ajout de la colonne statut à la table users
-- =========================
ALTER TABLE users ADD COLUMN statut ENUM('actif', 'en_attente', 'refusé') DEFAULT 'actif';

-- Définir tous les vendeurs existants comme "en_attente" pour les examiner
UPDATE users SET statut = 'en_attente' WHERE role = 'vendeur';
