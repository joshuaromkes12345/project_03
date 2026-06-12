
<footer>
    <p id="medewerker">medewerker: <?php echo isset($_SESSION['inlognaam']) ? $_SESSION['inlognaam'] : ''; ?></p>
    <p id="tijd"></p>



</footer>
<script>
    const tijd = document.getElementById('tijd');
    const days = ["Zondag", "Maandag", "Dinsdag", "Woensdag", "Donderdag", "Vrijdag", "Zaterdag"];

    function updateTijd() {
        const now = new Date();
        const dayName = days[now.getDay()];
        const uur = now.getHours().toString().padStart(2, '0');
        const minuten = now.getMinutes().toString().padStart(2, '0');

        tijd.innerHTML = `${dayName}: ${uur}:${minuten}`;
    }

    updateTijd();
    const now = new Date();
    const delay = (60 - now.getSeconds()) * 1000;

    setTimeout(() => {
        updateTijd();
        setInterval(updateTijd, 60000);
    }, delay);
</script>   

</body>
</html>