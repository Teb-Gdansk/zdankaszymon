<?php
function skrypt1($conn)
{
    $wynik = mysqli_query($conn, "SELECT id, nazwa FROM smok ORDER BY nazwa");
    while ($row = mysqli_fetch_assoc($wynik)) {
        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['nazwa']) . '</option>';
    }
}

function skrypt2($conn, $id)
{
    $id = intval($id);
    $wynik = mysqli_query($conn, "SELECT nazwa, dlugosc, szerokosc FROM smok WHERE id = $id");
    while ($row = mysqli_fetch_assoc($wynik)) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['nazwa']) . '</td>';
        echo '<td>' . htmlspecialchars($row['dlugosc']) . '</td>';
        echo '<td>' . htmlspecialchars($row['szerokosc']) . '</td>';
        echo '</tr>';
    }
}

$conn = mysqli_connect('localhost', 'root', '', 'smoki');
mysqli_set_charset($conn, 'utf8');
?>
<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title>Smoki</title>
    <link rel="stylesheet" href="styl.css">
    <script>
        function pokazSekcje(nr) {
            document.getElementById('sekcja1').style.display = 'none';
            document.getElementById('sekcja2').style.display = 'none';
            document.getElementById('sekcja3').style.display = 'none';
            document.getElementById('sekcja' + nr).style.display = 'block';
        }
    </script>
</head>

<body>

    <header>
        <h2>Poznaj smoki!</h2>
    </header>

    <nav>
        <div onclick="pokazSekcje(1)">Baza</div>
        <div onclick="pokazSekcje(2)">Opisy</div>
        <div onclick="pokazSekcje(3)">Galeria</div>
    </nav>

    <main>

        <section id="sekcja1">
            <h3>Baza Smoków</h3>
            <form method="post" action="smoki.php">
                <select name="id_smoka">
                    <?php skrypt1($conn); ?>
                </select>
                <input type="submit" value="Szukaj">
            </form>
            <table>
                <tr>
                    <th>Nazwa</th>
                    <th>Długość</th>
                    <th>Szerokość</th>
                </tr>
                <?php
                if (isset($_POST['id_smoka'])) {
                    skrypt2($conn, $_POST['id_smoka']);
                }
                ?>
            </table>
        </section>

        <section id="sekcja2" style="display:none;">
            <h3>Opisy smoków</h3>
            <dl>
                <dt>Smok Wawelski</dt>
                <dd>Legendarny smok z Krakowa, zamieszkujący jaskinię pod Wawelem.</dd>
                <dt>Smok czerwony</dt>
                <dd>Groźny smok o czerwonych łuskach, znany z licznych legend.</dd>
                <dt>Smok wielki</dt>
                <dd>Największy znany smok, zamieszkujący tereny górskie.</dd>
            </dl>
        </section>

        <section id="sekcja3" style="display:none;">
            <h3>Galeria</h3>
            <img src="smok1.jpg" alt="Smok czerwony">
            <img src="smok2.jpg" alt="Smok wielki">
            <img src="smok3.jpg" alt="Skrzydlaty łaciaty">
        </section>

    </main>

    <footer>
        <p>Stronę opracował: <?php echo $_SESSION['numer_zdajacego'] ?? 'NUMER_ZDAJĄCEGO'; ?></p>
    </footer>

</body>

</html>