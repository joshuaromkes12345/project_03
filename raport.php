<?php
include_once 'inc/header.php';


try {
    $order_id = $_GET['order_id'];      

    $stmt = $pdo->prepare("SELECT * FROM orderregels WHERE order_id = ?");
    $stmt->execute([$order_id]);

    $totaal_excl = 0;
    $totaal_btw = 0;

    echo "<h2>Kassabon</h2>";
    echo "<table border='1' cellpadding='3'>";
    echo "<tr>
            <th>Product</th>
            <th>Prijs</th>
            <th>Aantal</th>
            <th>BTW</th>
            <th>Totaal</th>
          </tr>";

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $prijs = $row['prijs'];
        $aantal = $row['aantal'];
        $btw = $row['btw_percentage'];

        $totaal = $prijs * $aantal;
        $btw_bedrag = $totaal * ($btw / 100);

        $totaal_excl = $totaal - $btw_bedrag ;
        $totaal_btw += $btw_bedrag;

        echo "<tr>";
        echo "<td>".$row['naam']."</td>";
        echo "<td>€".number_format($prijs, 2)."</td>";
        echo "<td>".$aantal."</td>";
        echo "<td>".$btw."%</td>";
        echo "<td>€".number_format($totaal, 2)."</td>";
        echo "</tr>";
    }

    $totaal_incl = $totaal_excl + $totaal_btw;

    echo "</table><br>";
    echo "Totaal excl BTW: €".number_format($totaal_excl, 2)."<br>";
    echo "BTW: €".number_format($totaal_btw, 2)."<br>";
    echo "<b>Totaal incl BTW: €".number_format($totaal_incl, 2)."</b> <br> <br> <br> <br> <br>";

    echo '<a href=kassa.php id="terugnaarkassa">Kassa</a> ';

} catch(PDOException $e) {
    echo "Fout: " . $e->getMessage();
}
include_once 'inc/footer.php'
?>