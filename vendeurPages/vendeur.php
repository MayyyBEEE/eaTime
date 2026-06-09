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


    echo("Voici votre id : " . $_SESSION['user_id'] . '<br>');

    $dateJour = date('Y-m-d');
    $dateDebutSemaine = date('Y-m-d', strtotime("this week"));
    $dateFinSemaine = date('Y-m-d', strtotime("this week + 6 days"));
    $dateSemaine = array(0 => $dateDebutSemaine, 1 => $dateFinSemaine);


    $userInfos = getUser($_SESSION["user_id"]);
    $restaurantInfos = getRestaurant();
    $nbrCommandes = getNbrCommandes($restaurantInfos);
    $tabChiffresCles = getChiffresCles($dateJour,$restaurantInfos, $dateSemaine);



?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Espace Vendeur - Accueil</title>
        <!-- METTRE LES LIENS POUR LES FICHIERS .CSS ET .JS -->
        <link rel="stylesheet" href="../assets/css/styleVendeur.css">
        <script>
            // On transmet les données PHP vers JavaScript
            // je fais ça pour afficher les bonnes données dans le toggle!
            window.statsData = <?= json_encode($tabChiffresCles) ?>;
        </script>
        <script src="../assets/js/vendeur.js" defer></script>
        <link rel="icon" type="image/x-icon" href="../assets/img/logoBlanc.png">
    </head>

    <body>

        <?php include ('headerV.php'); ?>
        <nav class="navigation-vendeur">
            <ul>
                <li><a href="vendeur.php" class="onglet-actif">Accueil</a></li>
                <li><a href="commandes.php">Commandes</a></li>
                <li><a href="restaurant.php">Restaurant</a></li>
                <li><a href="compte.php">Compte</a></li>
                <li><a href="statistique.php">Statistique</a></li>
                <li><a href="historique.php">Historique</a></li>
            </ul>
        </nav>


        <main>
            <div class="bienvenue">
                <h1>Bonjour, <?=$userInfos['prenom'] ?>!</h1>
                <p>Aujourd'hui - <?=date('d F Y'); ?></p>
                <p>Vous êtes prioritaire du restaurant <?= $restaurantInfos['nom'] ?></p> 
            </div>

            <div class="divOrders">
                
                <h2>Commandes en attente</h2>
                

                <div class="compteurAttente">
                    <span class="nbrAtt"><?= $nbrCommandes ?></span>
                </div>

                <a href="commandes.php" class="btnAccueil">
                    Voir les commandes →
                </a>
            </div>

            <div class="chiffresCles">
                <div class="chiffresClesHeader">
                    <h2>Chiffres clés</h2>

                    <div class="tempsToggle">
                        <input type="radio" id="lejour" name="temps" value="jour" checked>
                        <label for="lejour">Jour</label>
                        
                        <input type="radio" id="lasemaine" name="temps" value="semaine">
                        <label for="lasemaine">Semaine</label>
                    </div>
                </div>

                <div class="blocsTemps" id="blocsTemps">
                    <div class="blocy">
                        <div class="nbr"><?= $tabChiffresCles[0] ?> €</div>
                        <div class="label">de chiffres d'affaires</div>
                    </div>
                    <div class="blocy">
                        <div class="nbr"><?= $tabChiffresCles[1] ?></div>
                        <div class="label">Commandes</div>
                    </div>
                </div>

                <a href="statistique.php" class="btnAccueil">
                    Voir les statistiques →
                </a>

            </div>

            <div class="lastOrders">
                <h2>Dernières commandes</h2>
                    <?= getLastOrders($restaurantInfos) ?>

                <a href="historique.php" class="btnAccueil">
                    Voir l'historique →
                </a>

            </div>


        
        
        </main>

        
        <!-- <?php include ('footer.php'); ?> -->

    </body>
</html>

<?php 



