<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit;
}

if (!isset($_GET['edit'])) {
    header('location:manage_products.php');
    exit;
}

$id = (int)$_GET['edit'];

$select = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'") or die('query failed');
if (mysqli_num_rows($select) == 0) {
    header('location:manage_products.php');
    exit;
}
$product = mysqli_fetch_assoc($select);

$message = '';

if (isset($_POST['update_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $image = $product['image']; // image actuelle par défaut

    // Suppression de l'image si demandé
    if (isset($_POST['delete_image']) && $_POST['delete_image'] == '1') {
        if ($product['image'] && file_exists('images/' . $product['image'])) {
            unlink('images/' . $product['image']);
        }
        $image = ''; // plus d'image
    }

    // Upload nouvelle image (remplace l'ancienne si existante)
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_name = basename($_FILES['image']['name']);
        $image_type = mime_content_type($image_tmp_name);
        $image_folder = 'images/' . $image_name;

        if (!in_array($image_type, $allowed_types)) {
            $message = 'Format d\'image non autorisé. Utilisez JPG, PNG, GIF ou WEBP.';
        } else {
            if (move_uploaded_file($image_tmp_name, $image_folder)) {
                // Supprimer ancienne image si différente et toujours existante
                if ($product['image'] && $product['image'] !== $image_name && file_exists('images/' . $product['image'])) {
                    unlink('images/' . $product['image']);
                }
                $image = $image_name;
            } else {
                $message = 'Erreur lors de l\'upload de l\'image.';
            }
        }
    }

    // Si pas d'erreur, on met à jour la BDD
    if (empty($message)) {
        $update = mysqli_query($conn, "UPDATE products SET name='$name', price='$price', category='$category', image='$image' WHERE id='$id'") or die('query failed');
        if ($update) {
            header('location:manage_products.php');
            exit;
        } else {
            $message = 'Erreur lors de la mise à jour.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8" />
   <title>Modifier produit - StylPro</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container" style="max-width:500px; margin-top:50px;">
   <h1 class="mb-4">Modifier produit</h1>

   <?php if ($message) : ?>
      <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
   <?php endif; ?>

   <form method="post" enctype="multipart/form-data" novalidate>
      <input type="text" name="name" class="form-control mb-3" required placeholder="Nom du produit" value="<?= htmlspecialchars($product['name']) ?>">
      
      <input type="number" name="price" class="form-control mb-3" step="0.01" min="0" required placeholder="Prix" value="<?= htmlspecialchars($product['price']) ?>">
      
      <select name="category" class="form-control mb-3" required>
         <option value="smartphones" <?= $product['category'] === 'smartphones' ? 'selected' : '' ?>>Smartphones</option>
         <option value="ordinateurs" <?= $product['category'] === 'ordinateurs' ? 'selected' : '' ?>>Ordinateurs</option>
         <option value="accessoires" <?= $product['category'] === 'accessoires' ? 'selected' : '' ?>>Accessoires</option>
         <option value="montres" <?= $product['category'] === 'montres' ? 'selected' : '' ?>>Montres</option>
      </select>

      <?php if ($product['image']) : ?>
      <div class="mb-3 text-center">
         <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="max-width: 150px; border-radius:6px; margin-bottom:10px;">
         <div class="form-check">
            <input type="checkbox" name="delete_image" value="1" class="form-check-input" id="deleteImageCheckbox">
            <label for="deleteImageCheckbox" class="form-check-label">Supprimer l'image actuelle</label>
         </div>
      </div>
      <?php endif; ?>

      <input type="file" name="image" accept="image/*" class="form-control mb-3" />

      <button type="submit" name="update_product" class="btn btn-primary w-100">Mettre à jour</button>
      <a href="manage_products.php" class="btn btn-secondary w-100 mt-2">Annuler</a>
   </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'includes/pied.php'; ?>
</body>
</html>
