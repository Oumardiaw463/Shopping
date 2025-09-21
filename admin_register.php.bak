<?php
include 'config.php';
session_start();

$message = '';

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // Vérifier si l’email existe déjà
    $check = mysqli_query($conn, "SELECT * FROM admin WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Cet email est déjà utilisé.";
    } elseif ($password !== $confirm) {
        $message = "Les mots de passe ne correspondent pas.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($conn, "INSERT INTO admin (name, email, password) VALUES ('$name', '$email', '$hashed')");
        $message = "Inscription réussie. Vous pouvez maintenant vous connecter.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 420px;">
        <h4 class="text-center mb-4">Créer un compte Admin</h4>

        <?php if ($message): ?>
            <div class="alert alert-info text-center"><?= $message ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Nom complet</label>
                <input type="text" name="name" class="form-control" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" required minlength="5" />
            </div>
            <div class="mb-3">
                <label class="form-label">Confirmer mot de passe</label>
                <input type="password" name="confirm" class="form-control" required />
            </div>
            <div class="d-grid">
                <button type="submit" name="register" class="btn btn-success">S’inscrire</button>
            </div>
            <div class="text-center mt-3">
                <a href="admin_login.php">Déjà un compte ? Connexion</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
