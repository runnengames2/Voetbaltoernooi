<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['logged_in'])) {
    header('Location: inloggen.php');
    exit;
}

include 'functions.php';
require_once 'db.php';

$pdo = getDbConnection();

$stmt = $pdo->query("
    SELECT idToernooi, naam
    FROM toernooi
    ORDER BY naam
");

$toernooien = $stmt->fetchAll();

$idToernooi = $_GET['toernooi'] ?? null;

if (!$idToernooi && !empty($toernooien)) {
    $idToernooi = $toernooien[0]['idToernooi'];
}

$stmt = $pdo->prepare("
    SELECT
        t.idTeams,
        t.naam
    FROM teams t
    JOIN toernooi_teams tt
        ON tt.team_id = t.idTeams
    WHERE tt.toernooi_id = ?
    ORDER BY t.naam
");

$stmt->execute([$idToernooi]);

$teams = $stmt->fetchAll();

foreach ($teams as &$team) {

    $stmt = $pdo->prepare("
        SELECT
            voornaam,
            achternaam,
            TIMESTAMPDIFF(YEAR, geboortedatum, CURDATE()) AS leeftijd,
            aanvoerder
        FROM spelers
        WHERE team_id = ?
        ORDER BY aanvoerder DESC, voornaam, achternaam
    ");

    $stmt->execute([$team['idTeams']]);

    $team['spelers'] = $stmt->fetchAll();
    $team['aanvoerder'] = '-';

    foreach ($team['spelers'] as &$speler) {
        $speler['naam'] = trim($speler['voornaam'] . ' ' . $speler['achternaam']);

        if ($speler['aanvoerder'] && $team['aanvoerder'] === '-') {
            $team['aanvoerder'] = $speler['naam'];
        }
    }

    unset($speler);
}

unset($team);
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

    <h1 class="mb-4">Overzicht teams</h1>

    <!-- Toernooi filter -->
    <form method="GET" class="mb-4">
        <label class="form-label">Selecteer toernooi</label>

        <select
            name="toernooi"
            class="form-select"
            onchange="this.form.submit()">

            <?php foreach($toernooien as $toernooi) { ?>

                <option
                    value="<?= $toernooi['idToernooi'] ?>"
                    <?= $idToernooi == $toernooi['idToernooi'] ? 'selected' : '' ?>>

                    <?= htmlspecialchars($toernooi['naam']) ?>

                </option>

            <?php } ?>

        </select>
    </form>

    <!-- Teams -->
    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>Teamnaam</th>
                <th>Aanvoerder</th>
                <th>Acties</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach($teams as $team) { ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($team['naam']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($team['aanvoerder']) ?>
                    </td>

                    <td>

                        <button
                            type="button"
                            class="btn btn-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#teamModal<?= $team['idTeams'] ?>">

                            Bekijk spelers

                        </button>

                    </td>

                </tr>

            <?php } ?>

        </tbody>

    </table>

</div>



<?php foreach($teams as $team) { ?>

<div
    class="modal fade"
    id="teamModal<?= $team['idTeams'] ?>"
    tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    <?= htmlspecialchars($team['naam']) ?>

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <table class="table">

                    <thead>
                        <tr>
                            <th>Naam</th>
                            <th>Leeftijd</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($team['spelers'])): ?>
                            <tr>
                                <td colspan="2">Dit team heeft nog geen spelers.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($team['spelers'] as $speler) { ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($speler['naam']) ?>
                                </td>

                                <td>
                                    <?= $speler['leeftijd'] ?>
                                </td>

                            </tr>

                            <?php } ?>
                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php } ?>





<?php
toonFooter();
?>


</body>
</html>