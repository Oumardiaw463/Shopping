<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
    $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $message = [];

    if ($pass !== $cpass) {
        $message[] = "Les mots de passe ne correspondent pas !";
    } elseif (empty($role) || !in_array($role, ['user', 'admin'])) {
        $message[] = "Veuillez sélectionner un rôle valide.";
    } else {
        $select = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');
        if (mysqli_num_rows($select) > 0) {
            $message[] = "Un utilisateur avec cet e-mail existe déjà !";
        } else {
            mysqli_query($conn, "INSERT INTO `users` (name, email, password, role) 
            VALUES ('$name', '$email', '$pass', '$role')") or die('query failed');
            $message[] = "Enregistré avec succès ! Vous pouvez maintenant vous connecter.";
            if ($role === 'admin') {
                header('refresh:2; url=login.php');
            } else {
                header('refresh:2; url=login.php');
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Inscription - Boutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .register-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .register-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
        }

        .register-box h3 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 30px;
            font-weight: 700;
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
            max-width: 450px;
            margin: 20px auto -10px auto;
            cursor: pointer;
        }

        .text-login {
            text-align: center;
            margin-top: 15px;
            font-size: 0.95rem;
        }

        .text-login a {
            text-decoration: none;
            font-weight: 600;
            color: #0d6efd;
        }

        .text-login a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php if (isset($message)) : 
    $allMessages = implode(' ', $message);
    $alertType = (strpos($allMessages, 'succès') !== false) ? 'success' : 'danger';
?>
    <div class="alert alert-<?= $alertType ?> alert-message text-center" onclick="this.remove();">
        <?= htmlspecialchars(implode('<br>', $message)) ?>
    </div>
<?php endif; ?>

<div class="register-container">
    <div class="register-box">
        <h3>Créer un compte</h3>
        <form method="post" novalidate>
            <div class="form-floating mb-3 position-relative">
                <input type="text" name="name" class="form-control" id="name" placeholder="Nom d'utilisateur" required>
                <label for="name"><i class="fas fa-user me-2"></i>Nom d'utilisateur</label>
            </div>
            <div class="form-floating mb-3 position-relative">
                <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                <label for="email"><i class="fas fa-envelope me-2"></i>Email</label>
            </div>
            <div class="form-floating mb-3 position-relative">
                <input type="password" name="password" class="form-control" id="password" placeholder="Mot de passe" required>
                <label for="password"><i class="fas fa-lock me-2"></i>Mot de passe</label>
            </div>
            <div class="form-floating mb-3 position-relative">
                <input type="password" name="cpassword" class="form-control" id="cpassword" placeholder="Confirmer mot de passe" required>
                <label for="cpassword"><i class="fas fa-lock me-2"></i>Confirmer mot de passe</label>
            </div>
            <div class="form-floating mb-3">
                <select name="role" class="form-select" id="role" required>
                    <option value="">-- Sélectionnez un rôle --</option>
                    <option value="user">Utilisateur</option>
                    <option value="admin">Administrateur</option>
                </select>
                <label for="role"><i class="fas fa-user-tag me-2"></i>Rôle</label>
            </div>
            <input type="submit" name="submit" value="S'inscrire" class="btn btn-primary mt-2">
            <p class="text-login">Déjà un compte ? <a href="login.php">Se connecter</a></p>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
