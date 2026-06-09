<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../connexion.php");
    exit();

}
try{
    $pdo = new PDO(
        "mysql:host=localhost;dbname=bddeatime;charset=utf8",
        "root", "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
 
    


$sql = "
     SELECT c.id, c.statut, c.total, c.date_commande, c.adresse_livraison,
        r.nom AS nom_restaurant, r.image AS img_restaurant,
        l.etat AS etat_livraison
     FROM commandes c
     JOIN restaurants r ON c.restaurant_id = r.id
     LEFT JOIN livraisons l ON l.commande_id= c.id
     WHERE c.user_id =?
     ORDER BY c.date_commande DESC, c.id DESC
";
$stml = $pdo->prepare($sql);
$stml->execute([$_SESSION['user_id']]);
$commandes = $stml->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Commandes </title>
    <link rel="stylesheet" href="../assets/css/styleClient.css">
    <script src="../assets/js/scriptClient.js"></script>
</head>
<body>

<?php include('Header.php');?>
 
<nav class="navigation-Client">
    <ul>
        <li><a href="client.php">Accueil</a></li>
        <li><a href="mesCommandes.php" class="onglet-actif">Mes Commandes</a></li>
        <li><a href="monCompte.php">Mon Compte</a></li>
    </ul>
</nav>
<main>
    <h1 class="text">Mes Commandes (<?= count($commandes) ?>)</h1>
    <?php if (count($commandes) > 0): ?>
        <div class="liste-commandes">
        <?php foreach ($commandes as $cmd):
            switch ($cmd['statut']) {
                case 'en attente':     $couleur = '#f39c12'; $texte = 'En attente';     break;
                case 'en preparation': $couleur = '#3498db'; $texte = 'En préparation'; break;
                case 'en livraison':   $couleur = '#9b59b6'; $texte = 'En livraisons';   break;
                case 'livre':          $couleur = '#27ae60'; $texte = 'Livré';           break;
                case 'annule':         $couleur = '#e74c3c'; $texte = 'Annulé';          break;
                default:               $couleur = '#999';    $texte = $cmd['statut'];    break;
            }
      $img = !empty($cmd['img_restaurant']) ? '../assets/img/' . htmlspecialchars($cmd['img_restaurant']) : '../assets/img/default_resto.jpg';
   ?>
    <div class="carte-cmd" style="border-left-color: <?= $couleur ?>">
                <img src="<?= $img ?>" alt="<?= htmlspecialchars($cmd['nom_restaurant']) ?>">
                <div class="cmd-info">
                    <h3><?= htmlspecialchars($cmd['nom_restaurant']) ?></h3>
                    <p><i class="fas fa-calendar"></i> <?= date('d/m/Y', strtotime($cmd['date_commande'])) ?></p>
                    <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($cmd['adresse_livraison']) ?></p>
                    <?php if ($cmd['etat_livraison']): ?>
                        <p><i class="fas fa-truck"></i> <?= htmlspecialchars($cmd['etat_livraison']) ?></p>
                    <?php endif; ?>
                    <p class="cmd-total"><?= number_format($cmd['total'], 2) ?> €</p>
                    <span class="badge-statut" style="background: <?= $couleur ?>"><?= $texte ?></span>
                </div>
   </div>
   <?php endforeach; ?>
   </div>
   <?php else: ?>
        <div class="commandes-vide">
            <i class="fas fa-shopping-bag"></i>
            <p>Vous n'avez pas encore passé de commande.</p>
            <a href="client.php">Voir les restaurants</a>
        </div>
    <?php endif; ?>
</main>




<script src="assets/js/sriptClient.js"></script>

</body>
</html>