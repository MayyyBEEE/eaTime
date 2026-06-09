<?php
    $conn = new mysqli("localhost", "root", "", "bddeatime");

    if ($conn->connect_error) {
        die("Erreur connexion : " . $conn->connect_error);
    }

    $id = $_GET['id'];

    $check_column = $conn->query("SHOW COLUMNS FROM users LIKE 'statut'");
    if ($check_column->num_rows == 0) {
        $conn->query("ALTER TABLE users ADD COLUMN statut ENUM('actif', 'en_attente', 'refusé', 'bloqué') DEFAULT 'actif'");
    }

    $sql = "UPDATE users SET statut = 'bloqué' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $conn->close();

    header("Location: Gestion_des_utilisateur.php");
    exit();
?>
