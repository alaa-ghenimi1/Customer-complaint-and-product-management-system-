<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$reclamation_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$reclamation_id) {
    header("Location: afficher_rec.php");
    exit();
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=delice;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Correction de la jointure : r.produit_id = p.id
    $sql = "SELECT p.nom_produit, p.ville, p.emailuser, p.description AS produit_description, p.numrt, p.image, r.description AS reclamation_description 
            FROM Reclamation r
            JOIN Produit p ON r.produit_id = p.id
            WHERE r.id = :id AND p.user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $reclamation_id, ':user_id' => $user_id]);
    $reclamation = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reclamation) {
        echo "Réclamation introuvable ou non autorisée.";
        exit();
    }

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit();
}

$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom_produit = trim($_POST["nom_produit"]);
    $ville = trim($_POST["ville"]);
    $emailuser = trim($_POST["emailuser"]);
    $description_produit = trim($_POST["description_produit"]);
    $description_reclamation = trim($_POST["description_reclamation"]);
    $numrt = trim($_POST["phone"]);
    $image_path = $reclamation['image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $image_name = basename($_FILES['image']['name']);
        $image_path = $upload_dir . $image_name;

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['image']['type'], $allowed_types)) {
            die("Type de fichier non supporté.");
        }

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
            die("Erreur lors du téléchargement de l'image.");
        }
    }

    try {
        // Mise à jour du produit
        $sql_produit = "UPDATE Produit 
                        SET nom_produit=:nom_produit, ville=:ville, emailuser=:emailuser, description=:description, numrt=:numrt, image=:image 
                        WHERE id=:id AND user_id=:user_id";
        $stmt_produit = $pdo->prepare($sql_produit);
        $stmt_produit->execute([
            ':nom_produit'=>$nom_produit,
            ':ville'=>$ville,
            ':emailuser'=>$emailuser,
            ':description'=>$description_produit,
            ':numrt'=>$numrt,
            ':image'=>$image_path,
            ':id'=>$reclamation['produit_id'] ?? $reclamation_id, // sécurité si produit_id manquant
            ':user_id'=>$user_id
        ]);

        // Mise à jour de la réclamation
        $sql_reclamation = "UPDATE Reclamation SET description=:description WHERE id=:id";
        $stmt_reclamation = $pdo->prepare($sql_reclamation);
        $stmt_reclamation->execute([
            ':description'=>$description_reclamation,
            ':id'=>$reclamation_id
        ]);

        $success = true;

    } catch (PDOException $e) {
        die("Erreur lors de la mise à jour : ".$e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modifier Réclamation</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container mt-5">
<h2>Modifier une Réclamation</h2>
<form action="modifer_rec.php?id=<?= $reclamation_id; ?>" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="nom_produit" class="form-label">Nom du produit</label>
        <input type="text" class="form-control" id="nom_produit" name="nom_produit" value="<?= htmlspecialchars($reclamation['nom_produit']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="ville" class="form-label">Ville</label>
        <input type="text" class="form-control" id="ville" name="ville" value="<?= htmlspecialchars($reclamation['ville']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="emailuser" class="form-label">Email de l'utilisateur</label>
        <input type="email" class="form-control" id="emailuser" name="emailuser" value="<?= htmlspecialchars($reclamation['emailuser']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="phone" class="form-label">Numéro de téléphone</label>
        <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($reclamation['numrt']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="description_produit" class="form-label">Description du produit</label>
        <textarea class="form-control" id="description_produit" name="description_produit" required><?= htmlspecialchars($reclamation['produit_description']); ?></textarea>
    </div>
    <div class="mb-3">
        <label for="description_reclamation" class="form-label">Description de la réclamation</label>
        <textarea class="form-control" id="description_reclamation" name="description_reclamation" required><?= htmlspecialchars($reclamation['reclamation_description']); ?></textarea>
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Image</label>
        <input type="file" class="form-control" id="image" name="image">
        <p class="text-muted">Image actuelle : <?= htmlspecialchars($reclamation['image']); ?></p>
    </div>
    <button type="submit" class="btn btn-primary">Mettre à jour</button>
</form>
</div>

<?php if($success): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Réclamation modifiée',
        text: 'Votre réclamation a été mise à jour avec succès !',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = 'afficher_rec.php';
    });
});
</script>
<?php endif; ?>

</body>
</html>
