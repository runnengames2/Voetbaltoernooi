<?php
include 'db.php';

$team_id = $_POST['team_id'];

$voornaam = $_POST['voornaam'];
$achternaam = $_POST['achternaam'];
$geboortedatum = $_POST['geboortedatum'];

$aanvoerder = isset($_POST['aanvoerder']) ? 1 : 0;

$stmt = $conn->prepare("
    INSERT INTO spelers
    (team_id, voornaam, achternaam, geboortedatum, aanvoerder)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "isssi",
    $team_id,
    $voornaam,
    $achternaam,
    $geboortedatum,
    $aanvoerder
);

$stmt->execute();
if (isset($_GET['opgeslagen'])) {
    echo "
    <script>
        alert('Speler succesvol aangemeld!');
    </script>
    ";
}
exit;