<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location:login.php');
    exit;
}

// Suppression produit
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header('location:manage_products.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <title>Gérer les produits - StylPro</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
   <!-- Bootstrap CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
   <!-- FontAwesome -->
   <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

   <style>
      body {
         background-color: #f8f9fa;
         min-height: 100vh;
      }
      .container {
         max-width: 900px;
         margin-top: 50px;
         background: #fff;
         padding: 30px;
         border-radius: 10px;
         box-shadow: 0 0 15px rgba(0,0,0,0.1);
      }
      h1.heading {
         color: #0d6efd;
         font-weight: 700;
         margin-bottom: 30px;
         text-align: center;
      }
      table img {
         border-radius: 6px;
         object-fit: cover;
      }
      .btn-add {
         margin-bottom: 20px;
      }
      .option-btn, .delete-btn {
         font-size: 0.9rem;
         padding: 6px 12px;
         border-radius: 6px;
         text-decoration: none;
         display: inline-flex;
         align-items: center;
         gap: 6px;
      }
      .option-btn {
         background-color: #0d6efd;
         color: #fff;
      }
      .option-btn:hover {
         background-color: #0b5ed7;
         color: #fff;
      }
      .delete-btn {
         background-color: #dc3545;
         color: #fff;
      }
      .delete-btn:hover {
         background-color: #bb2d3b;
         color: #fff;
      }
   </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>


<div class="container">
   <h1 class="heading">Liste des produits</h1>

   <a href="add_product.php" class="btn btn-primary btn-add">
      <i class="fa fa-plus"></i> Ajouter un produit
   </a>

   <table class="table table-bordered align-middle text-center">
   <thead class="table-light">
      <tr>
         <th>Image</th>
         <th>Nom</th>
         <th>Prix</th>
         <th>Catégorie</th>
         <th>Actions</th>
      </tr>
   </thead>
   <tbody>
      <?php
      $select = mysqli_query($conn, "SELECT * FROM products") or die('query failed');
      if (mysqli_num_rows($select) > 0) {
          while ($row = mysqli_fetch_assoc($select)) {
      ?>
      <tr>
         <td><img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" style="height:80px; width:80px; object-fit:cover; border-radius:6px;"></td>
         <td><?= htmlspecialchars($row['name']) ?></td>
         <td><?= number_format($row['price'], 2) ?> frcfa</td>
         <td><?= htmlspecialchars($row['category']) ?></td>
         <td>
            <a href="update_product.php?edit=<?= $row['id'] ?>" class="option-btn" title="Modifier">
               <i class="fa fa-pen"></i> Modifier
            </a>
            <a href="manage_products.php?delete=<?= $row['id'] ?>" class="delete-btn" title="Supprimer" onclick="return confirm('Supprimer ce produit ?');">
               <i class="fa fa-trash"></i> Supprimer
            </a>
         </td>
      </tr>
      <?php
          }
      } else {
          echo '<tr><td colspan="5" class="text-center">Aucun produit trouvé</td></tr>';
      }
      ?>
   </tbody>
</table>


<!-- Bootstrap JS Bundle + FontAwesome -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<?php include 'includes/pied.php'; ?>


</body>
</html>
