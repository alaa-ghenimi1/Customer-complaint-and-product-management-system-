<?php

try {
    $pdo = new PDO("mysql:host=localhost;dbname=delice", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  
    $sql_reclamations = "
        SELECT r.id AS reclamation_id, 
               p.nom_produit, 
               p.emailuser, 
               p.ville, 
               p.numrt, 
               p.image, 
               r.description, 
               r.date_ajout
        FROM reclamation r
        JOIN produit p ON r.produit_id = p.id
    ";
    $stmt_reclamations = $pdo->query($sql_reclamations);
    $reclamations = $stmt_reclamations->fetchAll(PDO::FETCH_ASSOC);


    $total_reclamations = count($reclamations);

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
         body {
            background: linear-gradient(to bottom, #2196F3, #BBDEFB);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .sidebar {
            background-color: #0056b3;
            color: white;
            min-height: 100vh;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 5px;
            margin: 5px 10px;
        }
        .sidebar a:hover {
            background-color: #004080;
        }
        .dashboard-header {
            text-align: center;
            padding: 10px;
        }
        .dashboard-header img {
            width: 80px;
        }
        .table img {
            width: 60px;
            height: auto;
            border-radius: 5px;
        }
        .content {
            padding: 30px;
        }
        .card {
            border-radius: 10px;
        }
        .btn-action {
            width: 100px;
        }
        .dash{
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
        
            <div class="col-md-2 sidebar">
                <div class="dashboard-header">
                    <img src="img/logo.png" alt="Delice Logo">
                </div>
                <div class="dash">
                    <h3>Dashboard</h3>
                </div>
                <a href="#"><i class="fas fa-list"></i> Les Réclamations</a>
                <a href="compte_client.php"><i class="fas fa-users"></i> Comptes Clients</a>
                <a href="index.php" class="btn btn-light text-dark w-100 mt-3"><i class="fas fa-arrow-left"></i> Retour</a>
                <a href="login_admin.php" class="btn btn-danger w-100 mt-2"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </div>

            <div class="col-md-10 content">
                <h2 class="mb-4">Les Réclamations</h2>

            
                <div class="card shadow-sm">
                    <div class="card-body">
                        <table class="table table-bordered table-hover text-center">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th>#</th>
                                    <th>Produit</th>
                                    <th>Email</th>
                                    <th>Ville</th>
                                    <th>Téléphone</th>
                                    <th>Image</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reclamations as $reclamation): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($reclamation['reclamation_id']) ?></td>
                                        <td><?= htmlspecialchars($reclamation['nom_produit']) ?></td>
                                        <td><?= htmlspecialchars($reclamation['emailuser']) ?></td>
                                        <td><?= htmlspecialchars($reclamation['ville']) ?></td>
                                        <td><?= htmlspecialchars($reclamation['numrt']) ?></td>
                                        <td>
                                            <img src="<?= htmlspecialchars($reclamation['image']) ?>" alt="Image">
                                        </td>
                                        <td><?= htmlspecialchars($reclamation['description']) ?></td>
                                        <td><?= date("d/m/Y", strtotime($reclamation['date_ajout'])) ?></td>
                                        <td>
                                            <a href="repandre.php?id=<?= $reclamation['reclamation_id'] ?>" class="btn btn-success btn-sm btn-action"><i class="fas fa-reply"></i> Répondre</a>
                                            <a href="admin_delete.php?id=<?= $reclamation['reclamation_id'] ?>" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Êtes-vous sûr ?')">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>Nombre total de réclamations : <strong><?= $total_reclamations ?></strong></h5>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
