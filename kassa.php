<?php
include_once 'inc/header.php';

$items = [];

if (isset($_POST['fbarcode'])) {
    $barcode = $_POST['fbarcode'];

    $query = "SELECT 
                artikelen.id,
                artikelen.artikelnummer,
                artikelen.naam AS artikelnaam,
                categorie.naam AS categorienaam,
                btw.percentage,
                artikelen.prijs
              FROM artikelen
              INNER JOIN btw ON artikelen.btw_id = btw.id
              INNER JOIN categorie ON artikelen.artikelgroep = categorie.id
              WHERE artikelen.artikelnummer = :barcode;";

    $stmt = $pdo->prepare($query);
    $stmt->execute([':barcode' => $barcode]);

    if ($stmt->rowCount() == 1) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!isset($_SESSION['items'])) {
            $_SESSION['items'] = [];
        }

        $found = false;

        foreach ($_SESSION['items'] as &$item) {
            if ($item['artikelnummer'] === $row['artikelnummer']) {
                $item['aantal'] += 1;
                $found = true;
                break;
            }
        }
        unset($item);

        if (!$found) {
            $row['aantal'] = 1;
            $_SESSION['items'][] = $row;
        }

    } else {
        $error = "Barcode niet gevonden!";
    }
}

?>


<main class="kassa">
    <section id='scanned'>
        <div id="gescanned">
            <h4 id="scannertitel"><b>gescanned:</b></h4>
            <?php 
            $totaal = 0;
            if (isset($_SESSION['items'])){
                foreach ($_SESSION['items'] as $item) {
                    echo $item['aantal'] . "x " . $item['artikelnaam'] . " " . $item['prijs'] . " € 
                        <a href='delete.php?artikel=" . urlencode($item['artikelnaam']) . "'><b>---</b></a> <br>";
                    $totaal += $item['prijs'] * $item['aantal'];
                }
            }
            ?>
        </div>
        <div id="totaal">
            <?php
            echo "<br>totaal: " . $totaal . " €";
            ?>
        </div>
        <div id="afrekendiv">
            <a id="afrekenenknop" href="afrekenen.php">afrekenen</a>
        </div>
    </section>
    <section id="barcode">
        <form action="kassa.php" method="post">
            <label for="fbarcode"><h3>Barcode:</h3></label>
            <input type="text" name="fbarcode" id="fbarcode" required> <br>
            <input type="submit" value="voeg toe" id="scan">
        </form>
    </section>
    <section id="reset">
        <a href="reset.php" id="reset_knop">Reset</a>
    </section>

<?php include_once 'inc/footer.php' ?>



