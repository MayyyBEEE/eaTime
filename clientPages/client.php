<?php
session_start();

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=bddeatime;charset=utf8",
        "root", "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['passer_commande'])) {
    if (!isset($_SESSION['user_id'])) {
        die("Erreur : Utilisateur non connecté.");
    }

    $restaurant_id = (int)$_POST['restaurant_id'];
    $adresse_liv   = trim($_POST['adresse_livraison']);
    $items         = json_decode($_POST['items'], true);
    
    $total = 0;
    if (is_array($items)) {
        foreach ($items as $item) {
            $total += $item['prix'] * $item['qte'];
        }
    }

    $stmt = $pdo->prepare("
        INSERT INTO commandes (user_id, restaurant_id, adresse_livraison, statut, total, date_commande)
        VALUES (?, ?, ?, 'en attente', ?, CURDATE())
    ");
    $stmt->execute([$_SESSION['user_id'], $restaurant_id, $adresse_liv, $total]);
    
    header("Location: mesCommandes.php");
    exit();
}

// GÉOLOCALISATION (Nominatim)
$adresse_fixe = "15 rue Neuve des Carmes, Limoges";
if (!isset($_SESSION['user_lat'])) {
    $url = "https://nominatim.openstreetmap.org/search?q=" . urlencode($adresse_fixe) . "&format=json&limit=1";
    $ctx = stream_context_create(["http" => ["header" => "User-Agent: EaTimeProject/1.0\r\n"]]);
    $json = @file_get_contents($url, false, $ctx);
    $data = json_decode($json, true);
    if (!empty($data[0])) {
        $_SESSION['user_lat'] = $data[0]['lat'];
        $_SESSION['user_lon'] = $data[0]['lon'];
    }
}
$user_lat = $_SESSION['user_lat'] ?? null;
$user_lon = $_SESSION['user_lon'] ?? null;

$menu_par_restaurant = [];

$plats_query = $pdo->query("SELECT id, nom, description, prix, image, restaurant_id FROM nourritures ORDER BY nom ASC");
while ($row = $plats_query->fetch()) {
    $menu_par_restaurant[$row['restaurant_id']]['plats'][] = [
        'id'          => $row['id'],
        'nom'         => $row['nom'],
        'description' => $row['description'],
        'prix'        => (float)$row['prix'],
        'image'       => $row['image']
    ];
}

