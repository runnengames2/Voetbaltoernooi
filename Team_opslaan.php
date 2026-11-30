<?php
include 'db.php';

$con = getDbConnection();

$naam = $_POST['naam'];
$club = $_POST['club'];

$stmt = $con->prepare("
    INSERT INTO teams (naam, club)
    VALUES (?, ?)
");

$stmt->execute([$naam, $club]);

$team_id = $con->lastInsertId();

header("Location: spelers_toevoegen.php?team_id=$team_id&succes=1");
exit;