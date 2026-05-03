<?php
include "db.php";
include "Status.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $status = Status::from($_POST['status']);

    $stmt = $conn->prepare("
        INSERT INTO klanten 
        (naam, achternaam, geboortedatum, telefoonnummer, status)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        trim($_POST['naam']),
        trim($_POST['achternaam']),
        $_POST['geboortedatum'],
        trim($_POST['telefoonnummer']),
        $status->value
    ]);

    include "tabel.php";
    exit;
}
?>