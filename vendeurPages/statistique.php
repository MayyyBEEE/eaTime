<?php

    session_start();

    if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'vendeur' && $_SESSION['role'] != 'admin')) {
        header("Location: ../connexion.php");
        exit();
    }

    if ($_SESSION['role'] == 'vendeur') {
        $conn = new mysqli("localhost", "root", "", "bddeatime");
        if ($conn->connect_error) {
            die("Erreur de connexion : " . $conn->connect_error);
        }

        $stmt = $conn->prepare("SELECT statut FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user['statut'] != 'actif') {
            header("Location: ../attente_vendeur.php");
            exit();
        }
    }

?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/x-icon" href="assets/img/logoBlanc.png">
        <title>Template</title>
        <!-- METTRE LES LIENS POUR LES FICHIERS .CSS ET .JS -->
        <link rel="stylesheet" href="../assets/css/styleVendeur.css">
        <script src="assets/js/" defer></script>
    </head>

    <body>

        <?php include ('headerV.php'); ?>
        <nav class="navigation-vendeur">
            <ul>
                <li><a href="vendeur.php">Accueil</a></li>
                <li><a href="commandes.php">Commandes</a></li>
                <li><a href="restaurant.php">Restaurant</a></li> 
                <!-- Gestion du restaurant -->
                <li><a href="compte.php">Compte</a></li>
                <li><a href="statistique.php" class="onglet-actif">Statistique</a></li>
                <li><a href="historique.php">Historique</a></li>
            </ul>
        </nav>

        <main>
        
        
        </main>

        
        <!-- <?php include ('footer.php'); ?> -->

    </body>
</html>