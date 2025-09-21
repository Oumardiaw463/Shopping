<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_logged_in = isset($_SESSION['user_id']);
$current_page = basename($_SERVER['PHP_SELF']);

// Activer la navbar limitée si $show_limited_nav est défini dans la page appelante
$limited = isset($show_limited_nav) && $show_limited_nav === true;

// Pour la version panier simplifiée (session uniquement)
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold fs-3" href="<?= $limited ? '#' : 'index.php' ?>">StylPro</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
      <ul class="navbar-nav mb-2 mb-lg-0 align-items-lg-center">

        <?php if ($limited): ?>
          <!-- Navbar simplifiée : Connexion, Inscription, Blog -->
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'login.php' ? 'active fw-bold' : '' ?>" href="login.php">Connexion</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'register.php' ? 'active fw-bold' : '' ?>" href="register.php">Inscription</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'blog.php' ? 'active fw-bold' : '' ?>" href="blog.php">Blog</a>
          </li>

        <?php else: ?>
          <!-- Navbar complète -->
          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'index.php' ? 'active fw-bold' : '' ?>" href="index.php">Accueil</a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'add_product.php' ? 'active fw-bold' : '' ?>" href="add_product.php">Ajouter produit</a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'manage_products.php' ? 'active fw-bold' : '' ?>" href="manage_products.php">Gérer les produits</a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'orders.php' ? 'active fw-bold' : '' ?>" href="orders.php">Mes commandes</a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?= $current_page === 'blog.php' ? 'active fw-bold' : '' ?>" href="blog.php">Blog</a>
          </li>

          <li class="nav-item position-relative">
            <a class="nav-link <?= $current_page === 'cart.php' ? 'active fw-bold' : '' ?>" href="cart.php" title="Panier">
              <i class="fas fa-shopping-cart fa-lg"></i>
              <?php if ($cart_count > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                  <?= $cart_count ?>
                </span>
              <?php endif; ?>
            </a>
          </li>

          <?php if ($is_logged_in): ?>
            <li class="nav-item">
              <a class="nav-link text-danger fw-semibold" href="index.php?logout=<?= $_SESSION['user_id'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?');">
                <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
              </a>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link <?= $current_page === 'login.php' ? 'active fw-bold' : '' ?>" href="login.php">Connexion</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $current_page === 'register.php' ? 'active fw-bold' : '' ?>" href="register.php">Inscription</a>
            </li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Styles et scripts -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
