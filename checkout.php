<?php
include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
    header('location:login.php');
    exit;
}

// Récupérer les articles dans le panier
$cart_query = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id'") or die('query failed');

if (mysqli_num_rows($cart_query) == 0) {
    // Si panier vide, rediriger vers index
    header('location:index.php');
    exit;
}

$message = [];

if (isset($_POST['place_order'])) {
    // Calculer le total
    $total_price = 0;
    while ($item = mysqli_fetch_assoc($cart_query)) {
        $total_price += $item['price'] * $item['quantity'];
    }
    mysqli_data_seek($cart_query, 0); // Reset cursor to reuse

    // Enregistrer la commande dans la table orders
    $status = 'En attente';
    $now = date('Y-m-d H:i:s');

    $insert_order = mysqli_query($conn, "INSERT INTO orders (user_id, total_price, order_date, status) VALUES ('$user_id', '$total_price', '$now', '$status')") or die('query failed');

    if ($insert_order) {
        $order_id = mysqli_insert_id($conn);

        // Insérer les détails de la commande
        while ($item = mysqli_fetch_assoc($cart_query)) {
            $product_id = $item['product_id'];
            $product_name = mysqli_real_escape_string($conn, $item['name']);
            $price = $item['price'];
            $quantity = $item['quantity'];

            mysqli_query($conn, "INSERT INTO order_details (order_id, product_id, product_name, price, quantity) VALUES ('$order_id', '$product_id', '$product_name', '$price', '$quantity')") or die('query failed');
        }

        // Vider le panier
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'") or die('query failed');

        $message[] = "Commande passée avec succès !";
    } else {
        $message[] = "Erreur lors de la création de la commande.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Passer à la caisse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="container py-4">
    <h2 class="mb-4">Passer à la caisse</h2>

    <?php
    if (!empty($message)) {
        foreach ($message as $msg) {
            echo '<div class="alert alert-info text-center">' . htmlspecialchars($msg) . '</div>';
        }
    }
    ?>

    <?php if (!isset($_POST['place_order'])): ?>
        <table class="table table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                while ($item = mysqli_fetch_assoc($cart_query)):
                    $sub_total = $item['price'] * $item['quantity'];
                    $grand_total += $sub_total;
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']); ?></td>
                    <td><?= number_format($item['price'], 2); ?> Frcfa</td>
                    <td><?= $item['quantity']; ?></td>
                    <td><?= number_format($sub_total, 2); ?> Frcfa</td>
                </tr>
                <?php endwhile; ?>
                <tr class="table-dark fw-bold">
                    <td colspan="3" class="text-end">Total à payer :</td>
                    <td><?= number_format($grand_total, 2); ?> Frcfa</td>
                </tr>
            </tbody>
        </table>

        <form method="post" class="text-center">
            <input type="submit" name="place_order" class="btn btn-success btn-lg" value="Confirmer la commande" />
            <a href="index.php" class="btn btn-secondary btn-lg">Retour au panier</a>
        </form>
    <?php else: ?>
        <a href="orders.php" class="btn btn-primary mt-3">Voir mes commandes</a>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'includes/pied.php'; ?>
</body>
</html>
