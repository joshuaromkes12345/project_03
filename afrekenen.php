<?php
include_once 'inc/header.php';

if (!isset($_SESSION['items']) || count($_SESSION['items']) == 0) {
    echo "Geen producten om af te rekenen!";
    header("refresh:2; url=kassa.php");
    exit();
}

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO orders (datum) VALUES (NOW())");
    $stmt->execute();
    $order_id = $pdo->lastInsertId();
    $stmtOrder = $pdo->prepare("
        INSERT INTO orderregels
        (order_id, artikelnummer, naam, prijs, aantal, btw_percentage)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmtVoorraad = $pdo->prepare("
        UPDATE voorraad
        SET hoeveelheid = hoeveelheid - ?
        WHERE artikel_id = ?
        AND hoeveelheid >= ?
    ");

    foreach ($_SESSION['items'] as $item) {

        $stmtVoorraad->execute([
            $item['aantal'],
            $item['id'],
            $item['aantal']
        ]);

        if ($stmtVoorraad->rowCount() == 0) {
            throw new Exception("Niet genoeg voorraad voor " . $item['artikelnaam']);
        }
        $stmtOrder->execute([
            $order_id,
            $item['artikelnummer'],
            $item['artikelnaam'],
            $item['prijs'],
            $item['aantal'],
            $item['percentage']
        ]);
    }

    $pdo->commit();
    unset($_SESSION['items']);
    header("Location: raport.php?order_id=" . $order_id);
    exit();

} catch (Exception $e) {
    $pdo->rollBack();
    echo "Fout: " . $e->getMessage();
}


include_once 'inc/footer.php'
?>