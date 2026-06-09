<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'livreur' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../connexion.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "bddeatime");
$livreur_id = $_SESSION['user_id'];


$sql = "
SELECT c.*, l.etat AS etat_livraison, r.nom AS restaurant_nom, CONCAT(u.prenom, ' ', u.nom) AS client_nom
FROM commandes c
JOIN livraisons l ON c.id = l.commande_id
JOIN restaurants r ON c.restaurant_id = r.id
JOIN users u ON c.user_id = u.id
WHERE l.livreur_id = ?
  AND l.etat = 'en cours de livraison'
ORDER BY c.date_commande ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $livreur_id);
$stmt->execute();
$result = $stmt->get_result();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['livrer'])) {
    $commande_id = $_POST['commande_id'];

    $stmt = $conn->prepare("UPDATE livraisons SET etat = 'livré', date_livraison = NOW() WHERE commande_id = ?");
    $stmt->bind_param("i", $commande_id);
    $stmt->execute();

    $stmt = $conn->prepare("UPDATE commandes SET statut = 'livre' WHERE id = ?");
    $stmt->bind_param("i", $commande_id);
    $stmt->execute();

    header("Location: historique.php");
    exit();
}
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
                <li><a href="/projet_ubereat/livreurPages/livreur.php" >Commandes Disponibles</a></li>
                <li><a href="/projet_ubereat/livreurPages/commande.php"class="onglet-actif">Mes Courses</a></li>
                <li><a href="/projet_ubereat/livreurPages/historique.php">Historique</a></li>
                <li><a href="/projet_ubereat/livreurPages/compte.php">Mon Compte</a></li>
            </ul>
    </header>


    <main class="contenu-principal">
        <h1>Commandes à livrer</h1>

        <div class="grille-commandes">

            <?php while($commande = $result->fetch_assoc()) { ?>
                <div class="carte-commande">
                    <h3>Commande #<?= $commande['id'] ?></h3>
                    <p>Restaurant : <?= $commande['restaurant_nom'] ?></p>
                    <p>Client : <?= $commande['client_nom'] ?></p>
                    <p>Adresse : <?= $commande['adresse_livraison'] ?></p>
                    <p>Total : <?= $commande['total'] ?> €</p>

                    <form method="POST">
                        <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">
                        <button type="submit" name="livrer" class="bouton-accepter">
                            Commande Livrée
                        </button>
                    </form>
                </div>
            <?php } ?>

        </div>
    </main>


</body>
</html>
