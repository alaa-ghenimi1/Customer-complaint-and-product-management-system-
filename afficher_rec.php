<?php
session_start();
include "config.php";

if (!isset($_SESSION['email']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=delice;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT 
                p.nom_produit, 
                p.ville, 
                p.emailuser, 
                p.numrt, 
                p.image,
                r.id AS reclamation_id, 
                r.description AS reclamation_description
            FROM reclamation r
            INNER JOIN produit p ON r.produit_id = p.id
            WHERE p.user_id = :user_id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $user_id]);
    $reclamations = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Réclamations</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
          body {
            background: linear-gradient(to bottom, #2196F3, #BBDEFB);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 28px;
            font-weight: bold;
            color: #343a40;
            text-align: center;
            margin-bottom: 20px;
        }

        .table thead {
            background-color: #343a40;
            color: white;
        }

        .table img {
            border-radius: 8px;
            width: 80px;
            height: 80px;
            object-fit: cover;
        }

        .btn {
            border-radius: 20px;
            font-size: 14px;
            padding: 8px 16px;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .text-muted {
            color: #6c757d;
        }

        .mb-4 {
            margin-bottom: 1.5rem;
        }

        .table td, .table th {
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>Liste de vos Réclamations</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Retour</a>

    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>Nom du Produit</th>
                <th>Ville</th>
                <th>Email</th>
                <th>Numéro de Téléphone</th>
                <th>Image</th>
                <th>Description de la Réclamation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($reclamations)): ?>
                <?php foreach ($reclamations as $reclamation): ?>
                    <tr>
                        <td><?= htmlspecialchars($reclamation['nom_produit']) ?></td>
                        <td><?= htmlspecialchars($reclamation['ville']) ?></td>
                        <td><?= htmlspecialchars($reclamation['emailuser']) ?></td>
                        <td><?= htmlspecialchars($reclamation['numrt']) ?></td>
                        <td>
                            <?php if (!empty($reclamation['image'])): ?>
                                <img src="<?= htmlspecialchars($reclamation['image']) ?>" alt="Image du produit" width="80" height="80" />
                            <?php else: ?>
                                Pas d'image
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($reclamation['reclamation_description']) ?></td>
                        <td>
                            <a href="modifer_rec.php?id=<?= $reclamation['reclamation_id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
                            <a href="delete_rec.php?id=<?= $reclamation['reclamation_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette réclamation ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">Aucune réclamation trouvée pour votre compte.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
