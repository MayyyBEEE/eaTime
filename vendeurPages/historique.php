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

    
    $restaurantInfos = getRestaurant();
    

?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Espace Vendeur</title>
        <!-- METTRE LES LIENS POUR LES FICHIERS .CSS ET .JS -->
        <link rel="stylesheet" href="../assets/css/styleVendeur.css">
        <script src="assets/js/" defer></script>
        <link rel="icon" type="image/x-icon" href="../assets/img/logoBlanc.png">
    </head>

    <body>

        <?php include ('headerV.php'); ?>
        <nav class="navigation-vendeur">
            <ul>
                <li><a href="vendeur.php">Accueil</a></li>
                <li><a href="commandes.php">Commandes</a></li>
                <li><a href="restaurant.php">Restaurant</a></li>
                <li><a href="compte.php">Compte</a></li>
                <li><a href="statistique.php">Statistique</a></li>
                <li><a href="historique.php" class="onglet-actif">Historique</a></li>
            </ul>
        </nav>


        <main>
            <div class="historique">
                <?= getOrders($restaurantInfos) ?>
            </div>
        </main>

        
        <!-- <?php include ('footer.php'); ?> -->

    </body>
</html>

<?php 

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

function getOrders($restaurantInfos){

    $conn = mysqli_connect("localhost", "root", "", "bddeatime");
    if(!$conn){
        die("Connection failed : " . mysqli_connect_error());
    }

    $sqlQuery = "SELECT date_commande, user_id, total, statut 
                 FROM commandes
                 WHERE restaurant_id = ?
                 ORDER BY date_commande DESC";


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