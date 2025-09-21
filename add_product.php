<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit;
}

if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $image = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = 'images/' . $image;

    $check_product = mysqli_query($conn, "SELECT * FROM products WHERE name = '$name'") or die('query failed');

    if (mysqli_num_rows($check_product) > 0) {
        $message[] = 'Produit déjà existant !';
    } else {
        $insert = mysqli_query($conn, "INSERT INTO products(name, price, category, image) VALUES('$name', '$price', '$category', '$image')") or die('query failed');
        if ($insert) {
            move_uploaded_file($image_tmp_name, $image_folder);
            $message[] = 'Produit ajouté avec succès !';
        } else {
            $message[] = 'Échec lors de l’ajout.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <title>Ajouter un produit - StylPro</title>

   <!-- Bootstrap CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

   <style>
      body {
         background-color: #f8f9fa;
         min-height: 100vh;
         display: flex;
         flex-direction: column;
      }
      .container {
         max-width: 500px;
         margin-top: 60px;
         background: #fff;
         padding: 30px;
         border-radius: 10px;
         box-shadow: 0 0 15px rgba(0,0,0,0.1);
      }
      h1.heading {
         font-weight: 700;
         margin-bottom: 25px;
         color: #0d6efd;
         text-align: center;
      }
      .form-control {
         margin-bottom: 20px;
         border-radius: 6px;
         box-shadow: none !important;
         border: 1px solid #ced4da;
      }
      .btn {
         width: 100%;
         padding: 10px;
         font-weight: 600;
      }
      .option-btn {
         display: block;
         text-align: center;
         margin-top: 15px;
         color: #0d6efd;
         text-decoration: none;
      }
      .option-btn:hover {
         text-decoration: underline;
      }
      .alert-message {
         max-width: 500px;
         margin: 10px auto;
         cursor: pointer;
      }
      footer {
         margin-top: auto;
      }
   </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<?php if (isset($message)) : ?>
   <div class="container">
      <?php foreach ($message as $msg) : ?>
         <div class="alert alert-info alert-message" role="alert" onclick="this.remove();">
            <?= htmlspecialchars($msg) ?>
         </div>
      <?php endforeach; ?>
   </div>
<?php endif; ?>

<div class="container">
   <h1 class="heading">Ajouter un produit</h1>
  <form action="" method="post" enctype="multipart/form-data" novalidate>
    <input type="text" name="name" placeholder="Nom du produit" class="form-control" required>
    <input type="number" name="price" step="0.01" min="0" placeholder="Prix (ex: 10000)" class="form-control" required>
    
    <select name="category" class="form-control" required>
        <option value="" disabled selected>Choisissez une catégorie</option>
        <option value="smartphones">Smartphones</option>
        <option value="ordinateurs">Ordinateurs</option>
        <option value="accessoires">Accessoires</option>
        <option value="montres">Montres</option>
    </select>
    
    <input type="file" name="image" accept="image/*" class="form-control" required>
    <input type="submit" name="add_product" value="Ajouter" class="btn btn-primary mt-3">
    <a href="manage_products.php" class="option-btn">← Retour à la gestion des produits</a>
</form>

</div>

<!-- Pied de page -->
<?php include 'includes/pied.php'; ?>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
