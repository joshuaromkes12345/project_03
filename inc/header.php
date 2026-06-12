<?php 
session_start();
require_once __DIR__ . '/database.php';

$file = str_replace(dirname($_SERVER['PHP_SELF']). '/','',$_SERVER['PHP_SELF'] );
$ingelogd = isset($_SESSION['ingelogd']) ? $_SESSION['ingelogd'] : false;

if (($file != 'login.php') AND ($file != 'autorisatie.php')){
    if (!$ingelogd) {
    session_destroy();
    header('location: login.php');
    exit();
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DeKruidenier</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <a href="index.php"><img src="afbeeldingen/hoorncode.png" alt="Hoorncode Logo"></a>
    <?php 
    if (isset($_SESSION['rol'])) {
        if ($_SESSION['rol'] === 'beheerder') {
             echo '<nav>
                <a href="kassa.php">kassa</a>
                <a href="catalogus.php">catalogus</a>
                <div class="dropdown">
                    <button class="dropbtn">Beheer</button>
                    <div class="dropdown-content">
                        <a href="import.php">vooraad import</a>
                        <a href="vooraadbeheer.php">Vooraadbeheer</a>
                    </div>
                </div>
            </nav>';
        } else {
            echo '<nav>
                <a href="kassa.php">kassa</a>
                <a href="catalogus.php">catalogus</a>
            </nav>';
        }
    }
    ?>
    
    <?php if (isset($_SESSION['ingelogd'])): ?>
        <a id="uitloggen" href="logout.php">uitloggen</a>
    <?php endif; ?>
</header>