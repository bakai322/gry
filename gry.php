<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Gry komputerowe</title>
    <link rel="stylesheet" href="gry.css">
</head>
<body>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gry";
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Błąd połączenia: " . mysqli_connect_error());
}
?>
<header>
    <h1>Ranking gier komputerowych</h1>
</header>

<section id="lewa">
    <h3>Top 5 gier w tym miesiącu</h3>
    <ul>
        <?php
        $sql = "SELECT nazwa, punkty FROM gry ORDER BY punkty DESC LIMIT 5";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_array($result)) {
            echo "<li>" . $row['nazwa'] . " <span class='punkty'>" . $row['punkty'] . "</span></li>";
        }
        ?>
    </ul>

    <h3>Nasz sklep</h3>
    <a href="http://sklep.gry.pl">Tu kupisz gry</a>

    <h3>Stronę wykonał</h3>
    <p>TUTAJ SWÓJ PESEL</p>
</section>

<section id="srodek">
    <?php
    $sql = "SELECT id, nazwa, zdjecie FROM gry";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_array($result)) {
        echo "<div class='gra'>";
        echo "<img src='" . $row['zdjecie'] . "' alt='" . $row['nazwa'] . "' title='" . $row['id'] . "'>";
        echo "<p>" . $row['nazwa'] . "</p>";
        echo "</div>";
    }
    ?>
</section>
<section id="prawa">
    <h3>Dodaj nową grę</h3>

    <form method="POST">
        nazwa: <input type="text" name="nazwa"><br>
        opis: <input type="text" name="opis"><br>
        cena: <input type="number" name="cena"><br>
        zdjęcie: <input type="text" name="zdjecie"><br>
        <button type="submit" name="dodaj">DODAJ</button>
    </form>

    <?php
    if (isset($_POST['dodaj']) && !empty($_POST['nazwa'])) {
        $nazwa = $_POST['nazwa'];
        $opis = $_POST['opis'];
        $cena = $_POST['cena'];
        $zdjecie = $_POST['zdjecie'];

        $sql = "INSERT INTO gry (nazwa, opis, punkty, cena, zdjecie)
                VALUES ('$nazwa', '$opis', 0, '$cena', '$zdjecie')";

        mysqli_query($conn, $sql);
    }
    ?>
</section>
</body>
</html>