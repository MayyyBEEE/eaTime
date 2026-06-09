INSERT INTO restaurants (id, nom, adresse, vendeur_id, styleContinent_id, stylePays_id, prix_moyen, description, image, date, latitude, longitude)
VALUES
(7, 'Bella Napoli', '25 rue Masséna, Nice', 33, 3, 1, 18.50, 'Pizzeria artisanale napolitaine', 'napoli.jpg', '2026-04-01', 43.7005, 7.2650);

INSERT INTO categories (nom, restaurant_id) VALUES
('Pizzas', 7),
('Pâtes', 7),
('Desserts', 7);

INSERT INTO nourritures (nom, styleContinent_id, stylePays_id, type, prix, description, image, restaurant_id) VALUES
('Pizza Margherita', 3, 1, 'diner', 11.00, 'Tomate, mozzarella, basilic', 'margherita.jpg', 7),
('Pizza Regina', 3, 1, 'diner', 13.50, 'Jambon, champignons', 'regina.jpg', 7),
('Pasta Carbonara', 3, 1, 'diner', 12.50, 'Crème, lardons, parmesan', 'carbonara.jpg', 7),
('Lasagnes Maison', 3, 1, 'diner', 14.00, 'Bœuf et béchamel', 'lasagnes.jpg', 7),
('Tiramisu', 3, 1, 'gouter', 6.00, 'Dessert italien', 'tiramisu.jpg', 7);

INSERT INTO commandes (id, user_id, restaurant_id, adresse_livraison, statut, total, date_commande) VALUES
-- Lundi (2026-03-30)
(7, 6, 7, '8 rue Victor Hugo, Nice', 'livre', 22.50, '2026-03-30'),
(8, 7, 7, '15 avenue Jean Médecin, Nice', 'livre', 18.00, '2026-03-30'),

-- Mardi (2026-03-31)
(9, 6, 7, '8 rue Victor Hugo, Nice', 'livre', 26.00, '2026-03-31'),
(10, 7, 7, '15 avenue Jean Médecin, Nice', 'en livraison', 19.50, '2026-03-31'),
(11, 6, 7, '8 rue Victor Hugo, Nice', 'annule', 15.00, '2026-03-31'),

-- Aujourd’hui (2026-04-01)
(12, 7, 7, '15 avenue Jean Médecin, Nice', 'en attente', 21.00, '2026-04-01'),
(13, 6, 7, '8 rue Victor Hugo, Nice', 'en preparation', 17.50, '2026-04-01'),
(14, 7, 7, '15 avenue Jean Médecin, Nice', 'en livraison', 24.00, '2026-04-01'),

-- Bonus semaine
(15, 6, 7, '8 rue Victor Hugo, Nice', 'livre', 20.00, '2026-03-29'),
(16, 7, 7, '15 avenue Jean Médecin, Nice', 'livre', 23.00, '2026-03-28'),

(17, 6, 7, '78 rue Lop', 'en attente', 22.50, '2026-04-01'),
(18, 7, 7, '8 rue des cachuetes', 'en attente', 18.00, '2026-04-01'),

-- AVANT-HIER (2026-03-31) → seulement livre/annule
(19, 6, 7, '8 rue Victor Hugo, Nice', 'livre', 19.00, '2026-03-31'),
(20, 7, 7, '15 avenue Jean Médecin, Nice', 'annule', 14.50, '2026-03-31'),

-- HIER (2026-04-01) → seulement livre/annule
(21, 6, 7, '8 rue Victor Hugo, Nice', 'livre', 25.00, '2026-04-01'),
(22, 7, 7, '15 avenue Jean Médecin, Nice', 'livre', 18.50, '2026-04-01'),

-- AUJOURD’HUI (2026-04-02) → statuts variés
(23, 6, 7, '8 rue Victor Hugo, Nice', 'en attente', 22.00, '2026-04-02'),
(24, 7, 7, '15 avenue Jean Médecin, Nice', 'en preparation', 16.50, '2026-04-02'),
(25, 6, 7, '8 rue Victor Hugo, Nice', 'en livraison', 27.00, '2026-04-02'),
(26, 7, 7, '15 avenue Jean Médecin, Nice', 'livre', 20.00, '2026-04-02');



INSERT INTO paiements (commande_id, user_id, restaurant_id, date_paiement, etat, montant) VALUES
(7, 6, 7, '2026-03-30', 'payé', 22.50),
(8, 7, 7, '2026-03-30', 'payé', 18.00),

(9, 6, 7, '2026-03-31', 'payé', 26.00),
(10, 7, 7, '2026-03-31', 'payé', 19.50),
(11, 6, 7, '2026-03-31', 'Pas payé', 15.00),

(12, 7, 7, '2026-04-01', 'Pas payé', 21.00),
(13, 6, 7, '2026-04-01', 'payé', 17.50),
(14, 7, 7, '2026-04-01', 'payé', 24.00),

(15, 6, 7, '2026-03-29', 'payé', 20.00),
(16, 7, 7, '2026-03-28', 'payé', 23.00),

(17, 6, 7, '2026-04-01', 'payé', 22.50),
(18, 7, 7, '2026-04-01', 'payé', 18.00),

(19, 6, 7, '2026-03-31', 'payé', 19.00),
(20, 7, 7, '2026-03-31', 'Pas payé', 14.50),

-- 1 avril
(21, 6, 7, '2026-04-01', 'payé', 25.00),
(22, 7, 7, '2026-04-01', 'payé', 18.50),

-- aujourd’hui
(23, 6, 7, '2026-04-02', 'Pas payé', 22.00),
(24, 7, 7, '2026-04-02', 'Pas payé', 16.50),
(25, 6, 7, '2026-04-02', 'payé', 27.00),
(26, 7, 7, '2026-04-02', 'payé', 20.00);


INSERT INTO livraisons (commande_id, livreur_id, date_livraison, etat) VALUES
(10, 9, NULL, 'en cours de livraison'),
(14, 9, NULL, 'en cours de livraison'),
(13, 9, NULL, 'Pas livré'),
(12, NULL, NULL, 'Pas livré'),
-- anciennes (livrées)
(13, 9, '2026-03-31 13:20:00', 'livré'),
(14, 9, '2026-04-01 12:45:00', 'livré'),
(15, 9, '2026-04-01 13:10:00', 'livré'),

-- aujourd’hui
(16, 9, NULL, 'en cours de livraison'),
(17, 9, '2026-04-02 13:30:00', 'livré'),

-- pas encore livrées
(18, NULL, NULL, 'Pas livré'),
(19, NULL, NULL, 'Pas livré');


