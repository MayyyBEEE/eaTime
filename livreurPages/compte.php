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
        <title>Espace Livreur</title>
        <!-- METTRE LES LIENS POUR LES FICHIERS .CSS ET .JS -->
        <link rel="stylesheet" href="../assets/css/styleLivreur.css">
        <link rel="stylesheet" href="../assets/css/styleVendeur.css">
        <script src="../assets/js/vendeur.js" defer></script>
        <script src="../assets/js/vendeurCbtn.js" defer></script>
        <link rel="icon" type="image/x-icon" href="../assets/img/logoBlanc.png">
    </head>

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


        <main>
            <div class="modif">
                <h2>Informations sur le compte</h2>

                <div class="blocModif">
                
                    <div class="modifNom">
                        <label>Nom :</label>
                        <span class="pseudo" id="pseudo">May</span>
                        <input class="displayInput" id="displayName" type="text">

                        <button type="button" class="btnModif1" id="modif1">
                            Modifier
                        </button>
                        <button type="button" class="btnModif2" id="modif2" >
                            Modifier
                        </button>

                    </div>

                    <div class="modifPrenom">
                        <label>Prénom :</label>
                        <span class="prenom" id="prenom">BEE</span>
                        <input class="displayInput" id="displayPrenom" type="text">

                        <button type="button" class="btnModif1" id="modif3">
                            Modifier
                        </button>
                        <button type="button" class="btnModif2" id="modif4" >
                            Modifier
                        </button>

                    </div>
                        

                    <div class="modifEmail">
                        <label>Email :</label>
                        <span class="email" id="email">may@eatime.fr</span>
                        <input class="displayInput" id="displayEmail" type="text">

                        <button type="button" class="btnModif1" id="modif5">
                            Modifier
                        </button>
                        <button type="button" class="btnModif2" id="modif6" >
                            Modifier
                        </button>


                    </div>

                    <div class="modifNum">
                        <label>Numéro :</label>
                        <span class="numero" id="numero">0555978620</span>
                        <input class="displayInput" id="displayNum" type="text">

                        <button type="button" class="btnModif1" id="modif7">
                            Modifier
                        </button>
                        <button type="button" class="btnModif2" id="modif8" >
                            Modifier
                        </button>


                    </div>


                </div>

                
            </div>

        
        </main>

        

    </body>
</html>