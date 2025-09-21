<?php
include 'config.php';
session_start();
$show_limited_nav = false;

// Récupérer l'ID depuis l'URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: blog.php');
    exit;
}

$id = (int) $_GET['id'];

// Requête SQL pour récupérer l'article
$result = mysqli_query($conn, "SELECT * FROM blog_posts WHERE id = $id LIMIT 1") or die(mysqli_error($conn));

if (mysqli_num_rows($result) === 0) {
    header('Location: blog.php');
    exit;
}

$post = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']); ?> - StylPro Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            background: #f8f9fa;
        }
        .blog-header {
            height: 300px;
            background: url("images/<?= htmlspecialchars($post['image']); ?>") center/cover no-repeat;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-shadow: 0 2px 5px rgba(0,0,0,0.6);
        }
        .blog-header h1 {
            font-size: 2.5rem;
            font-weight: bold;
        }
        .blog-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            margin-top: -80px;
            position: relative;
            z-index: 10;
        }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="blog-header">
    <h1><?= htmlspecialchars($post['title']); ?></h1>
</div>

<div class="container">
    <div class="blog-content mt-4 mb-5">
        <p class="text-muted"><i class="fas fa-calendar-alt me-1"></i> Publié le <?= date('d M Y à H:i', strtotime($post['created_at'])); ?></p>
        <hr>
        <p style="white-space: pre-line;"><?= nl2br(htmlspecialchars($post['content'])); ?></p>
        <div class="mt-4">
            <a href="blog.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Retour au blog</a>
        </div>
    </div>
</div>

<?php include 'includes/pied.php'; ?>
</body>
</html>
