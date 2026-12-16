<?php
$conn = new mysqli("localhost", "root", "", "samochody");

$zapytanie1 = $conn->query("SELECT p.marka as marka, p.model as model, p.cena as cena, k.nazwa as nazwa, k.doplata as doplata FROM pojazdy p JOIN kolory k ON p.kolor=k.id WHERE model='alfa'");
$zapytanie2 = $conn->query("SELECT marka,model,cena FROM pojazdy ORDER BY RAND() LIMIT 2");

$conn->close();
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfigurator samochodów</title>
    <link rel="stylesheet" href="styl.css">
</head>

<body>
    <header>
        <h1>Serwis konfiguracji samochodów</h1>
    </header>
    <nav>
        <h2>Samochody</h2>
        <h2>Konfigurator</h2>
        <h2>Kontakt</h2>
    </nav>
    <main>
        <section id="lewa">
            <table>
                <?php
                while ($row = $zapytanie1->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['marka'] . "</td>";
                    echo "<td>" . $row['model'] . "</td>";
                    echo "<td>" . $row['nazwa'] . "</td>";
                    echo "<td>" . $row['cena'] . "</td>";
                    echo "</tr>";
                }
                ?>
            </table>
        </section>
        <section id="srodkowa">
            <table>
                <tr>
                    <th>Konfiguracja</th>
                    <th colspan="2">Cena</th>
                </tr>
                <tr>
                    <td colspan="3"><img src="a1.jpg" alt="Konfiguracja 1"></td>
                </tr>
                <?php
                $rows = [];
                while ($row = $zapytanie2->fetch_assoc()) {
                    $rows[] = $row;
                }
                echo "<tr>";
                echo "<td> " . $rows[0]['marka'] . "</td>";
                echo "<td> " . $rows[0]['model'] . "</td>";
                echo "<td> " . $rows[0]['cena'] . "</td>";
                echo "</tr>";
                echo "<tr>";
                echo "<td> " . $rows[0]['marka'] . "</td>";
                echo "<td> " . $rows[0]['model'] . "</td>";
                echo "<td> " . $rows[0]['cena'] . "</td>";
                echo "</tr>";
                ?>
                <tr>
                    <td colspan="3"><img src="a2.jpg" alt="Konfiguracja 2"></td>
                </tr>
                <?php

                echo "<tr>";
                echo "<td> " . $rows[1]['marka'] . "</td>";
                echo "<td> " . $rows[1]['model'] . "</td>";
                echo "<td> " . $rows[1]['cena'] . "</td>";
                echo "</tr>";
                echo "<tr>";
                echo "<td> " . $rows[1]['marka'] . "</td>";
                echo "<td> " . $rows[1]['model'] . "</td>";
                echo "<td> " . $rows[1]['cena'] . "</td>";
                echo "</tr>";
                ?>
            </table>
        </section>
        <section id="prawa">
            <h3>111 222 444</h3>
            <img src="a3.png" alt="Samochód">
        </section>
    </main>
    <footer>
        <p>Stronę wykonał: Maciej Czarnecki</p>
    </footer>
</body>

</html>