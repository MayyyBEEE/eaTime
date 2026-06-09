<?php
session_start();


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

$user_lat = null;
$user_lon = null;
$source_localisation = "Non définie";
$restaurants_proches = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['adresse_client'])) {
    // Coordonnées de test (Limoges)
    $user_lat = 45.8336;
    $user_lon = 1.2611;

    $_SESSION['user_adresse'] = $_POST['adresse_client'];
    $source_localisation = "Adresse saisie";
}


if ($user_lat && $user_lon) {
    $sql = "
    SELECT 
        id, nom, adresse, prix_moyen, image, latitude, longitude,
        (
            6371 * acos(
                cos(radians(:user_lat)) *
                cos(radians(latitude)) *
                cos(radians(longitude) - radians(:user_lon)) +
                sin(radians(:user_lat)) *
                sin(radians(latitude))
            )
        ) AS distance
    FROM restaurants
    WHERE latitude IS NOT NULL AND longitude IS NOT NULL
    HAVING distance < 50 
    ORDER BY distance ASC
    LIMIT 5
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'user_lat' => $user_lat,
        'user_lon' => $user_lon
    ]);

    $restaurants_proches = $stmt->fetchAll();
}

$stmt = $pdo->query("SELECT * FROM restaurants ORDER BY prix_moyen ASC LIMIT 5");
$restaurants_cheap = $stmt->fetchAll();


$stmt = $pdo->query("SELECT * FROM restaurants");
$restaurants_all = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>EaTime - Accueil</title>
    <link rel="stylesheet" href="assets/css/accueil.css">
</head>

<body>


<header class="header">
    <div class="logo">EaTime</div>

    <nav>
        <a href="#">Accueil</a>
        <a href="#">Restaurants</a>
        <a href="#">À propos</a>
    </nav>

    <a href="connexion.php" class="btn-connexion">Connexion</a>
</header>

<!-- HERO -->
<section class="hero">
    <h1>Commandez vos plats préférés</h1>
    <p>Livrés rapidement chez vous</p>

    <form method="POST" class="search-bar">
        <input type="text" name="adresse_client"
            placeholder="<?php echo isset($_SESSION['user_adresse']) ? htmlspecialchars($_SESSION['user_adresse']) : 'Entrez votre adresse...'; ?>"
            required>
        <button type="submit">Trouver</button>
    </form>
</section>


<section class="categories">
    <div>🍜 Asiatique</div>
    <div>🍝 Européen</div>
    <div>🌶 Africain</div>
    <div>🍔 Américain</div>
    <div>🥗 Végétarien</div>
</section>


<section class="section">
    <h2>Restaurants proches 
        <span>(<?php echo htmlspecialchars($source_localisation); ?>)</span>
    </h2>

    <div class="grid">
        <?php if (!empty($restaurants_proches)) {
            foreach ($restaurants_proches as $r) {
                $img = !empty($r['image']) ? 'assets/img/' . htmlspecialchars($r['image']) : 'assets/img/default_resto.jpg';

                echo "
                <div class='card'>
                    <img src='$img'>
                    <h3>{$r['nom']}</h3>
                    <p>{$r['adresse']}</p>
                    <span>".round($r['distance'],2)." km</span>
                </div>
                ";
            }
        } else {
            echo "<p>Aucun restaurant proche</p>";
        }
        ?>
    </div>
</section>


<section class="section">
    <h2>Les moins chers</h2>

    <div class="grid">
        <?php foreach ($restaurants_cheap as $r) {
            $img = !empty($r['image']) ? 'assets/img/' . htmlspecialchars($r['image']) : 'assets/img/default_resto.jpg';

            echo "
            <div class='card'>
                <img src='$img'>
                <h3>{$r['nom']}</h3>
                <p>{$r['prix_moyen']} €</p>
            </div>
            ";
        } ?>
    </div>
</section>


<section class="section">
    <h2>Tous les restaurants</h2>

    <div class="grid">
        <?php foreach ($restaurants_all as $r) {
            $img = !empty($r['image']) ? 'assets/img/' . htmlspecialchars($r['image']) : 'assets/img/default_resto.jpg';

            echo "
            <div class='card'>
                <img src='$img'>
                <h3>{$r['nom']}</h3>
                <p>{$r['adresse']}</p>
                <p>{$r['prix_moyen']} €</p>
            </div>
            ";
        } ?>
    </div>
</section>

</body>
</html>