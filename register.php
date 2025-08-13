<?php
session_start();
require_once "config.php";

$email = $password = $confirm_password = $name = $lastname = $phone = "";
$email_err = $password_err = $confirm_password_err = $name_err = $lastname_err = $phone_err = "";
$inscription_reussie = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $input_email = trim($_POST["email"]);
    if (empty($input_email)) {
        $email_err = "Veuillez entrer une adresse email.";
    } elseif (!filter_var($input_email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "Adresse email invalide.";
    } else {
        $email = htmlspecialchars($input_email);
        $sql = "SELECT id FROM user WHERE email = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) > 0) {
                    $email_err = "Cet email est déjà utilisé.";
                }
            }
            mysqli_stmt_close($stmt);
        }
    }

    $input_password = trim($_POST["password"]);
    if (empty($input_password)) {
        $password_err = "Veuillez entrer un mot de passe.";
    } elseif (strlen($input_password) < 6) {
        $password_err = "Le mot de passe doit comporter au moins 6 caractères.";
    } else {
        $password = htmlspecialchars($input_password);
    }

    $input_confirm_password = trim($_POST["confirm_password"]);
    if (empty($input_confirm_password)) {
        $confirm_password_err = "Veuillez confirmer le mot de passe.";
    } elseif ($password !== $input_confirm_password) {
        $confirm_password_err = "Les mots de passe ne correspondent pas.";
    }

    $name = trim($_POST["name"]);
    if (empty($name)) {
        $name_err = "Veuillez entrer votre prénom.";
    }

    $lastname = trim($_POST["lastname"]);
    if (empty($lastname)) {
        $lastname_err = "Veuillez entrer votre nom.";
    }

    $phone = trim($_POST["phone"]);
    if (empty($phone)) {
        $phone_err = "Veuillez entrer un numéro de téléphone.";
    } elseif (!preg_match("/^[0-9]{8}$/", $phone)) {
        $phone_err = "Numéro de téléphone invalide. Il doit contenir 8 chiffres.";
    }

    if (empty($email_err) && empty($password_err) && empty($confirm_password_err) && empty($name_err) && empty($lastname_err) && empty($phone_err)) {
        $sql = "INSERT INTO user (email, password) VALUES (?, ?)";
        if ($stmt = mysqli_prepare($link, $sql)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "ss", $email, $hashed_password);

            if (mysqli_stmt_execute($stmt)) {
                $user_id = mysqli_insert_id($link);
                $sql_client = "INSERT INTO client (id, name, lastname, phone) VALUES (?, ?, ?, ?)";
                if ($stmt_client = mysqli_prepare($link, $sql_client)) {
                    mysqli_stmt_bind_param($stmt_client, "isss", $user_id, $name, $lastname, $phone);
                    if (mysqli_stmt_execute($stmt_client)) {
                        $inscription_reussie = true;
                    }
                    mysqli_stmt_close($stmt_client);
                }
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
    <title>Inscription avec Logo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: linear-gradient(to bottom, #4a90e2, #87ceeb); height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; }
        .wrapper { width: 100%; max-width: 800px; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); display: flex; }
        .left-section { width: 40%; background: #007bff; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .left-section img { max-width: 100%; height: auto; }
        .right-section { width: 60%; padding: 40px; }
        .form-title { color: #4a90e2; font-size: 1.5rem; text-align: center; margin-bottom: 20px; }
        .btn-primary { background-color: #007bff; border-color: #007bff; }
        .btn-primary:hover { background-color: #0056b3; }
        .back-link { text-align: center; margin-top: 10px; }
        .back-link a { color: #007bff; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="left-section">
        <img src="img/logo.png" alt="Délice Holding">
    </div>
    <div class="right-section">
        <h2 class="form-title">Formulaire d'inscription</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group mb-3">
                <label>Email</label>
                <input type="text" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($email); ?>">
                <span class="invalid-feedback"><?php echo $email_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="confirm_password" class="form-control <?php echo (!empty($confirm_password_err)) ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $confirm_password_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <label>Prénom</label>
                <input type="text" name="name" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($name); ?>">
                <span class="invalid-feedback"><?php echo $name_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <label>Nom</label>
                <input type="text" name="lastname" class="form-control <?php echo (!empty($lastname_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($lastname); ?>">
                <span class="invalid-feedback"><?php echo $lastname_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <label>Téléphone</label>
                <input type="text" name="phone" class="form-control <?php echo (!empty($phone_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($phone); ?>">
                <span class="invalid-feedback"><?php echo $phone_err; ?></span>
            </div>
            <div class="form-group d-grid">
                <input type="submit" class="btn btn-primary" value="S'inscrire">
            </div>
        </form>
        <div class="back-link">
            <a href="login.php">Retour à la page de connexion</a>
        </div>
    </div>
</div>

<?php if ($inscription_reussie): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Inscription réussie !',
        text: 'Vous êtes bien inscrit.',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = 'login.php';
    });
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
