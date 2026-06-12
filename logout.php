<?php

include 'inc/header.php';

session_destroy();
session_unset();

header('location: login.php');
exit();

include 'inc/footer.php';
?>