<?php

    $conn = new mysqli("localhost","root","","bddeatime");

    $id = $_GET['id'];

    $sql = "UPDATE utilisateurs SET status='accepte' WHERE id=$id";
    $conn->query($sql);

    header("Location: Gestion_des_utilisateur.php");

?>