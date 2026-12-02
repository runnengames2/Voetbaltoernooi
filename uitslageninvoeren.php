<?php
if(session_start() === PHP_SESSION_NONE){
session_start();
}

if (empty($_SESSION['logged_in'])) {
    header('Location: inloggen.php');
    exit;
}

if (($_SESSION['rol'] ?? '') !== 'admin') {
    header('Location: index.php');
    exit;
}

 include 'functions.php';
include_once 'db.php';

$pdo = getDbConnection();

if (isset($_POST['opslaan'])) {

    $stmt = $pdo->prepare("
        UPDATE wedstrijden
        SET score_thuis = ?,
            score_uit = ?
        WHERE idWedstrijd = ?
    ");

    $stmt->execute([
        $_POST['score_thuis'],
        $_POST['score_uit'],
        $_POST['idWedstrijd']
    ]);

    header("Location: uitslageninvoeren.php?toernooi=" . $_GET['toernooi']);
    exit;
}

$stmt = $pdo->query("
    SELECT *
    FROM Toernooi
    ORDER BY naam
");

$toernooien = $stmt->fetchAll();

$idToernooi = $_GET['toernooi'] ?? null;

if (!$idToernooi && !empty($toernooien)) {
    $idToernooi = $toernooien[0]['idToernooi'];
}

$stmt = $pdo->prepare("
    SELECT
        w.*,
        th.naam AS thuisteam,
        ui.naam AS uitteam
    FROM wedstrijden w
    JOIN teams th ON th.idTeams = w.team_thuis
    JOIN teams ui ON ui.idTeams = w.team_uit
    WHERE w.toernooi_id = ?
");

$stmt->execute([$idToernooi]);

$wedstrijden = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link rel="stylesheet" href="CSS/Style.css">
    <link rel="icon" type="image/x-icon" href="IMG/Gouden_Voetbaltoernooi_Badge-removebg-preview.png">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
    
<?php
toonNavbar();
?>
<div class="container mt-5">

    <h1>Wedstrijden beheren</h1>

                <form method="GET">

                    <select
                        name="toernooi"
                        class="form-select"
                        onchange="this.form.submit()">

                        <?php foreach($toernooien as $toernooi): ?>

                            <option
                                value="<?= $toernooi['idToernooi'] ?>"
                                <?= $idToernooi == $toernooi['idToernooi'] ? 'selected' : '' ?>>

                                <?= $toernooi['naam'] ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </form>

    <hr>

    

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Thuisteam</th>
                <th>Score</th>
                <th>Uitteam</th>
                <th>Datum</th>
                <th></th>
            </tr>
        </thead>

        <tbody>

            <?php foreach($wedstrijden as $wedstrijd) { ?>
                <form method="POST">

                    <tr>

                        <td><?= $wedstrijd['thuisteam'] ?></td>

                        <td style="width:200px;">
                            <div class="d-flex gap-2">
                                <input type="number"
                                    name="score_thuis"
                                    class="form-control"
                                    value="<?= $wedstrijd['score_thuis'] ?>">
                                <span>-</span>

                                <input type="number"
                                    name="score_uit"
                                    class="form-control"
                                    value="<?= $wedstrijd['score_uit'] ?>">
                            </div>
                        </td>

                        <td><?= $wedstrijd['uitteam'] ?></td>
                        <td><?= date('d-m-Y', strtotime($wedstrijd['datum'])) ?></td>

                        <td>
                            <input
                                type="hidden"
                                name="idWedstrijd"
                                value="<?= $wedstrijd['idWedstrijd'] ?>">

                            <input
                                type="hidden"
                                name="toernooi"
                                value="<?= $idToernooi ?>">

                            <button
                                type="submit"
                                name="opslaan"
                                class="btn btn-success btn-sm">
                                Opslaan
                            </button>
                        </td>

                    </tr>
                </form>

            <?php } ?>

        </tbody>
    </table>

</div>
<?php
toonFooter();
?>


</body>
</html>