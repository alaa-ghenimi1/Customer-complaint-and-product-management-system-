<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['email'])) {
    header("Location: login.php"); 
    exit();
}

$email_user = $_SESSION['email']; 
$email_err = $name_err = $lastname_err = $phone_err = $password_err = $new_password_err = $confirm_new_password_err = "";
$modification_reussie = false;

try {
    $pdo = new PDO("mysql:host=localhost;dbname=delice", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "SELECT u.email, c.name, c.lastname, c.phone
            FROM user u
            JOIN client c ON u.id = c.id
            WHERE u.email = :email_user";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email_user', $email_user);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $email = $user['email'];
        $name = $user['name'];
        $lastname = $user['lastname'];
        $phone = $user['phone'];
    } else {
        echo "Utilisateur introuvable.";
        exit();
    }

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    if (empty($name)) $name_err = "Veuillez entrer votre prénom.";

    $lastname = trim($_POST["lastname"]);
    if (empty($lastname)) $lastname_err = "Veuillez entrer votre nom.";

    $phone = trim($_POST["phone"]);
    if (empty($phone)) $phone_err = "Veuillez entrer un numéro de téléphone.";
    elseif (!preg_match("/^[0-9]{8}$/", $phone)) $phone_err = "Numéro de téléphone invalide. Il doit contenir 8 chiffres.";

    $input_current_password = trim($_POST["current_password"]);
    if (!empty($input_current_password)) {
        $sql = "SELECT password FROM user WHERE email = :email_user";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':email_user', $email_user);
        $stmt->execute();
        $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user_data && !password_verify($input_current_password, $user_data['password'])) {
            $password_err = "Le mot de passe actuel est incorrect.";
        }
    }

    $input_new_password = trim($_POST["new_password"]);
    if (!empty($input_new_password) && strlen($input_new_password) < 6) {
        $new_password_err = "Le mot de passe doit comporter au moins 6 caractères.";
    }

    $input_confirm_new_password = trim($_POST["confirm_new_password"]);
    if (!empty($input_confirm_new_password) && $input_new_password !== $input_confirm_new_password) {
        $confirm_new_password_err = "Les mots de passe ne correspondent pas.";
    }

    if (empty($name_err) && empty($lastname_err) && empty($phone_err) && empty($password_err) && empty($new_password_err) && empty($confirm_new_password_err)) {
        try {
            $sql = "UPDATE client SET name = ?, lastname = ?, phone = ? WHERE id = (SELECT id FROM user WHERE email = ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $lastname, $phone, $email_user]);

            if (!empty($input_new_password)) {
                $new_password_hashed = password_hash($input_new_password, PASSWORD_DEFAULT);
                $sql_password = "UPDATE user SET password = ? WHERE email = ?";
                $stmt_password = $pdo->prepare($sql_password);
                $stmt_password->execute([$new_password_hashed, $email_user]);
            }
            $modification_reussie = true; // Indicateur pour la popup
        } catch (PDOException $e) {
            die("Erreur lors de la mise à jour : " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modifier vos informations</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { background: linear-gradient(to bottom, #2196F3, #BBDEFB); height: 100vh; display: flex; justify-content: center; align-items: center; }
.wrapper { background: white; max-width: 500px; margin: 50px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); }
</style>
</head>
<body>
<div class="container">
    <div class="wrapper">
        <h2 class="text-center">Modifier vos informations</h2>
        <p class="text-center">Veuillez modifier vos informations ci-dessous.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="form-container">
            <div class="form-group mb-3">
                <label>Email</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($email); ?>" readonly>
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
            <div class="form-group mb-3">
                <label>Mot de passe actuel</label>
                <input type="password" name="current_password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <label>Nouveau mot de passe</label>
                <input type="password" name="new_password" class="form-control <?php echo (!empty($new_password_err)) ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $new_password_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <label>Confirmer le nouveau mot de passe</label>
                <input type="password" name="confirm_new_password" class="form-control <?php echo (!empty($confirm_new_password_err)) ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $confirm_new_password_err; ?></span>
            </div>
            <div class="form-group d-grid">
                <input type="submit" class="btn btn-primary" value="Mettre à jour">
            </div>
            <p class="mt-3 text-center"><a href="index.php">Retour </a></p>
        </form>
    </div>
</div>

<?php if($modification_reussie): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Modifications enregistrées !',
    text: 'Vos informations ont été mises à jour avec succès.',
    confirmButtonColor: '#3085d6',
    confirmButtonText: 'OK'
});
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
