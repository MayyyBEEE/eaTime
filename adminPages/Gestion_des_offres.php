<?php
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'livreur' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../connexion.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "bddeatime");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$check_column = $conn->query("SHOW COLUMNS FROM users LIKE 'statut'");
if ($check_column->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN statut ENUM('actif', 'en_attente', 'refusé') DEFAULT 'actif'");
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Admin - Gestion des offres</title>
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
                <button>
                    <i class="fas fa-search"></i>
                </button>
            </div>

            <a href="../deconnexion.php" class="bouton-deconnexion">
                Déconnexion
            </a>
        </div>

        <nav class="navigation-livreur">
            <ul>
                <li>
                    <a href="admin.php">Tableau de bord</a>
                </li>
                <li>
                    <a href="Gestion_des_utilisateur.php">Gestion des utilisateurs</a>
                </li>
                <li>
                    <a href="Gestion_des_offres.php" class="onglet-actif">Gestion des offres</a>
                </li>
            </ul>
        </nav>
    </header>

    <main class="contenu-principal">
        <h1>Gestion des demandes de création de compte vendeur</h1>

        <?php

        $sql = "SELECT * FROM users 
                WHERE role='vendeur' AND statut='en_attente'
                ORDER BY date DESC";
        $result = $conn->query($sql);

        if (!$result) {
            echo "<p class='erreur'>Erreur SQL : " . $conn->error . "</p>";
        } elseif ($result->num_rows === 0) {
            echo "<div class='message-vide'>";
            echo "<p>Aucune demande de création de compte vendeur en attente.</p>";
            echo "</div>";
        } else {
            echo "<div class='grille-demandes'>";
            
            while ($row = $result->fetch_assoc()) {
                echo "<div class='carte-demande'>";
                echo "<div class='entete-demande'>";
                echo "<h3>" . htmlspecialchars($row['prenom'] . " " . $row['nom']) . "</h3>";
                echo "<span class='statut-badge'>En attente</span>";
                echo "</div>";
                
                echo "<div class='corps-demande'>";
                echo "<p><strong>Email :</strong> " . htmlspecialchars($row['email']) . "</p>";
                echo "<p><strong>Téléphone :</strong> " . htmlspecialchars($row['telephone'] ?? 'Non fourni') . "</p>";
                echo "<p><strong>Adresse :</strong> " . htmlspecialchars($row['adresse']) . "</p>";
                echo "<p><strong>Date d'inscription :</strong> " . $row['date'] . "</p>";
                echo "</div>";
                
                echo "<div class='pied-demande'>";
                echo "<form method='POST' style='display:inline;'>";
                echo "<input type='hidden' name='vendeur_id' value='" . $row['id'] . "'>";
                echo "<button type='submit' name='action' value='accepter' class='btn-accepter'>✓ Accepter</button>";
                echo "</form>";
                
                echo "<form method='POST' style='display:inline;'>";
                echo "<input type='hidden' name='vendeur_id' value='" . $row['id'] . "'>";
                echo "<button type='submit' name='action' value='refuser' class='btn-refuser'>✗ Refuser</button>";
                echo "</form>";
                echo "</div>";
                
                echo "</div>";
            }
            
            echo "</div>";
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vendeur_id'])) {
            $vendeur_id = intval($_POST['vendeur_id']);
            $action = $_POST['action'] ?? '';

            if ($action === 'accepter') {
                $stmt = $conn->prepare("UPDATE users SET statut = 'actif' WHERE id = ? AND role = 'vendeur'");
                $stmt->bind_param("i", $vendeur_id);
                if ($stmt->execute()) {
                    echo "<div class='alerte-succes'>Demande acceptée ! Le vendeur peut maintenant accéder à son espace.</div>";
                    echo "<script>setTimeout(() => location.reload(), 2000);</script>";
                } else {
                    echo "<div class='alerte-erreur'>Erreur lors de l'acceptation.</div>";
                }
            } elseif ($action === 'refuser') {
                $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'vendeur'");
                $stmt->bind_param("i", $vendeur_id);
                if ($stmt->execute()) {
                    echo "<div class='alerte-succes'>Demande refusée ! Le compte a été supprimé.</div>";
                    echo "<script>setTimeout(() => location.reload(), 2000);</script>";
                } else {
                    echo "<div class='alerte-erreur'>Erreur lors du refus.</div>";
                }
            }
        }

        ?>

    </main>

</body>

</html>