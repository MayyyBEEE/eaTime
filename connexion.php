<?php
session_start();


if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    switch($_SESSION['role']) {
        case 'admin':
            header("Location: /projet_ubereat/adminPages/admin.php");
            exit();
        case 'livreur':
            header("Location: /projet_ubereat/livreurPages/livreur.php");
            exit();
        case 'vendeur':
            header("Location: /projet_ubereat/vendeurPages/vendeur.php");
            exit();
        case 'client':
            header("Location: /projet_ubereat/clientPages/client.php");
            exit();
        default:
            header("Location: /projet_ubereat/accueil.php");
            exit();
    }
}

//insertUser();
//inserAdmin();

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=bddeatime;charset=utf8",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Erreur BDD : " . $e->getMessage());
}

// Vérifier si la colonne telephone existe dans users (pas de ALTER TABLE sur BDD existante)
$checkTelephone = $pdo->query("SHOW COLUMNS FROM users LIKE 'telephone'");
$hasTelephoneColumn = ($checkTelephone && $checkTelephone->rowCount() > 0);

$message = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if (isset($_POST['connexion'])) {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($motDePasse, $user['mdp'])) {

            if ($user['role'] == 'vendeur' && $user['statut'] != 'actif') {
                header("Location: attente_vendeur.php");
                exit();
            } else {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['prenom'] = $user['prenom'];

                switch($user['role']) {
                    case 'admin':
                        header("Location: adminPages/admin.php");
                        break;
                    case 'livreur':
                        header("Location: livreurPages/livreur.php");
                        break;
                    case 'vendeur':
                        header("Location: vendeurPages/vendeur.php");
                        break;
                    case 'client':
                        header("Location: clientPages/client.php");
                        break;
                    default:
                        header("Location: accueil.php");
                }
                exit();
            }
        }else {
            $message = "<p class='error'>❌ Identifiants incorrects.</p>";
        }
    }


    if (isset($_POST['inscription'])) {

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $role = $_POST['role'] ?? 'client';

        $rolesAutorises = ['client', 'livreur', 'vendeur'];
        if (!in_array($role, $rolesAutorises)) {
            $role = 'client';
        }

        // Si c'est un vendeur, rediriger vers le formulaire spécifique
        if ($role == 'vendeur') {
            // Stocker temporairement les données dans la session pour pré-remplir le formulaire
            $_SESSION['temp_inscription'] = [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'motDePasse' => $motDePasse,
                'adresse' => $adresse,
                'telephone' => $telephone
            ];
            header("Location: inscription_vendeur.php");
            exit();
        }

        if ($nom && $prenom && $email && $motDePasse && $adresse) {

            $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);

            if ($check->rowCount() > 0) {

                $message = "<p class='error'>❌ Email déjà utilisé.</p>";

            } else {

                $hashedPassword = password_hash($motDePasse, PASSWORD_BCRYPT);

                $statut = ($role == 'vendeur') ? 'en_attente' : 'actif';

                if ($hasTelephoneColumn) {
                    $insert = $pdo->prepare(
                        "INSERT INTO users 
                        (nom, prenom, email, mdp, adresse, telephone, role, statut, date)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, CURDATE())"
                    );
                    $insert->execute([
                        $nom,
                        $prenom,
                        $email,
                        $hashedPassword,
                        $adresse,
                        $telephone,
                        $role,
                        $statut
                    ]);
                } else {
                    $insert = $pdo->prepare(
                        "INSERT INTO users 
                        (nom, prenom, email, mdp, adresse, role, statut, date)
                        VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE())"
                    );
                    $insert->execute([
                        $nom,
                        $prenom,
                        $email,
                        $hashedPassword,
                        $adresse,
                        $role,
                        $statut
                    ]);
                }

                $message = "<p class='success'>✅ Compte créé avec succès ! Vous pouvez vous connecter.</p>";
            }
        } else {
            $message = "<p class='error'>❌ Tous les champs obligatoires doivent être remplis.</p>";
        }
    }
}

# insertAdmin();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion / Inscription</title>
    <link rel="stylesheet" href="assets/css/Connexion.css">
    <script src="assets/js/script.js"></script>
