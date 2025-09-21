<?php
include 'config.php';
session_start();

// Vérification session admin
if (!isset($_SESSION['admin_id'])) {
    header('location:login.php');
    exit;
}

$message = '';

// Traitement formulaire
if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $image_folder = 'images/' . $image;

    if (move_uploaded_file($image_tmp, $image_folder)) {
        $query = "INSERT INTO blog_posts (title, content, image, created_at) VALUES ('$title', '$content', '$image', NOW())";
        mysqli_query($conn, $query) or die('Erreur requête');
        $message = 'Article ajouté avec succès !';
    } else {
        $message = 'Échec du téléchargement de l’image.';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Article Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
    body {
      display: flex;
      min-height: 100vh;
      overflow-x: hidden;
    }
    .sidebar {
      width: 250px;
      background-color: #343a40;
      color: white;
      min-height: 100vh;
    }
    .sidebar a {
      display: block;
      padding: 15px;
      color: white;
      text-decoration: none;
    }
    .sidebar a:hover {
      background-color: #495057;
    }
    .content {
      flex-grow: 1;
      padding: 30px;
    }
  </style>
</head>
<body class="bg-light">
    <!-- Sidebar -->
<div class="sidebar">
  <h4 class="text-center py-4">Admin Panel</h4>
  <a href="admin_dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
  <a href="admin_products.php"><i class="bi bi-box-seam me-2"></i>Produits</a>
  <a href="admin_users.php"><i class="bi bi-people me-2"></i>Utilisateurs</a>
  <a href="admin_orders.php"><i class="bi bi-receipt me-2"></i>Commandes</a>
  <a href="admin_blog.php"><i class="bi bi-journal-plus me-2"></i>Articles Blog</a>
  <a href="admin_blog_manage.php"><i class="bi bi-journal-text me-2"></i>Gérer les articles</a>
  <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
</div>


<div class="container py-5">
    <h2 class="mb-4">Ajouter un nouvel article</h2>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data" class="bg-white p-4 shadow rounded-3">
        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="title" required class="form-control" />
        </div>

        <div class="mb-3">
            <label class="form-label">Contenu</label>
            <textarea name="content" rows="6" required class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" accept="image/*" required class="form-control" />
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Publier</button>
    </form>
</div>

</body>
</html>
