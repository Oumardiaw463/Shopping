<?php
include 'config.php';
session_start();
$show_limited_nav = false; // on veut la barre complète
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Blog - StylPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
        }
        .blog-card {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s;
            background-color: #fff;
        }
        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        }
        .blog-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="container py-5">
    <h2 class="text-center mb-5 fw-bold">Notre Blog</h2>

    <div class="row g-4">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM blog_posts ORDER BY created_at DESC");
        if (mysqli_num_rows($result) > 0):
            while ($post = mysqli_fetch_assoc($result)):
        ?>
        <div class="col-md-4">
            <div class="blog-card">
                <?php if ($post['image']): ?>
                    <img src="images/<?= htmlspecialchars($post['image']); ?>" class="blog-img" alt="Image de blog">
                <?php endif; ?>
                <div class="p-3">
                    <h5 class="fw-bold"><?= htmlspecialchars($post['title']); ?></h5>
                    <p class="text-muted"><?= date('d M Y', strtotime($post['created_at'])); ?></p>
                    <p><?= nl2br(htmlspecialchars(mb_strimwidth($post['content'], 0, 120, '...'))); ?></p>
                    <a href="blog_article.php?id=<?= $post['id']; ?>" class="btn btn-outline-primary btn-sm">Lire plus</a>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
            <p class="text-center text-muted">Aucun article disponible pour le moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/pied.php'; ?>
</body>
</html>
