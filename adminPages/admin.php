<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'livreur' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../connexion.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "bddeatime");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Admin</title>
    <link rel="stylesheet" href="../assets/css/styleAdmin.css">
</head>
<body>

   <header class="entete-livreur">
        <div class="barre-superieure">
            <a href="livreur.php" class="logo">
                 <span>EaTime</span>
            </a>

            <div class="barre-recherche">
                <input type="text" placeholder="Rechercher une commande...">
                <button><i class="fas fa-search"></i></button>
            </div>

            <a href="../deconnexion.php" class="bouton-deconnexion">
                 Déconnexion
            </a>
        </div>

        <nav class="navigation-livreur">
            <ul>
                <li><a href="admin.php" class="onglet-actif">Tableau de bord</a></li>
                <li><a href="Gestion_des_utilisateur.php"> Gestion des utilisateur</a></li>
                <li><a href="Gestion_des_offres.php">Gestion des offres</a></li>
            </ul>
        </nav>
    </header>

    <div class="dashboard-admin">

        <?php if (isset($message)): ?>
            <div class="message <?= strpos($message, 'Erreur') === false ? 'success' : 'error' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <h2 class="titre-section">Accès rapide</h2>

        <div class="cartes-acces">

            <a href="../livreurPages/livreur.php" class="carte-acces">
                <h3>Espace Livreur</h3>
                <p>Gérer les livraisons et commandes</p>
            </a>

            <a href="../vendeurPages/vendeur.php" class="carte-acces">
                <h3>Espace Vendeur</h3>
                <p>Gérer les offres et produits</p>
            </a>

            <a href="../clientPages/client.php" class="carte-acces">
                <h3>Espace Client</h3>
                <p>Voir et passer des commandes</p>
            </a>

        </div>

    </div>
</body>