<?php
include 'inc/header.php';

if (isset($_POST['submit'])) {

    $inlognaam = $_POST['user'];
    $wachtwoord = $_POST['pass'];

    $query = "SELECT gebruikers.id, gebruikers.naam, gebruikers.wachtwoord, rollen.rol AS rolnaam
              FROM gebruikers
              INNER JOIN rollen ON gebruikers.rol_id = rollen.id
              WHERE naam = :inlognaam AND wachtwoord = :wachtwoord";

    $stmt = $pdo->prepare($query);
    $stmt->execute([
        ':inlognaam' => $inlognaam,
        ':wachtwoord' => $wachtwoord
    ]);

    if ($stmt->rowCount() == 1) {
        $row = $stmt->fetch();
        $_SESSION['inlognaam'] = $inlognaam;
        $_SESSION['rol'] = $row['rolnaam'];
        $_SESSION['ingelogd'] = true;

        header("Location: index.php");
        exit();
    } else {
        header("Location: login.php?fout=1");
        exit();
    }

} else {
    header("Location: login.php");
    exit();
}

include 'inc/footer.php';
?>