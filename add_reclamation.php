<?php
session_start();
include "config.php";

$ville = $emailuser = $description = $phone = $image_path = $nom_produit = "";
$ville_err = $emailuser_err = $description_err = $phone_err = $image_err = $nom_produit_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["ville"]))) {
        $ville_err = "Veuillez entrer la ville.";
    } else {
        $ville = trim($_POST["ville"]);
    }
    if (empty(trim($_POST["emailuser"]))) {
        $emailuser_err = "Veuillez entrer l'email de l'utilisateur.";
    } else {
        $emailuser = trim($_POST["emailuser"]);
    }
    if (empty(trim($_POST["description"]))) {
        $description_err = "Veuillez entrer la description de la réclamation.";
    } else {
        $description = trim($_POST["description"]);
    }
    if (empty(trim($_POST["phone"]))) {
        $phone_err = "Veuillez entrer le numéro de téléphone.";
    } else {
        $phone = trim($_POST["phone"]);
    }
    if (empty(trim($_POST["nom_produit"]))) {
        $nom_produit_err = "Veuillez entrer le nom du produit.";
    } else {
        $nom_produit = trim($_POST["nom_produit"]);
    }
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        echo "Erreur : utilisateur non connecté.";
        exit;
    }
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $image_name = basename($_FILES['image']['name']);
        $image_path = $upload_dir . $image_name;
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['image']['type'], $allowed_types)) {
            echo "Type de fichier non supporté. Veuillez télécharger une image.";
            exit;
        }
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
            echo "Erreur lors du téléchargement de l'image.";
            exit;
        }
    }
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=delice", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql_produit = "INSERT INTO Produit (nom_produit, ville, emailuser, description, numrt, image, user_id) 
                        VALUES (:nom_produit, :ville, :emailuser, :description, :numrt, :image, :user_id)";
        $stmt_produit = $pdo->prepare($sql_produit);
        $stmt_produit->execute([
            ':nom_produit' => $nom_produit,
            ':ville' => $ville,
            ':emailuser' => $emailuser,
            ':description' => $description,
            ':numrt' => $phone,
            ':image' => $image_path,
            ':user_id' => $user_id
        ]);
        $produit_id = $pdo->lastInsertId();
        $sql_reclamation = "INSERT INTO reclamation (produit_id, description, nums) VALUES (:produit_id, :description, :nums)";
        $stmt_reclamation = $pdo->prepare($sql_reclamation);
        $stmt_reclamation->execute([
            ':produit_id' => $produit_id,
            ':description' => $description,
            ':nums' => $phone
        ]);
        $_SESSION['success_message'] = "Réclamation ajoutée avec succès ✅";
        header("Location: add_reclamation.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Erreur lors de l'insertion : " . $e->getMessage();
        header("Location: afficher_rec.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Réclamation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
          body {
            background: linear-gradient(to bottom, #2196F3, #BBDEFB);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .form-container {
            max-width: 800px;
            margin: 50px auto;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .form-header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .form-header h1 {
            font-size: 24px;
        }
        .form-logo {
            background-color: #007bff;
            padding: 20px;
            text-align: center;
        }
        .form-logo img {
            max-width: 150px;
        }
        .form-body {
            padding: 30px;
        }
        .form-footer {
            text-align: center;
            margin-top: 20px;
        }
        .form-footer a {
            color: #007bff;
            text-decoration: none;
        }
        .form-footer a:hover {
            text-decoration: underline;
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
            border: none;
            width: 100%;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="form-container row">
        <div class="form-logo col-md-4 d-flex align-items-center justify-content-center">
            <img src="img/logo.png" alt="Délice Holding Logo">
        </div>
        <div class="form-body col-md-8">
            <div class="form-header">
                <h1>Ajouter une Réclamation</h1>
            </div>
            <form action="add_reclamation.php" method="POST" enctype="multipart/form-data">
                 <div class="mb-3">
                    <label for="nom_produit" class="form-label">Nom produit</label>
                    <input type="text" class="form-control" id="nom_produit" name="nom_produit" required>
                </div> 
                <div class="mb-3">
                    <label for="ville" class="form-label">Ville</label>
                    <input type="text" class="form-control" id="ville" name="ville" required>
                </div>
                <div class="mb-3">
                    <label for="emailuser" class="form-label">Email de l'utilisateur</label>
                    <input type="email" class="form-control" id="emailuser" name="emailuser" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Numéro de téléphone</label>
                    <input type="text" class="form-control" id="phone" name="phone" required>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Choisir un fichier</label>
                    <input type="file" class="form-control" id="image" name="image">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Votre Réclamation</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-custom">Réclamer</button>
            </form>
            <div class="form-footer">
                <p><a href="afficher_rec.php">Voir mes réclamations</a></p>
                <p><a href="index.php">Retour</a></p>
            </div>
        </div>
    </div>
</div>
<?php if (isset($_SESSION['success_message'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Succès',
    text: '<?php echo $_SESSION['success_message']; ?>',
    confirmButtonColor: '#007bff'
});
</script>
<?php unset($_SESSION['success_message']); endif; ?>
<?php if (isset($_SESSION['error_message'])): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Erreur',
    text: '<?php echo $_SESSION['error_message']; ?>',
    confirmButtonColor: '#dc3545'
});
</script>
<?php unset($_SESSION['error_message']); endif; ?>
</body>
</html>
