<?php
require_once 'inc/header.php';

if ($_SESSION['rol'] != 'beheerder') {
    header('location:index.php');
    exit;
}

$count = 0;
$error = '';

if (isset($_FILES['bestand']) && $_FILES['bestand']['error'] == 0) {
    $file = fopen($_FILES['bestand']['tmp_name'], 'r');
    
    $header = fgetcsv($file, 0, ';');
    $requiredColumns = ['product_id', 'naam', 'aantal'];
    $missingColumns = array_diff($requiredColumns, $header);

    if (!empty($missingColumns)) {
        $error = "CSV mist de volgende kolommen: " . implode(', ', $missingColumns);
    } else {
        while (($row = fgetcsv($file, 0, ';')) !== false) {
            $product_id = $row[0];
            $naam = $row[1];
            $aantal = $row[2];

            $query = "UPDATE voorraad 
                    SET hoeveelheid = hoeveelheid + :aantal 
                    WHERE artikel_id = :product_id";

            $stmt = $pdo->prepare($query);
            $stmt->execute([
                ':aantal' => $aantal,
                ':product_id' => $product_id
            ]);

            $count++;
        }
    }
    fclose($file);
}
?>

<main id="import">
    <section class="import_sect">
        <form method="post" enctype="multipart/form-data">
            <input type="file" accept=".csv" name="bestand" required>
    </section>
    <section class="import_sect">
        <h4>Bestands vereisten:</h4>
        <ul>
            <li>kolommen: product_id, naam, aantal</li>
            <li>Bestandstype: .csv</li>
            <li>encoding: utf8</li>
        </ul>
        <input type="submit" value="submit" class="import_knop" name="bestand_submit">
        </form>
    </section>
    <section>

        <?php if (!empty($error)) : ?>
            <p style="color:red;"><?= $error ?></p>
        <?php endif; ?>

        <?php
        if ($count > 0) {
            echo "<p>Resultaat: $count producten bijgewerkt</p>";
        }
        ?>
    </section>
</main>



<?php require_once 'inc/footer.php'; ?>