
<?php
function toonNavbar() {
?>

<nav class="navbar navbar-expand-lg navbar-dark voetbal-navbar">
  <div class="container-fluid">

    <!-- Logo -->
    <a class="navbar-brand me-4" href="index.php">
      <img src="IMG/Gouden_Voetbaltoernooi_Badge-removebg-preview.png"
           alt="Logo" height="55">
    </a>

    <!-- Navigatiemenu -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">

          <a class="nav-link" href="Kalender.php">Kalender</a>
          <a class="nav-link" href="Uitslagen.php">Uitslagen</a>
          <a class="nav-link" href="OverzichtTeams.php">Overzicht teams</a>

        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'|| $_SESSION['rol'] === 'aanvoerder' ): ?>
                <a class="nav-link" href="Aanmelden.php">Aanmelden Team</a>
                <a class="nav-link" href="Spelers_toevoegen.php">Spelers toevoegen</a>
            </div>
         <?php endif; ?>

         <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                <a class="nav-link" href="plannen.php">Wedstrijden Plannen</a>
                <a class="nav-link" href="uitslageninvoeren.php">Uitslagen Invoeren</a>
          <?php endif; ?>
          <a class="nav-link login-knop" href="logout.php">Uitloggen</a>
      </ul>
    </div>

  </div>
</nav>

<?php
}
?>

<?php
function toonFooter() {
?>
<footer class="voetbal-footer">
    <div class="footer">
        <div class="footer-links">
            <img src="IMG/ING-Logo-removebg-preview.png" alt="ING Logo">
        </div>
        <div class="footer-midden">
            <p class="mb-0">© 2027 Voetbaltoernooi</p>
        </div>
        <div class="footer-rechts">
            <img src="IMG/KPN1.png" alt="KPN Logo">
        </div>
    </div>
</footer>
<?php
}
?>