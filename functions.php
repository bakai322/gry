<?php
$a = 5;
$servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "gry";
$polaczenie = mysqli_connect("localhost", "root", "", "gry");

if (!$polaczenie) {
    echo "Błąd połączenia z bazą";
}


?>