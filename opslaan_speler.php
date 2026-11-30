
<?php
include 'db.php';

$conn = getDbConnection();

// Gegevens ophalen
$team_id = $_POST['team_id'];
$voornaam = trim($_POST['voornaam']);
$achternaam = trim($_POST['achternaam']);
$geboortedatum = $_POST['geboortedatum'];
$aanvoerder = isset($_POST['aanvoerder']) ? 1 : 0;

// Controleren of het team bestaat
$controle = $conn->prepare(
    "SELECT idTeams FROM teams WHERE idTeams = :team_id"
);

$controle->execute([
    ':team_id' => $team_id
]);

if (!$controle->fetch()) {
    die("Dit team bestaat niet.");
}

// Speler toevoegen
$sql = "INSERT INTO spelers
        (team_id, voornaam, achternaam, geboortedatum, aanvoerder)
        VALUES
        (:team_id, :voornaam, :achternaam, :geboortedatum, :aanvoerder)";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ':team_id' => $team_id,
    ':voornaam' => $voornaam,
    ':achternaam' => $achternaam,
    ':geboortedatum' => $geboortedatum,
    ':aanvoerder' => $aanvoerder
]);

// Terug naar de formulierpagina
header("Location: Spelers_toevoegen.php");
exit;
