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
        <title>Espace Vendeur</title>
        <!-- METTRE LES LIENS POUR LES FICHIERS .CSS ET .JS -->
        <link rel="stylesheet" href="../assets/css/styleVendeur.css">
        <script src="../assets/js/vendeur.js" defer></script>
        <script src="../assets/js/vendeurRbtn.js" defer></script>
        <link rel="icon" type="image/x-icon" href="../assets/img/logoBlanc.png">
    </head>

    <body>

        <?php include ('headerV.php'); ?>
        <nav class="navigation-vendeur">
            <ul>
                <li><a href="vendeur.php">Accueil</a></li>
                <li><a href="commandes.php">Commandes</a></li>
                <li><a href="restaurant.php" class="onglet-actif">Restaurant</a></li>
                <li><a href="compte.php">Compte</a></li>
                <li><a href="statistique.php">Statistique</a></li>
                <li><a href="historique.php">Historique</a></li>
            </ul>
        </nav>


        <main>
        
            <div class="panelRestaurant">
                <h1 class="titreResto">Informations sur le Restaurant</h1>

                <div class="panelResto">
                

                    <div class="editNomResto">
                        <label>Nom du Restaurant :</label>
                        <span class="nomResto" id="nomResto">Pizzaria</span>
                        <input class="displayInput" id="displayNameResto" type="text">
                        
                        <button type="button" class="btnModif1" id="modif9">
                            Modifier1
                        </button>
                        <button type="button" class="btnModif2" id="modif10" >
                            Modifier2
                        </button>

                    </div> 

                    <div class="editDescripResto">
                        <label>Description : </label>
                        <div class="blocDescription">
                            <p>Blablablablbalbal...</p>
                        </div>
                        <textarea class="displayDescription" id="description"></textarea>
                        
                        <button type="button" class="btnModif1" id="modif11">
                            Modifier1
                        </button>
                        <button type="button" class="btnModif2"  id="modif12" >
                            Modifier2
                        </button>
                        
                    </div>
                    
                </div>
                
                

            
            </div>

            <div class="panelGestion">
                <h1 class="titreResto">Gérer les offres</h1>

                <div class="gestionBtn">

                    <a class="btnAccueil">
                        Ajouter une offre →
                    </a>

                
                    <a class="btnAccueil">
                        Modifier une offre →
                    </a>
                    
                    <a class="btnAccueil">
                        Supprimer une offre →
                    </a>

                
                </div>
                
            </div>

            
            
        
        </main>

        
        <!-- <?php include ('footer.php'); ?> -->

    </body>
</html>