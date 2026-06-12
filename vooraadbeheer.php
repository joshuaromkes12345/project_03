<?php 

include_once 'inc/header.php';

if ($_SESSION['rol'] != 'beheerder') {
    header('location:index.php');
    exit;
}

$query = "SELECT naam FROM categorie";
$stmt = $pdo->prepare($query);
$stmt->execute();
$categorieen = $stmt->fetchAll();

if (isset($_GET['categorie'])) {
    $query = "
        SELECT artikelen.naam, artikelen.artikelnummer, voorraad.hoeveelheid, categorie.naam AS groep
        FROM artikelen
        JOIN categorie ON artikelen.artikelgroep = categorie.id
        JOIN voorraad ON  voorraad.artikel_id = artikelen.id
        WHERE categorie.naam = :categorie
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':categorie' => $_GET['categorie']]);
} else {
    $query = "
        SELECT artikelen.naam, artikelen.artikelnummer, voorraad.hoeveelheid, categorie.naam AS groep
        FROM artikelen
        JOIN categorie ON artikelen.artikelgroep = categorie.id
        JOIN voorraad ON  voorraad.artikel_id = artikelen.id
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
}

$artikelen = $stmt->fetchAll();

echo '<nav class="categorie">';
echo '<ul>';

foreach ($categorieen as $categorie) {
    echo '<li class="categorie_button">';
    echo '<a href="?categorie=' . $categorie['naam'] . '">';
    echo $categorie['naam'];
    echo '</a>';
    echo '</li>';
}
echo '<li class="categorie_button">';
echo '<a href="vooraadbeheer.php">alles</a>';
echo '</li>';
echo '</ul>';
echo '</nav>';

echo '<h3>product vooraden:</h3> <br>'; 
echo '<section id="vooraden">';

foreach ($artikelen as $artikel) {
    echo '<div class="voorraad">';
        echo $artikel['naam'] . ' ';
        echo $artikel['artikelnummer'] . '  ';
        echo $artikel['groep'] . ' x';
        echo $artikel['hoeveelheid'] . ' <br>';
    echo '</div>';
}

echo '</section>';


include_once 'inc/footer.php'; ?>