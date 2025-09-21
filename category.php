<?php
include 'config.php';
session_start();
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
   header('location:login.php');
   exit;
}

$category = mysqli_real_escape_string($conn, $_GET['cat'] ?? '');

$select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE category = '$category'") or die('Query failed');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <title>Catégorie - <?= htmlspecialchars(ucfirst($category)) ?></title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">
   <h2 class="mb-4 text-center">Catégorie : <?= htmlspecialchars(ucfirst($category)) ?></h2>
   <div class="row">
      <?php
      if (mysqli_num_rows($select_products) > 0) {
         while ($product = mysqli_fetch_assoc($select_products)) {
      ?>
      <div class="col-md-3 mb-4">
         <div class="card h-100">
            <img src="images/<?= $product['image']; ?>" class="card-img-top" alt="<?= $product['name']; ?>">
            <div class="card-body">
               <h5 class="card-title"><?= $product['name']; ?></h5>
               <p class="card-text text-success"><?= number_format($product['price'], 2); ?> Frcfa</p>
            </div>
         </div>
      </div>
      <?php
         }
      } else {
         echo '<p class="text-center text-muted">Aucun produit trouvé pour cette catégorie.</p>';
      }
      ?>
   </div>
</div>

<?php include 'includes/pied.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
