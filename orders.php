<?php
include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
    header('location:login.php');
    exit;
}

// Récupérer toutes les commandes de l'utilisateur
$query_orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY order_date DESC") or die('query failed');

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Mes commandes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="container py-4">
    <h2 class="mb-4">Mes commandes</h2>

    <?php if (mysqli_num_rows($query_orders) > 0): ?>
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID commande</th>
                    <th>Date</th>
                    <th>Produits</th>
                    <th>Total</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($order = mysqli_fetch_assoc($query_orders)):
                    // Pour chaque commande, récupérer les détails produits depuis order_details
                    $order_id = $order['id'];
                    $details_query = mysqli_query($conn, "SELECT * FROM order_details WHERE order_id = '$order_id'") or die('query failed');
                ?>
                <tr>
                    <td><?= htmlspecialchars($order['id']); ?></td>
                    <td><?= htmlspecialchars($order['order_date']); ?></td>
                    <td>
                        <ul class="list-unstyled mb-0 text-start">
                            <?php while ($detail = mysqli_fetch_assoc($details_query)): ?>
                                <li>
                                    <?= htmlspecialchars($detail['product_name']); ?> — <?= $detail['quantity']; ?> x <?= number_format($detail['price'], 2); ?> Frcfa
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </td>
                    <td><?= number_format($order['total_price'], 2); ?> Frcfa</td>
                    <td><?= htmlspecialchars($order['status']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">Vous n'avez encore passé aucune commande.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'includes/pied.php'; ?>
</body>
</html>
