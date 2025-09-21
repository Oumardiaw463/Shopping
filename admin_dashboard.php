<?php
include 'config.php';

session_start();

// Vérification session admin
if (!isset($_SESSION['admin_id'])) {
    header('location:login.php');
    exit;
}

// Requêtes statistiques
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"))['total'];
$order_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total, SUM(total_price) AS revenue FROM orders"));
$total_orders = $order_data['total'];
$total_revenue = $order_data['revenue'] ?? 0;

// Préparation données pour le graphique (commandes/jour)
$order_stats = mysqli_query($conn, "
    SELECT DATE(order_date) as date, COUNT(*) as count 
    FROM orders 
    GROUP BY DATE(order_date)
    ORDER BY DATE(order_date) DESC LIMIT 7
");
$dates = [];
$counts = [];
while($row = mysqli_fetch_assoc($order_stats)) {
    $dates[] = $row['date'];
    $counts[] = $row['count'];
}
$dates = array_reverse($dates);
$counts = array_reverse($counts);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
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
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4 class="text-center py-4">Admin Panel</h4>
  <a href="admin_dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
  <a href="admin_products.php"><i class="bi bi-box-seam me-2"></i>Produits</a>
  <a href="admin_users.php"><i class="bi bi-people me-2"></i>Utilisateurs</a>
  <a href="admin_orders.php"><i class="bi bi-receipt me-2"></i>Commandes</a>
  <a href="admin_blog.php"><i class="bi bi-journal-plus me-2"></i>Articles Blog</a>
  <a href="admin_blog_manage.php"><i class="bi bi-journal-text me-2"></i>Gérer les articles</a>
  <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a>
</div>

<!-- Content -->
<div class="content">
  <h2 class="mb-4">Tableau de bord</h2>

  <div class="row g-4 mb-5">
    <div class="col-md-3">
      <div class="card text-white bg-primary shadow rounded-4">
        <div class="card-body">
          <h5><i class="bi bi-people"></i> Utilisateurs</h5>
          <p class="fs-3"><?= $total_users ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-success shadow rounded-4">
        <div class="card-body">
          <h5><i class="bi bi-box"></i> Produits</h5>
          <p class="fs-3"><?= $total_products ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-warning shadow rounded-4">
        <div class="card-body">
          <h5><i class="bi bi-receipt"></i> Commandes</h5>
          <p class="fs-3"><?= $total_orders ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-danger shadow rounded-4">
        <div class="card-body">
          <h5><i class="bi bi-cash-stack"></i> Total Ventes</h5>
          <p class="fs-4"><?= number_format($total_revenue, 2) ?> Fcfa</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Chart -->
  <div class="card rounded-4 shadow">
    <div class="card-body">
      <h5 class="mb-3"><i class="bi bi-bar-chart-line"></i> Commandes récentes</h5>
      <canvas id="ordersChart" height="120"></canvas>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('ordersChart').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?= json_encode($dates) ?>,
      datasets: [{
        label: 'Commandes par jour',
        data: <?= json_encode($counts) ?>,
        fill: true,
        backgroundColor: 'rgba(54, 162, 235, 0.2)',
        borderColor: '#007bff',
        tension: 0.3
      }]
    },
    options: {
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
</script>

</body>
</html>
