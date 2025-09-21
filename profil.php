<?php
// Supposons que tu as déjà une session démarrée et un user connecté
$user_id = $_SESSION['user_id'] ?? null;

$role = 'user'; // valeur par défaut

if ($user_id) {
    $res = mysqli_query($conn, "SELECT role FROM users WHERE id = $user_id LIMIT 1");
    if ($res && mysqli_num_rows($res) > 0) {
        $data = mysqli_fetch_assoc($res);
        $role = $data['role'];
    }
}
?>

<div>
   <!-- Connexion utilisateur si pas connecté -->
   <?php if (!$user_id): ?>
       <a href="login.php" class="btn btn-primary btn-sm me-2">
          <i class="fas fa-user"></i> Connexion utilisateur
       </a>
       <a href="register.php" class="btn btn-outline-primary btn-sm me-2">
          <i class="fas fa-user-plus"></i> S'inscrire
       </a>
   <?php endif; ?>

   <!-- Connexion admin uniquement si rôle admin -->
   <?php if ($role === 'admin'): ?>
       <a href="admin_dashboard.php" class="btn btn-dark btn-sm me-2">
          <i class="fas fa-user-shield"></i> Espace admin
       </a>
   <?php endif; ?>

   <!-- Déconnexion si connecté -->
   <?php if ($user_id): ?>
       <a href="index.php?logout=<?= $user_id ?>" class="btn btn-danger btn-sm">
           <i class="fas fa-sign-out-alt"></i> Déconnexion
       </a>
   <?php endif; ?>
</div>
