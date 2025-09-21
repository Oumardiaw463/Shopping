<?php
session_start();
include 'config.php'; // connexion $conn

// Vérifier si utilisateur connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Supprimer un article
if (isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];

    // Préparer la requête pour éviter les erreurs et injections
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $remove_id, $user_id);
    $stmt->execute();

    header('Location: cart.php');
    exit;
}

// Mise à jour quantité
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    $cart_id = (int)$_POST['cart_id'];
    $quantity = max(1, (int)$_POST['cart_quantity']);

    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
    $stmt->execute();

    header('Location: cart.php');
    exit;
}

// Récupérer tous les produits du panier de l'utilisateur
$cart_query = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Panier StylPro</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<style>
  body {
    background-color: #f4f6f8;
  }
  .container {
    max-width: 900px;
  }
  h1 {
    margin-bottom: 30px;
    font-weight: 700;
    color: #343a40;
  }
  table img {
    border-radius: 6px;
    object-fit: cover;
  }
  .btn-primary, .btn-success, .btn-secondary {
    min-width: 160px;
  }
  .btn-group {
    gap: 10px;
  }
</style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>


<div class="container my-5">
    <h1 class="text-center">Mon Panier</h1>

    <?php if (mysqli_num_rows($cart_query) == 0): ?>
        <div class="alert alert-info text-center" role="alert">
            Votre panier est vide.
        </div>
        <div class="d-flex justify-content-center">
          <a href="index.php" class="btn btn-primary">Continuer mes achats</a>
        </div>
    <?php else: ?>
        <table class="table table-bordered align-middle bg-white shadow-sm rounded">
            <thead class="table-light text-center">
                <tr>
                    <th>Image</th>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $grand_total = 0;
                while ($item = mysqli_fetch_assoc($cart_query)):
                    $total = $item['price'] * $item['quantity'];
                    $grand_total += $total;
            ?>
                <tr class="text-center align-middle">
                    <td><img src="images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="height:80px; width:80px;"></td>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>$<?= number_format($item['price'], 2) ?></td>
                    <td>
                        <form method="post" class="d-flex justify-content-center align-items-center" style="gap: 0.5rem; margin-bottom: 0;">
                            <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                            <input type="number" min="1" name="cart_quantity" value="<?= $item['quantity'] ?>" class="form-control form-control-sm text-center" style="width:70px;">
                            <button type="submit" name="update_cart" class="btn btn-sm btn-outline-primary" title="Mettre à jour la quantité">
                              <i class="fa fa-sync"></i>
                            </button>
                        </form>
                    </td>
                    <td>$<?= number_format($total, 2) ?></td>
                    <td>
                        <a href="cart.php?remove=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ce produit ?');" title="Supprimer">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
                <tr class="table-dark fw-bold text-center">
                    <td colspan="4" class="text-end">Total général :</td>
                    <td colspan="2">$<?= number_format($grand_total, 2) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="d-flex justify-content-between mt-4">
            <a href="index.php" class="btn btn-secondary">
                <i class="fa fa-arrow-left me-2"></i> Retour à l'accueil
            </a>
            <a href="checkout.php" class="btn btn-success <?= ($grand_total > 0) ? '' : 'disabled' ?>">
                Passer à la caisse <i class="fa fa-credit-card ms-2"></i>
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Bootstrap JS Bundle + FontAwesome CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

<?php include 'includes/pied.php'; ?>

</body>
</html>
