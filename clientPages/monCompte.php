<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../connexion.php");
    exit();
}


try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=bddeatime;charset=utf8",
        "root", "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: ../deconnexion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Compte – EaTime</title>
    <link rel="stylesheet" href="../assets/css/styleClient.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <?php include('Header.php'); ?>

    <nav class="navigation-Client">
        <ul>
            <li><a href="client.php">Accueil</a></li>
            <li><a href="mesCommandes.php">Mes Commandes</a></li>
            <li><a href="monCompte.php" class="onglet-actif">Mon Compte</a></li>
        </ul>
    </nav>

    <main>
        <h1 class="text"><i class="fas fa-user"></i> Mon Compte</h1>

        <div class="compte-container">

            <!-- En-tête avec initiales -->
            <div class="compte-header">
                <div class="compte-avatar">
                    <?= strtoupper(substr($user['prenom'], 0, 1)) ?>
                </div>
                <h2><?= htmlspecialchars($user['prenom']) ?> <?= htmlspecialchars($user['nom']) ?></h2>
                <p>Membre depuis le <?= date('d/m/Y', strtotime($user['date'])) ?></p>
            </div>

            <div class="compte-ligne">
                <i class="fas fa-user"></i>
                <div>
                    <span class="compte-label">Prénom</span>
                    <span class="compte-valeur"><?= htmlspecialchars($user['prenom']) ?></span>
                </div>
            </div>

            <div class="compte-ligne">
                <i class="fas fa-user"></i>
                <div>
                    <span class="compte-label">Nom</span>
                    <span class="compte-valeur"><?= htmlspecialchars($user['nom']) ?></span>
                </div>
            </div>

            <div class="compte-ligne">
                <i class="fas fa-envelope"></i>
                <div>
                    <span class="compte-label">Email</span>
                    <span class="compte-valeur"><?= htmlspecialchars($user['email']) ?></span>
                </div>
            </div>

            <div class="compte-ligne">
                <i class="fas fa-phone"></i>
                <div>
                    <span class="compte-label">Téléphone</span>
                    <span class="compte-valeur">
                        <?= !empty($user['telephone']) ? htmlspecialchars($user['telephone']) : 'Non renseigné' ?>
                    </span>
                </div>
            </div>

            <div class="compte-ligne">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <span class="compte-label">Adresse</span>
                    <span class="compte-valeur"><?= htmlspecialchars($user['adresse']) ?></span>
                </div>
            </div>

            <div class="compte-ligne">
                <i class="fas fa-id-badge"></i>
                <div>
                    <span class="compte-label">Rôle</span>
                    <span class="compte-badge"><?= htmlspecialchars($user['role']) ?></span>
                </div>
            </div>

            <a href="../deconnexion.php" class="compte-deconnexion">
                <i class="fas fa-sign-out-alt"></i> Se déconnecter
            </a>

        </div>
    </main>

</body>
</html>