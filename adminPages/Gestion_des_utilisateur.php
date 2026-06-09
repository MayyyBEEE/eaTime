<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'livreur' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../connexion.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Admin</title>
    <link rel="stylesheet" href="../assets/css/styleAdmin.css">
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
                <li><a href="admin.php" >Tableau de bord</a></li>
                <li><a href="Gestion_des_utilisateur.php"class="onglet-actif"> Gestion des utilisateur</a></li>
                <li><a href="Gestion_des_offres.php">Gestion des offres</a></li>
                
            </ul>
        </nav>
    </header>
    <main>
        <div class="users-container">
            <h2>Gestion des utilisateurs</h2>

            <?php
                $conn = new mysqli("localhost", "root", "", "bddeatime");

                if ($conn->connect_error) {
                    die("Erreur connexion : " . $conn->connect_error);
                }

                $sql = "SELECT * FROM users";
                $result = $conn->query($sql);
            ?>

            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        while ($user = $result->fetch_assoc()) {
                            $statut = isset($user['statut']) ? $user['statut'] : 'actif';
                    ?>

                    <tr>
                        <td><?= $user['nom'] ?></td>
                        <td><?= $user['prenom'] ?></td>
                        <td><?= $user['email'] ?></td>
                        <td><?= ucfirst($user['role']) ?></td>
                        <td><span class="status-badge status-<?= strtolower($statut) ?>"><?= ucfirst($statut) ?></span></td>

                        <td class="actions-cell">
                            <a href="bloquer_user.php?id=<?= $user['id'] ?>" class="btn-action btn-bloquer">Bloquer</a>
                            <a href="supprimer_user.php?id=<?= $user['id'] ?>" class="btn-action btn-supprimer">Supprimer</a> 
                        </td>
                    </tr>

                    <?php
                        }
                    ?>
                </tbody>
            </table>

        </div>
    </main>