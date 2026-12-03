<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['logged_in'])) {
    header('Location: inloggen.php');
    exit;
}

include_once 'functions.php';
include_once 'db.php';

$con = getDbConnection();

$stmt = $con->prepare("
    SELECT
        w.datum,
        thuis.Naam AS thuisteam,
        uit.Naam AS uitteam
    FROM wedstrijden w
    INNER JOIN teams thuis
        ON w.team_thuis = thuis.idTeams
    INNER JOIN teams uit
        ON w.team_uit = uit.idTeams
    WHERE w.score_thuis IS NULL
      AND w.score_uit IS NULL
    ORDER BY w.datum ASC
");


$stmt->execute();

$wedstrijden = $stmt->fetchAll();


?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalender</title>

    <link rel="stylesheet" href="CSS/Style.css">
    <link rel="icon" type="image/x-icon" href="IMG/Gouden_Voetbaltoernooi_Badge-removebg-preview.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php toonNavbar(); ?>

<div class="row align-items-stretch">
    <div class="card mt-4 p-3">

        <h4>Wedstrijden</h4>

        <table class="table">

            <tr>
                <th>Thuis</th>
                <th>Uit</th>
                <th>Datum</th>
            </tr>

            <?php foreach($wedstrijden as $wedstrijd): ?>

                <tr>

                    <td>
                        <?= $wedstrijd['thuisteam'] ?>
                    </td>

                    <td>
                        <?= $wedstrijd['uitteam'] ?>
                    </td>

                    <td><?= date('d-m-Y', strtotime($wedstrijd['datum'])) ?></td>

                </tr>

            <?php endforeach; ?>

        </table>
        </div>
    </div>       
</div>

<?php toonFooter(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>