</head>
<body>

<?= $message ?>


<div id="Connexion" class="Connexion">
    <h1>Connexion</h1>

    <form method="POST">
        <label>Email :</label>
        <input type="email" name="email" required>

        <label>Mot de passe :</label>
        <input type="password" name="mot_de_passe" required>

        <button type="submit" name="connexion">
            Se connecter
        </button>
    </form>

    <p style="text-align:center; margin-top:15px;">
        Pas encore de compte ?
        <a href="#" id="creerCompte">Créer un compte</a>
    </p>
</div>

<div id="Creation" class="questionnaire">
    <h1>Créer un compte</h1>

    <form method="POST">

        <label>Nom :</label>
        <input type="text" name="nom" required>

        <label>Prénom :</label>
        <input type="text" name="prenom" required>

        <label>Email :</label>
        <input type="email" name="email" required>

        <label>Mot de passe :</label>
        <input type="password" name="mot_de_passe" required>

        <label>Adresse :</label>
        <input type="text" name="adresse" required>

        <label>Téléphone :</label>
        <input type="text" name="telephone">

        <label>Choisissez votre rôle :</label>

        <div class="role-selection">
            <input type="radio" id="client" name="role" value="client" checked>
            <label for="client" class="role-card">Client</label>

            <input type="radio" id="livreur" name="role" value="livreur">
            <label for="livreur" class="role-card">Livreur</label>

            <input type="radio" id="vendeur" name="role" value="vendeur">
            <label for="vendeur" class="role-card">Vendeur</label>
        </div>


        <button type="submit" name="inscription">
            Créer le compte
        </button>

    </form>

    <p style="text-align:center; margin-top:15px;">
        Déjà un compte ?
        <a href="#" id="retourConnexion">Se connecter</a>
    </p>
</div>

</body>
</html>

<?php 

function insertUser(){
    try{
        $bdd = new PDO('mysql:host=localhost;dbname=bddeatime;charset=utf8', 
        'root', 
        '', 
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (Exception $e){
        die('Erreur : ' . $e->getMessage());
    }

    $mdp = "vendeur123";

    $hashedPassword = password_hash($mdp, PASSWORD_BCRYPT);

    $sqlQuery = "INSERT INTO users(nom,prenom,email,mdp,adresse,telephone,role,status, demande, statut) 
        VALUES (:nom, :prenom, :email, :mdp, :adresse, :telephone,:role,:status,:demande,:statut)";
    
    $insertRequete = $bdd->prepare($sqlQuery);


    $insertRequete->execute([
        'nom' => 'non',
        'prenom' => 'Victor',
        'email' => 'victor@eatime.fr',
        'mdp' => $hashedPassword,
        'adresse' => '28 rue des fleurs',
        'telephone' => "32568734",
        'role' => 'vendeur',
        'status' => 'actif',
        'demande' => 'accepte',
        'statut' => 'actif',
    ]);

    echo("user probably inserted!");

}


function insertAdmin(){
    try{
        $bdd = new PDO('mysql:host=localhost;dbname=bddeatime;charset=utf8', 
        'root', 
        '', 
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (Exception $e){
        die('Erreur : ' . $e->getMessage());
    }

    $mdp = "admin123";

    $hashedPassword = password_hash($mdp, PASSWORD_BCRYPT);

    $sqlQuery = "INSERT INTO users(nom,prenom,email,mdp,adresse,telephone,role, demande, statut) 
        VALUES (:nom, :prenom, :email, :mdp, :adresse, :telephone,:role,:demande,:statut)";
    
    $insertRequete = $bdd->prepare($sqlQuery);


    $insertRequete->execute([
        'nom' => 'admin',
        'prenom' => 'admin',
        'email' => 'admin2@eatime.fr',
        'mdp' => $hashedPassword,
        'adresse' => '23 rue de ladmin',
        'telephone' => "1",
        'role' => 'admin',
        'demande' => 'accepte',
        'statut' => 'actif',
    ]);

    echo("Admin probably inserted!");

}


?>