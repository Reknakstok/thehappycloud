<turbo-frame id="klanten_tabel">
    <table>
        <tr>
            <th>Id</th>
            <th>Naam</th>
            <th>Achternaam</th>
            <th>Geboortedatum</th>
            <th>Telefoonnummer</th>
            <th>Status</th>
        </tr>

        <?php
        include "db.php";

        $sql = "SELECT * FROM klanten WHERE 1";
        $params = [];

        if(!empty($_GET['zoeknaam'])){
            $sql .= " AND naam LIKE ?";
            $params[] = "%" . $_GET['zoeknaam'] . "%";
        }

        if(!empty($_GET['status'])){
            $sql .= " AND status = ?";
            $params[] = $_GET['status'];
        }

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        while($row = $stmt->fetch()){
        ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['naam']; ?></td>
                <td><?= $row['achternaam']; ?></td>
                <td><?= $row['geboortedatum']; ?></td>
                <td><?= $row['telefoonnummer']; ?></td>
                <td><?= $row['status']; ?></td>
            </tr>
        <?php
        }
        ?>
    </table>
</turbo-frame>