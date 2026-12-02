
<?php
session_start();

if (empty($_SESSION['logged_in'])) {
    header('Location: inloggen.php');
    exit;
}

if (!in_array($_SESSION['rol'] ?? '', ['admin', 'aanvoerder'], true)) {
    header('Location: index.php');
    exit;
}

include 'functions.php';
include 'db.php';

$conn = getDbConnection();

// Alle teams ophalen uit de database
$stmt = $conn->query("SELECT * FROM teams");
$teams = $stmt->fetchAll();

if (isset($_GET['succes'])) {
    echo "
    <script>
        alert('Team succesvol aangemeld! Voeg nu je spelers toe.');
    </script>
    ";
}
if (isset($_GET['succes'])) {
    echo "
    <script>
        alert('Team succesvol aangemeld! Voeg nu je spelers toe.');
    </script>
    ";
}

if (isset($_GET['opgeslagen'])) {
    echo "
    <script>
        alert('Speler succesvol aangemeld!');
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Speler toevoegen</title>

    <link rel="stylesheet" href="CSS/Style.css">
    <link rel="icon" type="image/x-icon"
          href="IMG/Gouden_Voetbaltoernooi_Badge-removebg-preview.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<?php
toonNavbar();
?>

<div class="container mt-5">

    <h2>Speler toevoegen</h2>

    <form method="post" action="opslaan_speler.php">

        <!-- Team kiezen -->
        <div class="mb-3">
            <label class="form-label">Kies een team</label>

            <select name="team_id" class="form-select" required>

                <option value="">Selecteer een team</option>

                <?php foreach ($teams as $team): ?>

                    <option value="<?= htmlspecialchars($team['idTeams']) ?>">
                        <?= htmlspecialchars($team['naam']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <!-- Voornaam -->
        <div class="mb-3">
            <label class="form-label">Voornaam</label>
            <input type="text" name="voornaam"
                   class="form-control" required>
        </div>

        <!-- Achternaam -->
        <div class="mb-3">
            <label class="form-label">Achternaam</label>
            <input type="text" name="achternaam"
                   class="form-control" required>
        </div>

        <!-- Geboortedatum -->
        <div class="mb-3">
            <label class="form-label">Geboortedatum</label>
            <input type="date" name="geboortedatum"
                   class="form-control" required>
        </div>

        <!-- Aanvoerder -->
        <div class="form-check">
            <input type="checkbox"
                   class="form-check-input"
                   name="aanvoerder"
                   value="1">

            <label class="form-check-label">
                Aanvoerder
            </label>
        </div>

        <button type="submit" class="btn btn-primary mt-3">
            Speler toevoegen
        </button>

    </form>

</div>

<?php
toonFooter();
?>

</body>
</html>
