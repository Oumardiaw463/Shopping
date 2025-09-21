<?php
include 'config.php';
session_start();

$message = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); // MD5 uniquement si stocké ainsi

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='admin'") or die(mysqli_error($conn));

    if (mysqli_num_rows($result) > 0) {
        $admin = mysqli_fetch_assoc($result);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header('location:admin_dashboard.php');
        exit;
    } else {
        $message = "Email ou mot de passe incorrect, ou vous n'avez pas les droits administrateur.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Connexion Admin - Boutique</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    
    <style>
        body {
            background-color: #f1f3f5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .admin-login-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 15px;
        }

        .admin-login-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
        }

        .admin-login-box h4 {
            text-align: center;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 25px;
        }

        .form-floating > .form-control {
            padding-left: 2.5rem;
        }

        .form-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .btn {
            width: 100%;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
        }

        .alert-message {
            max-width: 420px;
            margin: 20px auto -10px auto;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="admin-login-container">
    <div class="admin-login-box">
        <h4><i class="fas fa-user-shield me-2"></i>Connexion Admin</h4>

        <?php if (!empty($message)): ?>
            <div class="alert alert-danger alert-message text-center" onclick="this.remove();">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="form-floating mb-3 position-relative">
                <input type="email" name="email" class="form-control" id="email" placeholder="Adresse email" required>
                <label for="email"><i class="fas fa-envelope me-2"></i>Adresse email</label>
            </div>
            <div class="form-floating mb-3 position-relative">
                <input type="password" name="password" class="form-control" id="password" placeholder="Mot de passe" required>
                <label for="password"><i class="fas fa-lock me-2"></i>Mot de passe</label>
            </div>
            <button type="submit" name="login" class="btn btn-primary">Se connecter</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
