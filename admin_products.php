<?php
include 'config.php';
session_start();

// Vérifier si admin connecté
if (!isset($_SESSION['admin_id'])) {
    header('location:login.php');
    exit;
}

// Ajouter un produit
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $folder = 'uploaded_img/' . $image;

    if (move_uploaded_file($image_tmp, $folder)) {
        mysqli_query($conn, "INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$image')");
        $message = "Produit ajouté avec succès !";
    } else {
        $message = "Erreur lors de l'ajout de l'image.";
    }
}

// Supprimer un produit
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header('location:admin_products.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
            position: fixed;
            height: 100vh;
            top: 0;
            left: 0;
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
            margin-left: 250px;
            padding: 30px;
        }
        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center py-4">Admin Panel</h4>
    <a href="admin_dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="admin_products.php"><i class="bi bi-box-seam me-2"></i>Produits</a>
    <a href="admin_users.php"><i class="bi bi-people me-2"></i>Utilisateurs</a>
    <a href="admin_orders.php"><i class="bi bi-receipt me-2"></i>Commandes</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
</div>

<!-- Content -->
<div class="content">
    <h2 class="mb-4">Produits</h2>

    <?php if (isset($message)): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <!-- Formulaire d'ajout -->
    <div class="card mb-4">
        <div class="card-header">Ajouter un produit</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Nom du produit</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Prix</label>
                    <input type="number" name="price" class="form-control" required step="0.01">
                </div>
                <div class="mb-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control" required>
                </div>
                <button type="submit" name="add_product" class="btn btn-primary">Ajouter</button>
            </form>
        </div>
    </div>

    <!-- Liste des produits -->
    <h5 class="mb-3">Produits existants</h5>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)) :
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= number_format($row['price'], 2) ?> Fcfa</td>
                <td><img src="uploaded_img/<?= $row['image'] ?>" class="product-image"></td>
                <td>
                    <!-- Tu peux faire une page admin_edit_product.php si tu veux modifier -->
                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Supprimer ce produit ?')" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
