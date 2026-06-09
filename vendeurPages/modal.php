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
        <title>Dialog</title>
        <!-- METTRE LES LIENS POUR LES FICHIERS .CSS ET .JS -->
        <link rel="stylesheet" href="../assets/css/styleVendeur.css">
        <script src="../assets/js/" defer></script>
    </head>

    <body>

        
        <main>
    
            <a class="btnGererOffre" onclick="window.dialog.showModal();">
                Ajouter une offre →
            </a>

            <dialog id="dialog">

                <h3>Veuillez saisir le nouveau menu</h3>

                <p>
                    Hello hi there
                </p>

                <div>
                    <form>
                        <div class="inputModalNom">
                            <label>Nom</label>
                            <input>
                        </div>
                        
                        
                        <div class="inputModalDesc">
                            <label>Description</label>
                            <textarea></textarea>
                        </div>

                        <div class="inputModalType">
                            <label>Type</label>
                            <input>
                        </div>
                        

                        <div class="inputModalPrix">
                            <label>Prix</label>
                            <input>
                        </div>


                    </form>
                </div>

                <a class="btnAccueil" onclick="window.dialog.close();">
                    Annuler 
                </a>
                <a class="btnAccueil" onclick="">
                    Confirmer 
                </a>
        
            </dialog>
        
        </main>


    </body