-- =========================
-- UTILISATEURS 
-- =========================
INSERT INTO users (nom, prenom, email, mdp, adresse, telephone, role, date) VALUES
('Martin',   'Sophie',  'sophie@gmail.com',     'client123',   '12 rue des Lilas, 75015 Paris',        '0612345678', 'client',  '2025-11-10'),
('Leroy',    'Bob',     'bob@eatime.fr',        'vendeur123',  '45 boulevard Saint-Michel, 75005 Paris','0645678901', 'vendeur', '2025-10-20'),
('Petit',    'Julien',  'julien@eatime.fr',     'livreur123',  '3 impasse des Roses, 33000 Bordeaux',  '0756789123', 'livreur', '2025-11-28'),
('Admin',    'Admin',   'admin@eatime.fr',      'admin123',    'Siège social Eatime - Paris',         NULL,         'admin',   '2025-01-01');


-- =========================
-- STYLES CULINAIRES CONTINENT 
-- =========================
INSERT INTO styles_culinaires_continent (nom) VALUES
('Africain'), -- 1
('Asiatique'), -- 2
('Européen'), -- 3
('Américain'), -- 4
('Végétarien'); -- 5


-- =========================
-- STYLES CULINAIRES PAYS 
-- =========================
INSERT INTO styles_culinaires_pays (nom, type) VALUES 
('Italien', 3),
('Grec',3),
('Japonais',2),
('Français',3),
('Indien',2),
('Thaïlandais',2),
('Mexicain',4),
('Espagnol',3),
('Chinois',2),
('Turc',2),
('Péruvien',4),
('Vietnamien',2),
('Coréen',2),
('Libanais',2),
('Marocain',1),
('Portugais',3),
('Indonésien',2),
('Argentin',4),
('Brésilien',4),
('Camerounais',1),
('Sénégalais',1),
('Ivoirien',1),
('Américain',4);



-- =========================
-- RESTAURANTS 
-- =========================
INSERT INTO restaurants (nom, adresse, styleContinent_id, stylePays_id, prix_moyen, description, image, date, latitude, longitude) VALUES
('Mama Africa',     '10 rue des Saveurs, Paris',   1, NULL,         15.00, 'Cuisine africaine traditionnelle',   'africa.jpg',     '2025-01-05', 48.8566, 2.3522),
('Tokyo Sushi',     '22 rue Sakura, Paris',        2, 3,            18.50, 'Sushis et plats japonais',           'sushi.jpg',      '2025-01-06', 48.8667, 2.3333),
('Burger House',    '5 avenue USA, Lyon',          4, 20,           13.00, 'Burgers maison',                     'burger.jpg',     '2025-01-06', 45.7578, 4.8320);




-- =========================
-- FAVORIS RESTAURANTS 
-- =========================
INSERT INTO favoris_restaurants (user_id, restaurant_id) VALUES
(1, 1),   -- Sophie → Mama Africa
(1, 2),   -- Sophie → Tokyo Sushi
(2, 3);   -- Bob   → Burger House


-- =========================
-- CATEGORIES 
-- =========================
INSERT INTO categories (nom, restaurant_id) VALUES
('Plats',     1),
('Desserts',  1),
('Sushis',    2),
('Burgers',   3);


-- =========================
-- NOURRITURES 
-- =========================
INSERT INTO nourritures (nom, styleContinent_id, stylePays_id, type, prix, description, image, restaurant_id) VALUES
('Poulet Yassa',     1, NULL,   'dejeuner', 12.50, 'Poulet mariné citron oignon',     'yassa.jpg',        1),
('Mafé',             1, NULL,   'diner',    13.00, 'Ragoût à la sauce arachide',      'mafe.jpg',         1),
('Sushi Saumon',     2, 3,      'dejeuner', 10.00, 'Sushi au saumon frais',           'sushi_saumon.jpg', 2),
('Burger Classic',   4, 20,     'diner',    11.00, 'Burger bœuf fromage',             'burger.jpg',       3),
('Burger Vegan',     5, NULL,   'diner',    12.00, 'Burger végétarien',               'burger_vegan.jpg', 3);

-- =========================
-- BOISSONS 
-- =========================
INSERT INTO boissons (nom, type, prix, description, image) VALUES
('Coca-Cola',         'froid',  2.50, 'Boisson gazeuse',        'coca.jpg'),
('Thé Vert',          'chaud',  3.00, 'Thé japonais',           'the.jpg'),
('Milkshake Vanille', 'froid',  4.00, 'Milkshake maison',       'milkshake.jpg');


-- =========================
-- MENUS 
-- =========================
INSERT INTO menus (nom, description, restaurant_id, type, prix,nourriture, boisson, creation) VALUES
('Menu Africain',          'Plat + boisson',               1, 'standard',         15.00,1,1, '2025-01-10'),
('Menu Sushi Midi',        'Sushi + thé',                 2, 'standard',         12.50,3,2, '2025-01-10'),
('Menu Perso Burger',      'Menu personnalisable',        3, 'personnalisable',   0.00,5,3, '2025-01-11');





-- =========================
-- COMPOSITION DES MENUS
-- =========================
INSERT INTO nourriture_menus (menu_id, nourriture_id, boisson_id) VALUES
(1, 1, 1),   -- Poulet Yassa + Coca
(2, 3, 2),   -- Sushi Saumon + Thé
(3, 4, NULL),-- Burger Classic
(3, 5, NULL),-- Burger Vegan
(3, NULL, 3);-- Milkshake


-- =========================
-- COMMANDES 
-- =========================
INSERT INTO commandes (user_id, restaurant_id, adresse_livraison, statut, total, date_commande) VALUES
(1, 1, '12 rue de Paris, Lyon',           'en preparation', 15.00, '2025-01-12'),
(2, 3, '5 avenue Victor Hugo, Paris',     'en attente',     16.00, '2025-01-12');


-- =========================
-- PAIEMENTS 
-- =========================
INSERT INTO paiements (commande_id,user_id, restaurant_id, date_paiement, etat, montant) VALUES
(1,1,1, '2025-01-12', 'payé',     15.00),
(2,1,2, '2025-01-12', 'Pas payé', 16.00);


-- =========================
-- LIVRAISONS 
-- =========================
INSERT INTO livraisons (commande_id, livreur_id, date_livraison, etat) VALUES
(1, 3, '2025-01-12 19:30:00', 'livré'),
(2, 3, NULL,                  'en cours de livraison');
