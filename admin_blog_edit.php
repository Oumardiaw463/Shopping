<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('location:login.php');
    exit;
}

$id = (int)$_GET['id'];
$message = '';

$result = mysqli_query($conn, "SELECT * FROM blog_posts WHERE id = $id");
if (mysqli_num_rows($result) === 0) {
    die("Article non trouvé.");
}
$article = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    // Image
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_folder = 'images/' . $image;

        // Supprimer l'ancienne image
        if (file_exists("images/" . $article['image'])) {
            unlink("images/" . $article['image']);
        }

        move_uploaded_file($image_tmp, $image_folder);
        mysqli_query($conn, "UPDATE blog_posts SET title='$title', content='$content', image='$image' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE blog_posts SET title='$title', content='$content' WHERE id=$id");
    }

    $message = 'Article mis à jour avec succès !';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un article</title>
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
    <h2 class="mb-4">Modifier l'article</h2>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="title" value="<?= htmlspecialchars($article['title']) ?>" class="form-control" required />
        </div>

        <div class="mb-3">
            <label class="form-label">Contenu</label>
            <textarea name="content" rows="6" class="form-control" required><?= htmlspecialchars($article['content']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Image actuelle</label><br>
            <img src="images/<?= $article['image'] ?>" width="150" class="mb-2">
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" name="update" class="btn btn-primary">Enregistrer les modifications</button>
    </form>
</div>

</body>
</html>
