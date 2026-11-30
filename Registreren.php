<?php
session_start();
include 'functions.php';
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aanmelden</title>

    <link rel="stylesheet" href="CSS/Style.css">
    <link rel="icon" type="image/x-icon" href="IMG/Gouden_Voetbaltoernooi_Badge-removebg-preview.png">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="register-page">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg w-100" style="max-width: 480px;">
        <div class="card-body p-4">

            <div class="text-center">
                <h1 class="card-title h3 mb-4">Aanmelden</h1>

                <img src="IMG/Gouden_Voetbaltoernooi_Badge-removebg-preview.png"
                     alt="Logo"
                     class="img-fluid mb-4"
                     style="max-width: 150px;">
            </div>

            <form action="register_process.php" method="post">

                <div class="mb-3">
                    <input type="text"
                           class="form-control"
                           name="gebruikersnaam"
                           placeholder="Gebruikersnaam"
                           required>
                </div>

                <div class="mb-3">
                    <input type="password"
                           class="form-control"
                           name="password"
                           placeholder="Wachtwoord"
                           required>
                </div>

                <!-- Rol keuze -->
                <div class="rol-keuze">
                    <label class="rol-titel">Kies je rol</label>

                    <div class="rol-opties">

                        <label class="rol-kaart">
                            <input type="radio"
                                   name="rol"
                                   value="gebruiker"
                                   checked>
                            <span>👤 Gebruiker</span>
                        </label>

                        <label class="rol-kaart">
                            <input type="radio"
                                   name="rol"
                                   value="aanvoerder">
                            <span>⚽ Aanvoerder</span>
                        </label>

                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-success">
                        Aanmelden
                    </button>
                </div>

                <div class="d-grid mt-3">
                    <a href="inloggen.php" class="btn btn-dark">
                        Inloggen
                    </a>
                </div>

                <div class="d-grid mt-3">
                    <a href="index.php" class="btn btn-secondary">
                        Terug
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>