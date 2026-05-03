<?php
include "db.php";
include "Status.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Julian</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/@hotwired/turbo@7.3.0/dist/turbo.es2017-umd.js"></script>
</head>
<body>
    <div class="boven">
        <div class="container1">
            <h2>Persoon toevoegen</h2>

            <form action="add.php" method="POST" data-turbo-frame="klanten_tabel">
                <input type="text" name="naam" placeholder="Naam" required><br><br>
                <input type="text" name="achternaam" placeholder="Achternaam" required><br><br>
                <input type="date" name="geboortedatum" required><br><br>
                <input type="text" name="telefoonnummer" placeholder="Telefoonnummer" required><br><br>
                
                <select name="status" required>
                <?php foreach(Status::cases() as $status): ?>
                    <option value="<?= $status->value ?>">
                        <?= $status->value ?>
                    </option>
                <?php endforeach; ?>
            </select>

                <button type="submit" name="submit">Toevoegen</button>
            </form>
        </div>
    </div>

    <div class="onder">

        <div class="container2">
            <turbo-frame id="klanten_tabel" src="tabel.php">
            </turbo-frame>
        </div>
        <div class="container3">
            <h1>Filter</h1>

            <form method="GET" action="tabel.php" data-turbo-frame="klanten_tabel">

                <input type="text" name="zoeknaam" placeholder="Naam">

                <select name="status">
                    <option value="">Alle statussen</option>
                    <option value="Ingeschreven">Ingeschreven</option>
                    <option value="Actief">Actief</option>
                    <option value="Gearchiveerd">Gearchiveerd</option>
                </select>

                <button type="submit">Filter</button>

            </form>
        </div>

    </div>

</body>
</html>