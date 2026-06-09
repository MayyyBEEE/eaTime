<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'livreur' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../connexion.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "bddeatime");
$livreur_id = $_SESSION['user_id'];

$sql = "
SELECT c.*, l.etat AS etat_livraison, l.date_livraison
FROM commandes c
JOIN livraisons l ON c.id = l.commande_id
WHERE l.livreur_id = ?
  AND l.etat = 'livre'
ORDER BY l.date_livraison DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $livreur_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Livreur - Commandes</title>
    <link rel="stylesheet" href="../assets/css/styleLivreur.css">
    <link rel="icon" type="image/x-icon" href="../assets/img/logoBlanc.png">
</head>
<body>

    <header class="entete-livreur">
        <div class="barre-superieure">
            <a href="/" class="logo">
                <i class="fas fa-truck-fast"></i> <span>EaTime</span>
            </a>

            <div class="barre-recherche">
                <input type="text" placeholder="Rechercher une commande...">
                <button><i class="fas fa-search"></i></button>
            </div>

            <a href="deconnexion.php" class="bouton-deconnexion">
                Deconnexion
            </a>
        </div>

        <nav class="navigation-livreur">
            <ul>
                <li><a href="/projet_ubereat/livreurPages/livreur.php">Commandes Disponibles</a></li>
                <li><a href="/projet_ubereat/livreurPages/commande.php">Mes Courses</a></li>
                <li><a href="/projet_ubereat/livreurPages/historique.php" class="onglet-actif">Historique</a></li>
                <li><a href="/projet_ubereat/livreurPages/compte.php">Mon Compte</a></li>
            </ul>
        </nav>
    </header>

    
    <main class="contenu-principal">
        <h1>Historiques</h1>

        <div class="grille-commandes">

            
            <?php while($commande = $result->fetch_assoc()) { ?>
                <div class="carte-commande">
                    <h3>Commande #<?= $commande['id'] ?></h3>
                    <p>Adresse : <?= $commande['adresse_livraison'] ?></p>
                    <p>Total : <?= $commande['total'] ?> €</p>
                    <p>Date de livraison : <?= $commande['date_livraison'] ?></p>
                </div>
            <?php } ?>

        </div>
    </main>

</body>
</html>
