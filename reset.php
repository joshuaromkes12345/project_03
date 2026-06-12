<?php

session_start();
unset($_SESSION['items']); // verwijdert alleen de kassa
header("Location: kassa.php");
exit();

?>