<?php
include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
   exit;
}

if (isset($_GET['logout'])) {
   unset($user_id);
   session_destroy();
   header('location:login.php');
   exit;
}

if (isset($_POST['add_to_cart'])) {
   $product_id = $_POST['product_id'];
   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = $_POST['product_quantity'];

   $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE product_id = '$product_id' AND user_id = '$user_id'") or die('query failed');

   if (mysqli_num_rows($select_cart) > 0) {
      $message[] = 'Produit déjà ajouté au panier !';
   } else {
      mysqli_query($conn, "INSERT INTO `cart`(user_id, product_id, name, price, image, quantity) 
         VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_image', '$product_quantity')") or die('query failed');
      $message[] = 'Produit ajouté au panier !';
   }
}

if (isset($_POST['update_cart'])) {
   $update_quantity = $_POST['cart_quantity'];
   $update_id = $_POST['cart_id'];
   mysqli_query($conn, "UPDATE `cart` SET quantity = '$update_quantity' WHERE id = '$update_id'") or die('query failed');
   $message[] = 'Quantité mise à jour !';
}

if (isset($_GET['remove'])) {
   $remove_id = $_GET['remove'];
   mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$remove_id'") or die('query failed');
   header('location:index.php');
   exit;
}

if (isset($_GET['delete_all'])) {
   mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
   header('location:index.php');
   exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Accueil - Boutique</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

   <style>
      body {
         background-color: #f8f9fa;
         min-height: 100vh;
      }

      .hero-banner {
         background: url('images/banner.jpg') center/cover no-repeat;
         min-height: 300px;
         display: flex;
         align-items: center;
         justify-content: center;
         text-align: center;
         color: white;
         padding: 60px 20px;
      }

      .hero-banner h1 {
         font-size: 2.5rem;
         font-weight: bold;
      }

      .category-grid {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
         gap: 20px;
         margin: 40px 0;
      }

      .category-card {
         background: #fff;
         padding: 20px;
         border-radius: 10px;
         box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
         text-align: center;
         transition: transform 0.2s;
      }

      .category-card:hover {
         transform: scale(1.05);
      }

      .category-card i {
         font-size: 2.5rem;
         margin-bottom: 10px;
         color: #0d6efd;
      }

      .alert {
         cursor: pointer;
         max-width: 600px;
         margin: 1rem auto;
      }

      .user-profile {
         background: #fff;
         padding: 20px;
         border-radius: 8px;
         box-shadow: 0 0 10px rgba(0,0,0,0.1);
         margin-bottom: 30px;
         max-width: 600px;
         margin-left: auto;
         margin-right: auto;
      }

      .products {
         max-width: 1100px;
         margin: 0 auto 40px auto;
      }

      .products .heading {
         font-weight: 700;
         margin-bottom: 20px;
         color: #212529;
         text-align: center;
      }

      .box-container {
         display: grid;
         grid-template-columns: repeat(auto-fill,minmax(220px,1fr));
         gap: 20px;
      }

      form.box {
         background: white;
         border-radius: 8px;
         padding: 15px;
         box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);
         text-align: center;
         display: flex;
         flex-direction: column;
         justify-content: space-between;
         transition: transform 0.2s ease;
      }

      form.box:hover {
         transform: translateY(-5px);
         box-shadow: 0 6px 15px rgb(0 0 0 / 0.2);
      }

      form.box img {
         max-width: 100%;
         height: 150px;
         object-fit: contain;
         margin-bottom: 10px;
      }

      form.box .name {
         font-weight: 600;
         font-size: 1.1rem;
         margin-bottom: 8px;
         color: #343a40;
      }

      form.box .price {
         color: #198754;
         font-weight: 700;
         margin-bottom: 10px;
         font-size: 1.15rem;
      }

      .shopping-cart {
         max-width: 900px;
         margin: 0 auto 50px auto;
         background: #fff;
         padding: 20px;
         border-radius: 8px;
         box-shadow: 0 0 12px rgba(0,0,0,0.1);
      }
   </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- Alertes -->
<?php if (isset($message)) {
   foreach ($message as $msg) {
      echo '<div class="alert alert-info text-center" onclick="this.remove();">' . htmlspecialchars($msg) . '</div>';
   }
}
?>

<!-- Bannière -->
<section class="hero-banner">
   <div>
      <h1>Bienvenue dans notre boutique</h1>
      <p class="lead">Des produits de qualité, des prix imbattables</p>
      <a href="#produits" class="btn btn-light btn-lg mt-3">Découvrir</a>
   </div>
</section>

<!-- Catégories -->
<section class="container">
   <h2 class="text-center fw-bold mb-4">Nos catégories</h2>
   <div class="category-grid">
      <a href="category.php?cat=smartphones" class="text-decoration-none text-dark">
         <div class="category-card">
            <i class="fas fa-mobile-alt"></i>
            <h5>Smartphones</h5>
         </div>
      </a>
      <a href="category.php?cat=ordinateurs" class="text-decoration-none text-dark">
         <div class="category-card">
            <i class="fas fa-laptop"></i>
            <h5>Ordinateurs</h5>
         </div>
      </a>
      <a href="category.php?cat=accessoires" class="text-decoration-none text-dark">
         <div class="category-card">
            <i class="fas fa-headphones"></i>
            <h5>Accessoires</h5>
         </div>
      </a>
      <a href="category.php?cat=montres" class="text-decoration-none text-dark">
         <div class="category-card">
            <i class="fas fa-clock"></i>
            <h5>Montres</h5>
         </div>
      </a>
   </div>
</section>


<!-- Profil -->
<div class="user-profile text-center">
   <?php
   $select_user = mysqli_query($conn, "SELECT * FROM `users` WHERE id = '$user_id'") or die('query failed');
   if (mysqli_num_rows($select_user) > 0) {
      $fetch_user = mysqli_fetch_assoc($select_user);
   }
   ?>
   <p>Nom d'utilisateur : <span><?= htmlspecialchars($fetch_user['name']); ?></span></p>
   <p>Email : <span><?= htmlspecialchars($fetch_user['email']); ?></span></p>

   <div>
      <a href="login.php" class="btn btn-primary btn-sm">Se connecter</a>
      <a href="register.php" class="btn btn-outline-primary btn-sm">S'inscrire</a>
      <a href="index.php?logout=<?= $user_id; ?>" onclick="return confirm('Êtes-vous sûr ?');" class="btn btn-danger btn-sm">Déconnexion</a>
   </div>
</div>

<!-- Produits -->
<section class="products" id="produits">
   <h2 class="heading">Derniers produits</h2>
   <div class="box-container">
      <?php
      $select_product = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
      if (mysqli_num_rows($select_product) > 0) {
         while ($fetch_product = mysqli_fetch_assoc($select_product)) {
      ?>
      <form method="post" class="box" action="">
         <img src="images/<?= htmlspecialchars($fetch_product['image']); ?>" alt="<?= htmlspecialchars($fetch_product['name']); ?>" />
         <div class="name"><?= htmlspecialchars($fetch_product['name']); ?></div>
         <div class="price"><?= number_format($fetch_product['price'], 2); ?> Frcfa</div>
         <input type="number" min="1" name="product_quantity" value="1" required />
         <input type="hidden" name="product_id" value="<?= $fetch_product['id']; ?>" />
         <input type="hidden" name="product_image" value="<?= htmlspecialchars($fetch_product['image']); ?>" />
         <input type="hidden" name="product_name" value="<?= htmlspecialchars($fetch_product['name']); ?>" />
         <input type="hidden" name="product_price" value="<?= $fetch_product['price']; ?>" />
         <input type="submit" value="Ajouter au panier" name="add_to_cart" class="btn btn-primary" />
      </form>
      <?php
         }
      } else {
         echo '<p class="text-center text-muted">Aucun produit disponible.</p>';
      }
      ?>
   </div>
</section>

<!-- Panier -->
<section class="shopping-cart">
   <h2 class="heading">Votre panier</h2>
   <table class="table table-bordered text-center">
      <thead class="table-light">
         <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Total</th>
            <th>Action</th>
         </tr>
      </thead>
      <tbody>
         <?php
         $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
         $grand_total = 0;
         if (mysqli_num_rows($cart_query) > 0) {
            while ($fetch_cart = mysqli_fetch_assoc($cart_query)) {
               $sub_total = $fetch_cart['price'] * $fetch_cart['quantity'];
               $grand_total += $sub_total;
         ?>
         <tr>
            <td><img src="images/<?= $fetch_cart['image']; ?>" height="80"></td>
            <td><?= $fetch_cart['name']; ?></td>
            <td><?= number_format($fetch_cart['price'], 2); ?> Frcfa</td>
            <td>
               <form method="post">
                  <input type="hidden" name="cart_id" value="<?= $fetch_cart['id']; ?>" />
                  <input type="number" name="cart_quantity" min="1" value="<?= $fetch_cart['quantity']; ?>" class="form-control form-control-sm" />
                  <input type="submit" name="update_cart" value="Mettre à jour" class="btn btn-info btn-sm mt-1" />
               </form>
            </td>
            <td><?= number_format($sub_total, 2); ?> Frcfa</td>
            <td><a href="index.php?remove=<?= $fetch_cart['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?');">Supprimer</a></td>
         </tr>
         <?php
            }
         } else {
            echo '<tr><td colspan="6" class="text-muted">Panier vide</td></tr>';
         }
         ?>
         <tr class="fw-bold">
            <td colspan="4" class="text-end">Total :</td>
            <td><?= number_format($grand_total, 2); ?> Frcfa</td>
            <td>
               <a href="index.php?delete_all" onclick="return confirm('Tout supprimer ?');" class="btn btn-danger btn-sm <?= ($grand_total > 0) ? '' : 'disabled'; ?>">Tout supprimer</a>
            </td>
         </tr>
      </tbody>
   </table>
   <div class="text-end">
      <a href="checkout.php" class="btn btn-success <?= ($grand_total > 0) ? '' : 'disabled'; ?>">Passer à la caisse</a>
   </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'includes/pied.php'; ?>
</body>
</html>
