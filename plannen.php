<?php
if(session_status() === PHP_SESSION_NONE){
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
require_once 'db.php';

$pdo = getDbConnection();

$stmt = $pdo->query("
    SELECT idToernooi, naam
    FROM Toernooi
    ORDER BY naam
");

$toernooien = $stmt->fetchAll();

$idToernooi = $_GET['toernooi'] ?? null;

if (!$idToernooi && !empty($toernooien)) {
    $idToernooi = $toernooien[0]['idToernooi'];
}


$teams = [];

if (isset($_POST['maak_toernooi'])) {

    $stmt = $pdo->prepare("
        INSERT INTO Toernooi (naam)
        VALUES (?)
    ");

    $stmt->execute([
        $_POST['naam_toernooi']
    ]);

    header("Location: plannen.php");
    exit();
}

if (isset($_POST['verwijder_toernooi'])) {

    $id = $_POST['toernooi_id'];

    $stmt = $pdo->prepare("
        DELETE FROM toernooi_teams
        WHERE toernooi_id = ?
    ");
    $stmt->execute([$id]);

    $stmt = $pdo->prepare("
        DELETE FROM Wedstrijden
        WHERE toernooi_id = ?
    ");
    $stmt->execute([$id]);

    $stmt = $pdo->prepare("
        DELETE FROM Toernooi
        WHERE idToernooi = ?
    ");
    $stmt->execute([$id]);

    header("Location: plannen.php");
    exit();
}

if ($idToernooi) {

    $stmt = $pdo->prepare("
        SELECT
            t.idTeams,
            t.naam
        FROM Teams t

        INNER JOIN toernooi_teams tt
            ON tt.team_id = t.idTeams

        WHERE tt.toernooi_id = ?
    ");

    $stmt->execute([$idToernooi]);

    $teams = $stmt->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
if (
    $_POST['thuisteam'] == $_POST['uitteam']
) {
    die("Een team kan niet tegen zichzelf spelen.");
}
    $stmt = $pdo->prepare("
        INSERT INTO Wedstrijden
        (
            toernooi_id,
            team_thuis,
            team_uit,
            score_thuis,
            score_uit,
            datum
        )
        VALUES
        (
            ?, ?, ?, NULL, NULL, ?
        )
    ");

    $stmt->execute([
        $_POST['toernooi'],
        $_POST['thuisteam'],
        $_POST['uitteam'],
        $_POST['datum']
    ]);

    header("Location: plannen.php?toernooi=".$_POST['toernooi']);
    exit();
}



$wedstrijden = [];

if ($idToernooi) {

   $stmt = $pdo->prepare("
    SELECT

        w.*,

        thuis.naam AS thuisteam,
        uit.naam AS uitteam

    FROM Wedstrijden w

    INNER JOIN Teams thuis
        ON thuis.idTeams = w.team_thuis

    INNER JOIN Teams uit
        ON uit.idTeams = w.team_uit

    WHERE w.toernooi_id = ?

    ORDER BY w.datum
");

    $stmt->execute([$idToernooi]);

    $wedstrijden = $stmt->fetchAll();
}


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

    <h1 class="text-success mb-4">
        Wedstrijdplanning
    </h1>

        <div class="row">

            <div class="col-md-6">

                <div class="card p-3 mx-auto text-center">


                <h4>Toernooi</h4>

                <button
                    class="btn btn-success mt-3"
                    data-bs-toggle="modal"
                    data-bs-target="#toernooiModal">
                    Toernooi aanmaken
                </button>

                <button
                    class="btn btn-danger mt-3"
                    data-bs-toggle="modal"
                    data-bs-target="#verwijderModal">
                    Toernooi verwijderen
                </button>

                <p></p>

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

            </div>

        </div>

    <div class="col-md-6">

        <div class="card p-3 mx-auto text-center">


                <h4>Nieuwe wedstrijd</h4>

                <form method="POST">

                    <input type="hidden"
                           name="toernooi"
                           value="<?= $idToernooi ?>">

                    <div class="row">

                        <div class="col">
                            <select name="thuisteam" class="form-select" required>

                                <?php foreach($teams as $team): ?>

                                    <option value="<?= $team['idTeams'] ?>">
                                       <?= $team['naam'] ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-auto d-flex align-items-center">
                            VS
                        </div>

                        <div class="col">

                            <select name="uitteam" class="form-select" required>

                                <?php foreach($teams as $team): ?>

                                    <option value="<?= $team['idTeams'] ?>">
                                        <?= $team['naam'] ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </div>

                    <input
                        type="date"
                        name="datum"
                        class="form-control mt-3"
                        required>

                    <button class="btn btn-success mt-3">
                        Opslaan
                    </button>

                </form>

            </div>

        </div>

    </div>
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

<div class="modal fade" id="toernooiModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Nieuw toernooi
                    </h5>
                </div>

                <div class="modal-body">

                    <input
                        type="text"
                        name="naam_toernooi"
                        class="form-control"
                        placeholder="Naam van het toernooi"
                        required>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Sluiten
                    </button>

                    <button
                        type="submit"
                        name="maak_toernooi"
                        class="btn btn-success">
                        Opslaan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="verwijderModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Toernooi verwijderen
                    </h5>
                </div>

                <div class="modal-body">

                    <p>
                        Weet je zeker dat je dit toernooi wilt verwijderen?
                    </p>

                    <input
                        type="hidden"
                        name="toernooi_id"
                        value="<?= $idToernooi ?>">

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Annuleren
                    </button>

                    <button
                        type="submit"
                        name="verwijder_toernooi"
                        class="btn btn-danger">
                        Verwijderen
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<?php
toonFooter();
?>


</body>
</html>