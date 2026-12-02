<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['logged_in'])) {
    header('Location: inloggen.php');
    exit;
}

 include 'functions.php';?>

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>
    
<?php
toonNavbar();
?>

<hr>

<!-- Hero -->
<div class="container-fluid bg-dark text-white py-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Voetbal Toernooi 2027</h1>
        <a href="aanmelden.php" class="btn btn-success btn-lg me-2">
            Team Aanmelden
        </a>

        <a href="uitslagen.php" class="btn btn-outline-light btn-lg">
            Uitslagen
        </a>
    </div>
</div>

<main>
    <div class="container toernooi-cards">
        <div class="row g-4">
            <!-- Teams inschrijven -->
            <div class="col-12 col-md-4">
                <div class="card shadow border-0 h-100">
                    <div class="card-body d-flex align-items-center gap-4">
                        <i class="bi bi-trophy text-success card-icon"></i>
                        <div>
                            <h4 class="fw-bold">Teams inschrijven</h4>
                            <p class="mb-0">Schrijf je team in en doe mee aan het toernooi.</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Wedstrijdplanning -->
            <div class="col-12 col-md-4">
                <div class="card shadow border-0 h-100">
                    <div class="card-body d-flex align-items-center gap-4">
                        <i class="bi bi-calendar-event text-success card-icon"></i>
                        <div>
                            <h4 class="fw-bold">Wedstrijdplanning</h4>
                            <p class="mb-0">Bekijk de speeldata en tijden van alle wedstrijden.</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Stand en uitslagen -->
            <div class="col-12 col-md-4">
                <div class="card shadow border-0 h-100">
                    <div class="card-body d-flex align-items-center gap-4">
                        <i class="bi bi-bar-chart text-success card-icon"></i>
                        <div>
                            <h4 class="fw-bold">Stand & uitslagen</h4>
                            <p class="mb-0">Volg de resultaten en de actuele stand.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php
toonFooter();
?>


</body>
</html>