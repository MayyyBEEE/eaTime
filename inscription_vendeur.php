<?php
session_start();

$conn = new mysqli("localhost", "root", "", "bddeatime");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$message = "";
$type_message = "";

// Récupérer les données temporaires
$tempData = $_SESSION['temp_inscription'] ?? [];
unset($_SESSION['temp_inscription']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? $tempData['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? $tempData['prenom'] ?? '');
    $email = trim($_POST['email'] ?? $tempData['email'] ?? '');
    $mdp = $_POST['mdp'] ?? $tempData['motDePasse'] ?? '';
    $mdp_confirm = $_POST['mdp_confirm'] ?? '';

    if (empty($mdp) && !empty($tempData['motDePasse'])) {
        $mdp = $tempData['motDePasse'];
        $mdp_confirm = $tempData['motDePasse'];
    }

    $adresse_user = trim($_POST['adresse_user'] ?? $tempData['adresse'] ?? '');
    $telephone_user = trim($_POST['telephone_user'] ?? $tempData['telephone'] ?? '');

    $telephone_user = preg_replace('/[^0-9]/', '', $telephone_user);

    $nom_resto = trim($_POST['nom_resto'] ?? '');
    $adresse_resto = trim($_POST['adresse_resto'] ?? '');
    $style_continent = $_POST['style_continent'] ?? '';
    $style_pays = $_POST['style_pays'] ?? '';
    $prix_moyen = $_POST['prix_moyen'] ?? null;
    $description = trim($_POST['description'] ?? '');


    if (!$nom || !$prenom || !$email || !$mdp || !$adresse_user || !$nom_resto || !$adresse_resto || !$style_continent || !$style_pays) {
        $message = "Tous les champs obligatoires doivent être remplis.";
        $type_message = "erreur";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Email invalide.";
        $type_message = "erreur";

    } elseif ($mdp !== $mdp_confirm) {
        $message = "Les mots de passe ne correspondent pas.";
        $type_message = "erreur";

    } elseif (strlen($mdp) < 6) {
        $message = "Le mot de passe doit contenir au moins 6 caractères.";
        $type_message = "erreur";

    } else {

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "Cet email est déjà utilisé.";
            $type_message = "erreur";
        } else {

            $conn->begin_transaction();

            try {
                $date_today = date('Y-m-d');
                $role = 'vendeur';
                $statut = 'en_attente';

                // 🔐 HASH MOT DE PASSE
                $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

                $stmt = $conn->prepare(
                    "INSERT INTO users (nom, prenom, email, mdp, adresse, telephone, role, statut, date)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "sssssssss",
                    $nom,
                    $prenom,
                    $email,
                    $mdp_hash,
                    $adresse_user,
                    $telephone_user,
                    $role,
                    $statut,
                    $date_today
                );

                $stmt->execute();
                $user_id = $conn->insert_id;

                $stmt = $conn->prepare(
                    "INSERT INTO restaurants (nom, adresse, vendeur_id, styleContinent_id, stylePays_id, prix_moyen, description, date, latitude, longitude)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, 0)"
                );

                $stmt->bind_param(
                    "ssiiidss",
                    $nom_resto,
                    $adresse_resto,
                    $user_id,
                    $style_continent,
                    $style_pays,
                    $prix_moyen,
                    $description,
                    $date_today
                );

                $stmt->execute();

                $conn->commit();

                header("Location: attente_vendeur.php");
                exit();

            } catch (Exception $e) {
                $conn->rollback();
                $message = "Erreur : " . $e->getMessage();
                $type_message = "erreur";
            }
        }
    }
}


function e($value) {
    return htmlspecialchars($value ?? '');
}


$hasTempUserData = !empty($tempData);

$user_nom = e($_POST['nom'] ?? $tempData['nom'] ?? '');
$user_prenom = e($_POST['prenom'] ?? $tempData['prenom'] ?? '');
$user_email = e($_POST['email'] ?? $tempData['email'] ?? '');
$user_adresse = e($_POST['adresse_user'] ?? $tempData['adresse'] ?? '');
$user_telephone = e($_POST['telephone_user'] ?? $tempData['telephone'] ?? '');

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Vendeur</title>
    <link rel="stylesheet" href="assets/css/Connexion.css">
</head>
<body>

<div class="formulaire-vendeur">
    <h1>Inscription Vendeur</h1>

    <?php if ($message): ?>
        <div class="alerte-<?= $type_message ?>">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <h2>Informations personnelles</h2>

        <div class="groupe-formulaire">
            <label>Prénom *</label>
            <input type="text" name="prenom" value="<?= $user_prenom ?>" required>
        </div>

        <div class="groupe-formulaire">
            <label>Nom *</label>
            <input type="text" name="nom" value="<?= $user_nom ?>" required>
        </div>

        <div class="groupe-formulaire">
            <label>Email *</label>
            <input type="email" name="email" value="<?= $user_email ?>" required>
        </div>

        <div class="groupe-formulaire">
            <label>Téléphone</label>
            <input type="tel" name="telephone_user" value="<?= $user_telephone ?>">
        </div>

        <div class="groupe-formulaire">
            <label>Adresse *</label>
            <input type="text" name="adresse_user" value="<?= $user_adresse ?>" required>
        </div>

        <div class="groupe-formulaire">
            <label>Mot de passe *</label>
            <input type="password" name="mdp" required>
        </div>

        <div class="groupe-formulaire">
            <label>Confirmer *</label>
            <input type="password" name="mdp_confirm" required>
        </div>

        <h2>Restaurant</h2>

        <div class="groupe-formulaire">
            <label>Nom *</label>
            <input type="text" name="nom_resto" required>
        </div>

        <div class="groupe-formulaire">
            <label>Adresse *</label>
            <input type="text" name="adresse_resto" required>
        </div>

        <div class="groupe-formulaire">
            <label>Continent *</label>
            <select name="style_continent" required>
                <option value="">Choisir</option>
                <option value="1">Africain</option>
                <option value="2">Asiatique</option>
                <option value="3">Européen</option>
                <option value="4">Américain</option>
            </select>
        </div>

        <div class="groupe-formulaire">
            <label>Pays *</label>
            <select name="style_pays" required>
                <option value="">Choisir</option>
                <option value="1">Italien</option>
                <option value="2">Japonais</option>
                <option value="3">Français</option>
                <option value="4">Indien</option>
            </select>
        </div>

        <div class="groupe-formulaire">
            <label>Prix moyen (€)</label>
            <input type="number" name="prix_moyen" step="0.01">
        </div>

        <div class="groupe-formulaire">
            <label>Description</label>
            <textarea name="description"></textarea>
        </div>

        <button type="submit">Créer</button>

    </form>
</div>

</body>
</html>