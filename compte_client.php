<?php

try {
    $pdo = new PDO("mysql:host=localhost;dbname=delice", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

   
    $sql_reclamations = "
        SELECT p.id AS reclamation_id, p.ville, p.emailuser, p.numrt, p.image, 
               p.description, p.nom_produit 
        FROM Produit p
    ";
    $stmt_reclamations = $pdo->query($sql_reclamations);
    $reclamations = $stmt_reclamations->fetchAll(PDO::FETCH_ASSOC);

    $sql_clients = "
        SELECT c.id, c.name, c.lastname, c.phone, u.email
        FROM Client c
        INNER JOIN User u ON c.id = u.id
    ";
    $stmt_clients = $pdo->query($sql_clients);
    $clients = $stmt_clients->fetchAll(PDO::FETCH_ASSOC);

   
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
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="dashboard-header">
                    <img src="img/logo.png" alt="Delice Logo">
                </div>

                <div class="dash">
                <h3>Dashboard</h3>
                </div>
                <a href="admin.php"><i class="fas fa-list"></i> Les Réclamations</a>
                <a href="compte_client.php"><i class="fas fa-user"></i> Comptes Clients</a>
                <a href="admin.php" class="btn btn-light text-dark w-100 mt-3"><i class="fas fa-arrow-left"></i> Retour</a>
                <a href="login_admin.php" class="btn btn-danger w-100 mt-2"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </div>

        
            <div class="col-md-10 p-4">
                <h2 class="mb-4">Les clients</h2>

              
                <div class="card">
                    <div class="card-body">
                        <table class="table table-bordered table-striped text-center">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($clients as $client): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($client['id']) ?></td>
                                        <td><?= htmlspecialchars($client['name']) ?></td>
                                        <td><?= htmlspecialchars($client['lastname']) ?></td>
                                        <td><?= htmlspecialchars($client['email']) ?></td>
                                        <td><?= htmlspecialchars($client['phone']) ?></td>
                                      
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>