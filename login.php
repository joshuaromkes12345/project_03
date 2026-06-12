<?php require_once 'inc/header.php'; 

?>

<main id="login">
    <form action="autorisatie.php" method="post" class="login-form">
        <div class='forminput'>
            <label for="user">Gebruikersnaam:</label> <br>
            <input type="text" name="user" id="user" required>
        </div>

        <div class="forminput">
            <label for="pass">Wachtwoord:</label> <br>
            <input type="password" name="pass" id="pass" required>
        </div>

        <input id="submitbtn" name="submit" type="submit" value="Login">

    </form>
</main>
<?php require_once 'inc/footer.php';?>

