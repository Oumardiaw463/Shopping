<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('location:login.php');
    exit;
}

// Supprimer un article
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $getImage = mysqli_query($conn, "SELECT image FROM blog_posts WHERE id = $id");
    if ($getImage && mysqli_num_rows($getImage) > 0) {
        $img = mysqli_fetch_assoc($getImage)['image'];
        if (file_exists("images/$img")) {
            unlink("images/$img");
        }
    }
    mysqli_query($conn, "DELETE FROM blog_posts WHERE id = $id");
    header('location:admin_blog_manage.php');
    exit;
}

// Récupérer tous les articles
$articles = mysqli_query($conn, "SELECT * FROM blog_posts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gérer les articles</title>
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
    <h2 class="mb-4">Articles publiés</h2>

    <a href="admin_blog.php" class="btn btn-success mb-3">+ Ajouter un article</a>

    <table class="table table-bordered table-hover bg-white shadow-sm">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Image</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (mysqli_num_rows($articles) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($articles)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><img src="images/<?= $row['image'] ?>" width="80" /></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                    <td>
                        <a href="admin_blog_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Modifier</a>
                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Supprimer cet article ?');" class="btn btn-sm btn-danger">Supprimer</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">Aucun article trouvé</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