function getUser($userId){
    try{
        $bdd = new PDO('mysql:host=localhost;dbname=bddeatime;charset=utf8', 
        'root', 
        '', 
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (Exception $e){
        die('Erreur : ' . $e->getMessage());
    }



    $sqlQuery1 = "SELECT * FROM users WHERE id=?";

    $prepareSQL = $bdd->prepare($sqlQuery1);
    $prepareSQL->execute([$userId]);
    $name = $prepareSQL->fetchAll();


    return $name[0];
}

function getRestaurant(){

    try{
            $bdd = new PDO('mysql:host=localhost;dbname=bddeatime;charset=utf8', 
            'root', 
            '', 
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
    } catch (Exception $e){
        die('Erreur : ' . $e->getMessage());
    }


    $sqlQuery1 = "SELECT * FROM restaurants WHERE vendeur_id=?";

    $prepareSQL = $bdd->prepare($sqlQuery1);
    $prepareSQL->execute([$_SESSION['user_id']]);
    $restaurant = $prepareSQL->fetchAll();

    
    return $restaurant[0];


}

function getNbrCommandes($restaurant){
    try{
            $bdd = new PDO('mysql:host=localhost;dbname=bddeatime;charset=utf8', 
            'root', 
            '', 
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
    } catch (Exception $e){
        die('Erreur : ' . $e->getMessage());
    }


    $sqlQuery1 = "SELECT COUNT(id) FROM commandes WHERE restaurant_id=? AND statut='en attente'";

    $prepareSQL = $bdd->prepare($sqlQuery1);
    $prepareSQL->execute([$restaurant['id']]);
    $commande = $prepareSQL->fetchAll();

    $commande = $commande[0][0];

    return $commande;

}

function getChiffresCles($dateJour,$restaurant,$dateSemaine){

    try{
            $bdd = new PDO('mysql:host=localhost;dbname=bddeatime;charset=utf8', 
            'root', 
            '', 
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
    } catch (Exception $e){
        die('Erreur : ' . $e->getMessage());
    }


    $sqlQuery1 = "SELECT SUM(total) FROM commandes WHERE DATE(date_commande)=? AND restaurant_id=? AND statut='livre'";
    $prepareSQL = $bdd->prepare($sqlQuery1);
    $prepareSQL->execute([$dateJour, $restaurant['id']]);
    $commande = $prepareSQL->fetchAll();
    $cdJour = $commande[0][0];


    $sqlQuery2 = "SELECT COUNT(id) FROM commandes WHERE DATE(date_commande)=? AND restaurant_id=? AND statut='livre'";
    $prepareSQL = $bdd->prepare($sqlQuery2);
    $prepareSQL->execute([$dateJour, $restaurant['id']]);
    $commande = $prepareSQL->fetchAll();
    $commandeJour = $commande[0][0];


    $sqlQuery3 = "SELECT SUM(total) FROM commandes WHERE date_commande BETWEEN ? AND ? AND restaurant_id=? AND statut='livre'";
    $prepareSQL = $bdd->prepare($sqlQuery3);
    $prepareSQL->execute([$dateSemaine[0], $dateSemaine[1], $restaurant['id']]);
    $commande = $prepareSQL->fetchAll();
    $cdSemaine = $commande[0][0];


    $sqlQuery4 = "SELECT COUNT(id) FROM commandes WHERE date_commande BETWEEN ? AND ? AND restaurant_id=? AND statut='livre'";
    $prepareSQL = $bdd->prepare($sqlQuery4);
    $prepareSQL->execute([$dateSemaine[0], $dateSemaine[1], $restaurant['id']]);
    $commande = $prepareSQL->fetchAll();
    $commandeSemaine = $commande[0][0];


    $tab = array("0" => "$cdJour", "1" => "$commandeJour", "2" => "$cdSemaine", "3" => "$commandeSemaine");

    return $tab;
}


function getLastOrders($restaurantInfos){

    $conn = mysqli_connect("localhost", "root", "", "bddeatime");
    if(!$conn){
        die("Connection failed : " . mysqli_connect_error());
    }

    $sqlQuery = "SELECT date_commande, user_id, total, statut 
                 FROM commandes
                 WHERE restaurant_id = ?
                 ORDER BY date_commande DESC
                 LIMIT 5";

    
    $stmt = mysqli_prepare($conn, $sqlQuery);
    mysqli_stmt_bind_param($stmt, "i", $restaurantInfos['id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);



    if(mysqli_num_rows($result) > 0){
        echo "<table class='table'>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>";
                while($row = mysqli_fetch_assoc($result)){

                    $class = "";

                    if ($row["statut"] == "en attente") {
                        $class = "pending";
                    } elseif ($row["statut"] == "en preparation") {
                        $class = "ready";
                    } elseif ($row["statut"] == "livre") {
                        $class = "done";
                    } elseif ($row["statut"] == "annule") {
                        $class = "cancel";
                    }


                    $nomClient = getUser($row["user_id"]);


                    echo "<tr>
                    <td>". $row["date_commande"] . "</td>
                    <td>". $row["user_id"] . "</td>
                    <td class='total'>". $row["total"] . "</td>
                    <td><span class='status $class'>". $row["statut"] . "</span></td>
                    </tr>";
                } 
            "</tbody>";
        echo "</table>";

    } else {
        echo "No data found";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}


?>