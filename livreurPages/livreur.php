<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'livreur' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../connexion.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "bddeatime");
if ($conn->connect_error) {
    die("Erreur de connexion à la base de données : " . $conn->connect_error);
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accepter'])) {
    $commande_id = intval($_POST['commande_id']);
    $livreur_id = $_SESSION['user_id'];

    $conn->begin_transaction();

    try {
        $stmt1 = $conn->prepare("INSERT INTO livraisons (commande_id, livreur_id, etat) VALUES (?, ?, 'en cours de livraison')");
        $stmt1->bind_param("ii", $commande_id, $livreur_id);
        $stmt1->execute();

        $stmt2 = $conn->prepare("UPDATE commandes SET statut = 'en livraison' WHERE id = ?");
        $stmt2->bind_param("i", $commande_id);
        $stmt2->execute();

        $conn->commit();
        header("Location: commande.php");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        $message = "Une erreur est survenue lors de l'acceptation : " . $e->getMessage();
    }
}

$sql = "
    SELECT c.*, r.nom AS restaurant_nom, 
           CONCAT(u.prenom, ' ', u.nom) AS client_nom
    FROM commandes c
    JOIN restaurants r ON c.restaurant_id = r.id
    JOIN users u ON c.user_id = u.id
    LEFT JOIN livraisons l 
        ON c.id = l.commande_id 
        AND l.etat = 'en cours de livraison'
    WHERE c.statut IN ('en attente', 'en preparation')
      AND (l.livreur_id IS NULL OR l.livreur_id != ".$_SESSION['user_id'].")
    ORDER BY c.date_commande ASC
";
$result = $conn->query($sql);
$commandes = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $commandes[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Livreur - Commandes Disponibles</title>
    <link rel="stylesheet" href="../assets/css/styleLivreur.css">
    <link rel="icon" type="image/x-icon" href="../assets/img/logoBlanc.png">
    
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
                <li><a href="livreur.php" class="onglet-actif">Commandes Disponibles</a></li>
                <li><a href="commande.php">Mes Courses</a></li>
                <li><a href="historique.php">Historique</a></li>
                <li><a href="compte.php">Mon Compte</a></li>
            </ul>
        </nav>
    </header>

    <main class="contenu-principal">
        <div class="titre-section">
            <h1>Commandes à proximité</h1>
            
        </div>

        <?php if ($message): ?>
            <div class="alerte-erreur"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="grille-commandes">

            <?php if (!empty($commandes)) : ?>
                <?php foreach ($commandes as $commande) : ?>
                    <article class="carte-commande">
                        <div class="entete-carte">
                            <span class="etiquette">Disponible</span>
                            <span class="prix"><?= number_format($commande['total'], 2, ',', ' ') ?> €</span>
                        </div>
                        
                        <div class="corps-carte">
                            <h3><?= htmlspecialchars($commande['restaurant_nom']) ?></h3>
                            <div class="info-ligne">
                                <span>Commande #<?= $commande['id'] ?></span>
                            </div>
                            <div class="info-ligne">
                                <span><?= htmlspecialchars($commande['adresse_livraison']) ?></span>
                            </div>
                            <div class="info-ligne">
                                <span>Reçue le : <?= date('d/m à H:i', strtotime($commande['date_commande'])) ?></span>
                            </div>
                        </div>

                        <div class="pied-carte">
                            <form method="POST">
                                <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">
                                <button type="submit" name="accepter" class="bouton-accepter"> Accepter la course </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="message-vide">
                    <i class="fas fa-box-open fa-3x"></i>
                    <p>Aucune commande n'est disponible pour le moment.</p>
                    <button onclick="window.location.reload();" class="bouton-actualiser">Actualiser</button>
                </div>
            <?php endif; ?>

        </div>
    </main>

</body>
</html>