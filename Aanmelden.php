<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

$con = getDbConnection();

$stmt = $con->prepare("SELECT idToernooi, naam FROM toernooi ORDER BY naam");
$stmt->execute();
$toernooien = $stmt->fetchAll();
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

<form method="post" action="Team_opslaan.php">

    <div class="mb-3">
        <label class="form-label">Kies een toernooi</label>

        <select name="idToernooi" class="form-select" required>
            <option value="">Selecteer een toernooi</option>

            <?php foreach ($toernooien as $toernooi): ?>
                <option value="<?= $toernooi['idToernooi']; ?>">
                    <?= htmlspecialchars($toernooi['naam']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Teamnaam</label>
        <input type="text" name="naam" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Club</label>
        <input type="text" name="club" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">
        Team aanmaken
    </button>

</form>

<?php
toonFooter();
?>


</body>
</html>