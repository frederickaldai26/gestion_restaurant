<?php
// Nou asire nou ke sesyon an aktive pou nou ka tcheke ròl la
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #00a2e8;">
  <div class="container">
    <a class="navbar-brand font-weight-bold" href="index.php">
        <i class="fas fa-utensils"></i> FRED CRÉATION
    </a>
    
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mr-auto">
        
        <li class="nav-item">
          <a class="nav-link text-white" href="index.php">Tableau de bord</a>
        </li>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li class="nav-item">
              <a class="nav-link text-white" href="categories.php">Catégories</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="produits.php">Produits</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="utilisateurs.php">Utilisateurs</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="comptabilite.php">Comptabilité</a>
            </li>
        <?php endif; ?>

        <li class="nav-item">
          <a class="nav-link font-weight-bold text-warning" href="commandes.php">
            <i class="fas fa-cash-register"></i> VENDRE / CAISSE
          </a>
        </li>
      </ul>

      <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
          <a class="nav-link text-white border border-white rounded px-3" href="#">
            <i class="fas fa-user-circle"></i> <?php echo ucwords($_SESSION['nom_compte']); ?> 
            <small>(<?php echo ucfirst($_SESSION['role']); ?>)</small>
          </a>
        </li>
        <li class="nav-item ml-lg-2">
          <a class="btn btn-outline-light btn-sm mt-1" href="logout.php">Déconnexion</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">