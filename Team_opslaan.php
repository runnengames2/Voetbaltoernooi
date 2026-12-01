<?php
include 'db.php';

$con = getDbConnection();

$naam = $_POST['naam'];
$club = $_POST['club'];
$toernooi_id = $_POST['idToernooi'];

/* Team opslaan */
$stmt = $con->prepare("
    INSERT INTO teams (Naam, Club)
    VALUES (?, ?)
");

$stmt->execute([$naam, $club]);

/* Nieuwe team-id ophalen */
$team_id = $con->lastInsertId();

/* Koppeling aan toernooi opslaan */
$stmt = $con->prepare("
    INSERT INTO toernooi_teams (team_id, toernooi_id)
    VALUES (?, ?)
");

$stmt->execute([$team_id, $toernooi_id]);

header("Location: Spelers_toevoegen.php?team_id=".$team_id);
exit;