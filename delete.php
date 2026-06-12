<?php

session_start();

if (isset($_GET['artikel'])) {
    $artikel = $_GET['artikel'];

    foreach ($_SESSION['items'] as $key => &$item) {
        if ($item['artikelnaam'] == $artikel) {
            if ($item['aantal'] > 1) {
                $item['aantal'] -= 1;
            } else {
                unset($_SESSION['items'][$key]);
            }
            break;
        }
    }
    unset($item);
}

header("Location: kassa.php");
exit;

?>