// Récupération boissons
$boissons_query = $pdo->query("
    SELECT b.id, b.nom, b.description, b.prix, b.image, m.restaurant_id
    FROM boissons b JOIN menus m ON m.boisson = b.id
    GROUP BY b.id, m.restaurant_id ORDER BY b.nom ASC
");
while ($row = $boissons_query->fetch()) {
    $menu_par_restaurant[$row['restaurant_id']]['boissons'][] = [
        'id'          => $row['id'],
        'nom'         => $row['nom'],
        'description' => $row['description'],
        'prix'        => (float)$row['prix'],
        'image'       => $row['image']
    ];
}

$infos_restaurants = [];
$restos_all = $pdo->query("SELECT id, nom, adresse, image FROM restaurants")->fetchAll();
foreach ($restos_all as $r) {
    $infos_restaurants[$r['id']] = [
        'nom'     => $r['nom'],
        'adresse' => $r['adresse'],
        'image'   => $r['image']
    ];
}


function renderRestaurantCard($r) {
    $img = !empty($r['image']) ? '../assets/img/' . htmlspecialchars($r['image']) : '../assets/img/default_resto.jpg';
    $nom = htmlspecialchars($r['nom']);
    $adr = htmlspecialchars($r['adresse']);
    $dist = isset($r['distance']) ? '<strong>' . round($r['distance'], 2) . ' km</strong> · ' : '';
    $prix = isset($r['prix_moyen']) ? $r['prix_moyen'] . '€ moy.' : '';

    echo '<div class="cadre_restaurant">';
    echo '<img src="' . $img . '" alt="' . $nom . '">';
    echo '<h3>' . $nom . '</h3>';
    echo '<p><i class="fas fa-map-marker-alt"></i> ' . $adr . '</p>';
    echo '<p>' . $dist . $prix . '</p>';
    echo '<button class="btn-voir-menu" onclick="ouvrirDialog(' . $r['id'] . ')">Voir le menu</button>';
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EaTime - Accueil</title>
    <link rel="stylesheet" href="../assets/css/styleClient.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<?php include('Header.php'); ?>

<nav class="navigation-Client">
    <ul>
        <li><a href="client.php" class="onglet-actif">Accueil</a></li>
        <li><a href="mesCommandes.php">Mes Commandes</a></li>
        <li><a href="monCompte.php">Mon Compte</a></li>
    </ul>
</nav>

<main>
    <nav class="navigation-continent">
        <ul>
            <li><a href="asiatique.php">Asiatique</a></li>
            <li><a href="europeen.php">Européen</a></li>
            <li><a href="africain.php">Africain</a></li>
            <li><a href="americain.php">Américain</a></li>
        </ul>
    </nav>
    <hr><br>

    <section>
        <h1 class="text">Restaurants à proximité</h1>
        <div class="cadre_restaurants">
        <?php
        if ($user_lat && $user_lon) {
            $stmt = $pdo->prepare("
                SELECT id, nom, adresse, prix_moyen, image,
                    (6371 * acos(
                        cos(radians(:lat)) * cos(radians(latitude)) *
                        cos(radians(longitude) - radians(:lon)) +
                        sin(radians(:lat)) * sin(radians(latitude))
                    )) AS distance
                FROM restaurants
                WHERE latitude IS NOT NULL AND longitude IS NOT NULL
                HAVING distance < 20
                ORDER BY distance ASC
                LIMIT 5
            ");
            $stmt->execute(['lat' => $user_lat, 'lon' => $user_lon]);
            $proches = $stmt->fetchAll();
            if ($proches) {
                foreach ($proches as $r) renderRestaurantCard($r);
            } else {
                echo '<p style="padding:20px;color:#888">Aucun restaurant à moins de 20km.</p>';
            }
        } else {
            echo '<p style="padding:20px;color:#888">Localisation indisponible.</p>';
        }
        ?>
        </div>
    </section>

    <br><hr><br>

    <section>
        <h2 class="text">Restaurants les moins chers</h2>
        <div class="cadre_restaurants">
        <?php
        $moins_chers = $pdo->query("SELECT * FROM restaurants ORDER BY prix_moyen ASC LIMIT 5")->fetchAll();
        foreach ($moins_chers as $r) renderRestaurantCard($r);
        ?>
        </div>
    </section>

    <br><hr><br>

    <section>
        <h3 class="text">Tous les restaurants</h3>
        <div class="cadre_restaurants">
        <?php
        $tous = $pdo->query("SELECT * FROM restaurants ORDER BY nom ASC")->fetchAll();
        foreach ($tous as $r) renderRestaurantCard($r);
        ?>
        </div>
    </section>
</main>

<dialog id="dialogMenu">
    <div class="dlg-header">
        <img id="dlgImg" src="" alt="Restaurant">
        <div>
            <h2 id="dlgNom"></h2>
            <p id="dlgAdresse"></p>
        </div>
        <button class="dlg-fermer" onclick="document.getElementById('dialogMenu').close()">✕</button>
    </div>

    <div class="dlg-corps" id="dlgCorps"></div>

    <div class="dlg-pied" id="dlgPied">
        <div class="dlg-recap" id="dlgRecap">
            <span class="recap-vide">Aucun article sélectionné</span>
        </div>
        <div class="dlg-total">
            <span>Total :</span>
            <strong id="dlgTotal">0.00 €</strong>
        </div>
        <input type="text" class="dlg-input" id="dlgAdresseLiv"
               placeholder="Votre adresse de livraison...">
        <button class="dlg-btn-commander" id="dlgBtnCmd" onclick="validerCommande()">
            Commander
        </button>
    </div>
</dialog>

<form id="formCmd" method="POST" action="client.php" style="display:none">
    <input type="hidden" name="passer_commande"   value="1">
    <input type="hidden" name="restaurant_id"     id="fResto">
    <input type="hidden" name="adresse_livraison" id="fAdresse">
    <input type="hidden" name="items"             id="fItems">
</form>

<script>
    const RESTOS = <?= json_encode($infos_restaurants, JSON_UNESCAPED_UNICODE) ?>;
    const MENUS  = <?= json_encode($menu_par_restaurant, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="../assets/js/scriptClient.js"></script>

</body>
</html>