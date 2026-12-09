<?php
$conn = new mysqli("localhost", "root", "", "hodowla");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql1 = "SELECT rasa FROM rasy";
$zapytanie1 = $conn->query($sql1);

$sql2 = "SELECT DISTINCT s.data_ur as data_ur, s.miot as miot, r.rasa as rasa FROM swinki s JOIN rasy r ON s.rasy_id = r.id WHERE r.id=1";
$zapytanie2 = $conn->query($sql2);

$sql3 = "SELECT imie, cena, opis from swinki where rasy_id=1";
$zapytanie3 = $conn->query($sql3);

?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hodowlan świnek morskich</title>
    <link rel="stylesheet" href="styl.css">
</head>

<body>
    <header>
        <h1>Hodowla śinek morskich - zamów świnkowe maluszki</h1>
    </header>
    <section id="lewe">
        <menu>
            <a href="peruwianka.php">Rasa Peruwianka</a>
            <a href="american.php">Rasa American</a>
            <a href="crested.php">Rasa Crested</a>
        </menu>
        <main>
            <img src="peruwianka.jpg" alt="Świnka morska rasy peruwianka">
            <?php
            while ($row = $zapytanie2->fetch_assoc()) {
                echo "<h2>Rasa: " . $row['rasa'] . "</h2>";
                echo "<p>Data urodzenia: " . $row['data_ur'] . "</p>";
                echo "<p>Oznaczenie miotu: " . $row['miot'] . "</p>";
            }
            ?>
            <hr>
            <h2>Świnki w tym miocie</h2>
            <?php
            while ($row = $zapytanie3->fetch_assoc()) {
                echo "<h3>" . $row['imie'] . " - " . $row['cena'] . "zł</h3>";
                echo "<p>" . $row['opis'] . "</p>";
            }
            ?>
        </main>
    </section>
    <section id="prawy">
        <h3>Poznaj wszystkie rasy świnek morskich</h3>
        <ol>
            <?php
            while ($row = $zapytanie1->fetch_assoc()) {
                echo "<li>" . $row['rasa'] . "</li>";
            }
            ?>
        </ol>
    </section>
    <footer>
        <p>Stronę wykonał: Maciej Czarnecki</p>
    </footer>
</body>

</html>