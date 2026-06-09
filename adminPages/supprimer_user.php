<?php
    $conn = new mysqli("localhost", "root", "", "bddeatime");

    if ($conn->connect_error) {
        die("Erreur connexion : " . $conn->connect_error);
    }

    $id = $_GET['id'];

    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $conn->close();

    
    header("Location: Gestion_des_utilisateur.php");
    exit();
?>
