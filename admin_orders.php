<?php
include 'config.php';
session_start();

// Vérification admin connecté
if (!isset($_SESSION['admin_id'])) {
    header('location:admin_login.php');
    exit;
}

// 🔁 Changement de statut
if (isset($_GET['update_status'], $_GET['order_id'])) {
    $order_id = (int)$_GET['order_id'];
    $new_status = mysqli_real_escape_string($conn, $_GET['update_status']);
    mysqli_query($conn, "UPDATE orders SET status = '$new_status' WHERE id = $order_id");
    header("Location: admin_orders.php");
    exit;
}

// 🗑️ Suppression de commande
if (isset($_GET['delete_order'])) {
    $delete_id = (int)$_GET['delete_order'];
    mysqli_query($conn, "DELETE FROM order_items WHERE order_id = $delete_id");
    mysqli_query($conn, "DELETE FROM orders WHERE id = $delete_id");
    header("Location: admin_orders.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commandes - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
    function confirmDelete(orderId) {
        if (confirm("Voulez-vous vraiment supprimer cette commande ?")) {
            window.location.href = "admin_orders.php?delete_order=" + orderId;
        }
    }
    </script>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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
  <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
</div>

<div class="container mt-5">
    <h2 class="mb-4">Toutes les commandes</h2>
    <table class="table table-bordered table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Email</th>
                <th>Date</th>
                <th>Total</th>
                <th>Statut</th>
                <th>Détails</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $query = "SELECT orders.*, users.name AS user_name, users.email 
                  FROM orders 
                  JOIN users ON orders.user_id = users.id 
                  ORDER BY orders.order_date DESC";

        $orders = mysqli_query($conn, $query);

        while ($order = mysqli_fetch_assoc($orders)) {
            echo "<tr>";
            echo "<td>{$order['id']}</td>";
            echo "<td>{$order['user_name']}</td>";
            echo "<td>{$order['email']}</td>";
            echo "<td>{$order['order_date']}</td>";
            echo "<td>" . number_format($order['total_price'], 2, ',', ' ') . " Frcfa</td>";

            // 🔁 Statut
            echo "<td>
                <form method='get' class='d-flex'>
                    <input type='hidden' name='order_id' value='{$order['id']}'>
                    <select name='update_status' class='form-select form-select-sm me-2'>
                        <option value='En attente' " . ($order['status'] == 'En attente' ? 'selected' : '') . ">En attente</option>
                        <option value='En cours' " . ($order['status'] == 'En cours' ? 'selected' : '') . ">En cours</option>
                        <option value='Livré' " . ($order['status'] == 'Livré' ? 'selected' : '') . ">Livré</option>
                    </select>
                    <button type='submit' class='btn btn-sm btn-primary'>OK</button>
                </form>
            </td>";

            // 🧾 Produits
            echo "<td>";
            $order_id = $order['id'];
            $items = mysqli_query($conn, "SELECT name, quantity, price FROM order_items WHERE order_id = $order_id");
            while ($item = mysqli_fetch_assoc($items)) {
                $product_name = $item['name'];
                $quantity = $item['quantity'];
                $price = number_format($item['price'], 2, ',', ' ');
                echo "$product_name — $quantity x $price Frcfa<br>";
            }
            echo "</td>";

            // ⚙️ Actions
            echo "<td>
                <button onclick='confirmDelete({$order['id']})' class='btn btn-sm btn-danger'>Supprimer</button>
            </td>";

            echo "</tr>";
        }
        ?>
        </tbody>
    </table>
</div>

</body>
</html>
