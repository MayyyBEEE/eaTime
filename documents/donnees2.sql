-- =========================
-- RESTAURANTS (ajouts - divers pays/continents)
-- =========================
INSERT INTO restaurants (nom, adresse, styleContinent_id, stylePays_id, prix_moyen, description, image, date, latitude, longitude) VALUES
('La Piazza Romana', '15 rue de Rivoli, Paris', 3, 1, 22.00, 'Pâtes fraîches et pizzas au feu de bois - style italien authentique', 'piazza.jpg', '2026-01-15', 48.8600, 2.3380),
('Curry Palace', '28 rue Garibaldi, Lyon', 5, 5, 16.50, 'Currys et tandoori indiens épicés', 'currypalace.jpg', '2026-01-20', 45.7600, 4.8300),
('El Mariachi', '42 quai des Belges, Marseille', 4, 7, 14.80, 'Tacos, burritos et ceviche mexicain frais', 'mariachi.jpg', '2026-02-01', 43.2950, 5.3740),
('Pad See Ew Queen', '9 rue des Capucins, Paris', 2, 6, 17.00, 'Street food thaïlandaise : pad thaï, currys verts', 'thaistreet.jpg', '2026-02-05', 48.8710, 2.3430),
('Le Bistro Provençal', '18 cours Julien, Marseille', 3, 4, 19.50, 'Cuisine française méditerranéenne revisitée', 'bistroprov.jpg', '2026-02-10', 43.3000, 5.3800);


-- =========================
-- CATEGORIES (nouvelles pour les nouveaux restos)
-- =========================
INSERT INTO categories (nom, restaurant_id) VALUES
('Pizzas & Antipasti', 4),
('Pâtes fraîches', 4),
('Currys & Naan', 5),
('Tacos & Street Food', 6),
('Pad Thaï & Soupes', 7),
('Plats du Jour', 8);


-- =========================
-- NOURRITURES (nouveaux plats signature)
-- =========================
INSERT INTO nourritures (nom, styleContinent_id, stylePays_id, type, prix, description, image, restaurant_id) VALUES
('Margherita Authentique', 3, 1, 'dejeuner', 13.90, 'Tomate San Marzano, mozzarella di bufala, basilic', 'margherita.jpg', 4),
('Carbonara Traditionnelle', 3, 1, 'diner', 15.50, 'Guanciale, œuf, pecorino romano, poivre', 'carbonara.jpg', 4),
('Butter Chicken', 5, 5, 'diner', 14.80, 'Poulet tandoori dans sauce tomate crémeuse aux épices', 'butterchicken.jpg', 5),
('Tacos al Pastor', 4, 7, 'dejeuner', 10.50, 'Porc mariné à l’ananas, coriandre, oignon', 'alpastor.jpg', 6),
('Pad Thaï Crevettes', 2, 6, 'dejeuner', 13.20, 'Nouilles de riz sautées, crevettes, tamarin, cacahuètes', 'padthai.jpg', 7),
('Ratatouille Maison', 3, 4, 'diner', 16.00, 'Légumes provençaux confits, herbes de Provence', 'ratatouille.jpg', 8),
('Coq au Vin Rouge', 3, 4, 'diner', 18.90, 'Coq mijoté au vin de Bourgogne, champignons, lardons', 'coqauvin.jpg', 8),
('Tiramisu Classique', 3, 1, 'gouter', 7.50, 'Mascarpone, café, biscuits imbibés', 'tiramisu.jpg', 4);


-- =========================
-- BOISSONS (nouvelles)
-- =========================
INSERT INTO boissons (nom, type, prix, description, image, restaurant_id) VALUES
('Aperol Spritz', 'froid', 6.50, 'Aperol, prosecco, soda – apéritif italien', 'spritz.jpg', 4),
('Lassi Mangue', 'froid', 4.80, 'Yaourt, mangue fraîche, cardamome', 'lassi.jpg', 5),
('Margarita Classique', 'froid', 8.00, 'Tequila, triple sec, jus de citron vert', 'margarita.jpg', 6),
('Thai Iced Tea', 'froid', 4.50, 'Thé noir sucré au lait concentré', 'thaitea.jpg', 7),
('Pastis 51', 'froid', 5.00, 'Anis étoilé – classique provençal', 'pastis.jpg', 8);


-- =========================
-- MENUS (nouveaux)
-- =========================
INSERT INTO menus (nom, description, restaurant_id, type, prix, creation) VALUES
('Menu Italien Classique', 'Antipasti + plat + dessert + boisson', 4, 'standard', 28.00, '2026-02-01'),
('Menu Indien Épicé', 'Entrée + curry + naan + lassi', 5, 'standard', 22.50, '2026-02-05'),
('Menu Mexicain Fiesta', '3 tacos + margarita', 6, 'standard', 19.90, '2026-02-10'),
('Menu Thaï Équilibré', 'Soupe + plat principal + thé glacé', 7, 'standard', 20.50, '2026-02-12');


-- =========================
-- COMPOSITION DES MENUS
-- =========================
INSERT INTO nourriture_menus (menu_id, nourriture_id, boisson_id) VALUES
(4, 9, 9),   -- Margherita + Aperol Spritz (menu Italien)
(4, 10, NULL),
(5, 11, 10), -- Butter Chicken + Lassi
(6, 12, 11), -- Tacos al Pastor + Margarita
(7, 13, 12); -- Pad Thaï + Thai Iced Tea


-- =========================
-- FAVORIS RESTAURANTS (ajouts pour users existants)
-- =========================
INSERT INTO favoris_restaurants (user_id, restaurant_id) VALUES
(1, 4),  -- Sophie aime l'italien
(1, 7),  -- Sophie aime le thaï
(2, 5),  -- Bob aime l'indien
(3, 6);  -- Julien aime le mexicain


-- =========================
-- COMMANDES (nouvelles)
-- =========================
INSERT INTO commandes (user_id, restaurant_id, adresse_livraison, statut, total, date_commande) VALUES
(1, 4, '12 rue des Lilas, 75015 Paris', 'en attente', 28.00, '2026-02-25'),
(2, 5, '45 boulevard Saint-Michel, 75005 Paris', 'en preparation', 22.50, '2026-02-26'),
(1, 7, '12 rue des Lilas, 75015 Paris', 'en livraison', 20.50, '2026-02-27');


-- =========================
-- PAIEMENTS
-- =========================
INSERT INTO paiements (commande_id, date_paiement, etat, montant) VALUES
(3, '2026-02-25', 'payé', 28.00),
(4, '2026-02-26', 'payé', 22.50),
(5, '2026-02-27', 'Pas payé', 20.50);


-- =========================
-- LIVRAISONS
-- =========================
INSERT INTO livraisons (commande_id, livreur_id, date_livraison, etat) VALUES
(4, 3, NULL, 'en cours de livraison'),
(5, 3, '2026-02-27 20:15:00', 'livré');



INSERT INTO commandes (user_id, restaurant_id, adresse_livraison, statut, total, date_commande) VALUES 
(1,2,"12 rue des Lilas, 75015 Paris",'livre',20.00,CURRENT_DATE),
(1,2,"12 rue des Lilas, 75015 Paris",'livre',58.00,CURRENT_DATE);