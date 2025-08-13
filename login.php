<?php
session_start();
include "config.php"; 
error_reporting(E_ALL);
ini_set('display_errors', 1);

$email = $password = "";
$email_err = $password_err = $login_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    if (empty(trim($_POST["email"]))) {
        $email_err = "Veuillez entrer une adresse email.";
    } else {
        $email = trim($_POST["email"]);
    }

 
    if (empty(trim($_POST["password"]))) {
        $password_err = "Veuillez entrer un mot de passe.";
    } else {
        $password = trim($_POST["password"]);
    }

   
    if (empty($email_err) && empty($password_err)) {
        $sql = "SELECT id, email, password FROM User WHERE email = ?";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
           
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $email;
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $id, $email, $hashed_password);
                    if (mysqli_stmt_fetch($stmt)) {
                        if (password_verify($password, $hashed_password)) {
                            $_SESSION["loggedin"] = true;
                            $_SESSION["user_id"] = $id; 
                            $_SESSION["email"] = $email;
                            header("location: index.php");
                            exit;
                        } else {
                            $login_err = "Identifiant ou mot de passe invalide.";
                        }
                    }
                } else {
                    $login_err = "Identifiant ou mot de passe invalide.";
                }
            } else {
                echo "Quelque chose a mal tourné. Veuillez réessayer plus tard.";
            }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($link);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #2196F3, #BBDEFB);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            display: flex;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .login-logo {
            background-color: #2196F3; 
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-logo img {
            max-width: 150px;
        }

        .form-container {
            padding: 40px;
            max-width: 400px;
            width: 100%;
        }

        .form-container h2 {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-logo">
            <img src="img/logo.png" alt="Délice Holding">
        </div>
        <div class="form-container">
            <h2 class="text-center">Connexion</h2>
            <?php 
            if (!empty($login_err)) {
                echo "<div class='alert alert-danger'>$login_err</div>";
            }
            ?>
            <form action="login.php" method="post">
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse email</label>
                    <input type="text" id="email" name="email" 
                           class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" 
                           value="<?php echo htmlspecialchars($email); ?>">
                    <span class="invalid-feedback"><?php echo $email_err; ?></span>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" id="password" name="password" 
                           class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                    <span class="invalid-feedback"><?php echo $password_err; ?></span>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Connexion</button>
                </div>
                <div class="text-center mt-3">
                    <p>Vous n'avez pas de compte ? <a href="register.php" class="link-primary">Inscrivez-vous</a></p>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>