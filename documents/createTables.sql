-- nom de la BDD : "bddeatime"


-- =========================
-- UTILISATEURS
-- =========================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mdp VARCHAR(255) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    telephone VARCHAR(30),
    role ENUM('client', 'vendeur', 'livreur', 'admin') NOT NULL DEFAULT 'client',
    date DATE NOT NULL
);

-- =========================
-- STYLES CULINAIRES
-- =========================
CREATE TABLE styles_culinaires_continent (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE styles_culinaires_pays(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    type INT NOT NULL,
    FOREIGN KEY (type) REFERENCES styles_culinaires_continent(id)
);

-- =========================
-- RESTAURANTS
-- =========================
CREATE TABLE restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    vendeur_id INT NULL,
    styleContinent_id INT,
    stylePays_id INT,
    prix_moyen DECIMAL(6,2),
    description TEXT,
    image VARCHAR(255),
    date DATE NOT NULL,
    latitude DOUBLE NOT NULL, 
    longitude DOUBLE NOT NULL,
    FOREIGN KEY (styleContinent_id) REFERENCES styles_culinaires_continent(id),
    FOREIGN KEY (stylePays_id) REFERENCES styles_culinaires_pays(id),
    FOREIGN KEY (vendeur_id) REFERENCES users(id)
);

-- =========================
-- CATEGORIES
-- =========================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    restaurant_id INT NOT NULL,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id)
);

-- =========================
-- NOURRITURE
-- =========================
CREATE TABLE nourritures (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    nom               VARCHAR(150) NOT NULL,
    styleContinent_id INT,                    
    stylePays_id      INT,                     
    type              ENUM('petit_dej', 'dejeuner', 'diner', 'gouter') NOT NULL,
    prix              DECIMAL(6,2) NOT NULL,
    description       TEXT,
    image             VARCHAR(255),
    restaurant_id     INT NOT NULL,
    FOREIGN KEY (styleContinent_id) REFERENCES styles_culinaires_continent(id),
    FOREIGN KEY (stylePays_id)      REFERENCES styles_culinaires_pays(id),
    FOREIGN KEY (restaurant_id)     REFERENCES restaurants(id)
);

-- =========================
-- BOISSONS
-- =========================
CREATE TABLE boissons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    type ENUM('froid', 'chaud') NOT NULL,
    prix DECIMAL(6,2) NOT NULL,
    description TEXT,
    image VARCHAR(255)
);


CREATE TABLE menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    restaurant_id INT NOT NULL,
    type ENUM('standard', 'personnalisable') NOT NULL,
    prix DECIMAL(8,2) NOT NULL,
    nourriture INT NOT NULL,
    boisson INT NOT NULL,
    creation DATE,

    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id),
    FOREIGN KEY (nourriture) REFERENCES nourritures(id),
    FOREIGN KEY (boisson) REFERENCES boissons(id)
);

CREATE TABLE nourriture_menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_id INT NOT NULL,
    nourriture_id INT,
    boisson_id INT,

    FOREIGN KEY (menu_id) REFERENCES menus(id),
    FOREIGN KEY (nourriture_id) REFERENCES nourritures(id),
    FOREIGN KEY (boisson_id) REFERENCES boissons(id),

    UNIQUE (menu_id, nourriture_id)
);

-- =========================
-- COMMANDES
-- =========================
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    adresse_livraison VARCHAR(255) NOT NULL,
    statut ENUM('en attente', 'en preparation','en livraison', 'livre', 'annule') DEFAULT 'en attente',
    total DECIMAL(8,2) NOT NULL,
    date_commande DATE NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id)
);

-- =========================
-- PAIEMENTS
-- =========================
CREATE TABLE paiements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    user_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    date_paiement DATE NOT NULL,
    etat ENUM('Pas payé', 'payé') DEFAULT 'Pas payé',
    montant DECIMAL(8,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id)
);

-- =========================
-- LIVRAISONS
-- =========================
CREATE TABLE livraisons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    livreur_id INT,
    date_livraison TIMESTAMP NULL,
    etat ENUM('Pas livré', 'en cours de livraison', 'livré') DEFAULT 'Pas livré',
    FOREIGN KEY (commande_id) REFERENCES commandes(id),
    FOREIGN KEY (livreur_id) REFERENCES users(id)
);

-- =========================
-- FAVORIS UTILISATEUR
-- (restaurants et styles)
-- =========================
CREATE TABLE favoris_restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id),
    UNIQUE (user_id, restaurant_id)
);

CREATE TABLE favoris_plats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plat_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (plat_id) REFERENCES nourritures(id),
    UNIQUE (user_id, plat_id)
);

CREATE TABLE favoris_menus(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    menu_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (menu_id) REFERENCES menus(id),
    UNIQUE (user_id, menu_id)
);