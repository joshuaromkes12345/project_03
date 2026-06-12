<?php 
require_once 'inc/header.php';




$query = "SELECT naam FROM categorie";
$stmt = $pdo->prepare($query);
$stmt->execute();
$categorieen = $stmt->fetchAll();

if (isset($_GET['categorie'])) {
    $query = "
        SELECT artikelen.naam, artikelen.artikelnummer, artikelen.prijs, categorie.naam AS groep
        FROM artikelen
        JOIN categorie ON artikelen.artikelgroep = categorie.id
        WHERE categorie.naam = :categorie
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':categorie' => $_GET['categorie']]);
} else {
    $query = "
        SELECT artikelen.naam, artikelen.artikelnummer, artikelen.prijs, categorie.naam AS groep
        FROM artikelen
        JOIN categorie ON artikelen.artikelgroep = categorie.id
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
echo '<a href="catalogus.php">alles</a>';
echo '</li>';
echo '</ul>';
echo '</nav>';

echo '<section id=catalogus>';   
foreach ($artikelen as $artikel) {
    echo '<p class="artikel"> '. $artikel['naam'] .' <br> '.$artikel['artikelnummer'].'<br> '.$artikel['groep'].'<br> €'.$artikel['prijs'].'';
    
}
echo '</section>';

require_once 'inc/footer.php';
?>