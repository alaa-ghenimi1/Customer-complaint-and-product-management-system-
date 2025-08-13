<?php
session_start();


if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit();
}

require_once "config.php";

$id = $_SESSION["user_id"];
$name = "";

try {
  
    $pdo = new PDO("mysql:host=localhost;dbname=delice", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT name FROM client WHERE id = :id";  
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

  
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $name = $user['name'];  
    } else {
      
        $name = "Utilisateur inconnu";
    }
} catch (PDOException $e) {
   
    $name = "Erreur lors de la récupération du nom.";
    echo "Erreur : " . $e->getMessage();
    exit();
}

$pdo = null; 
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Client - Délice</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
        }
        .header {
            background-color: #007bff;
            padding: 15px 20px;
        }
        .header img {
            height: 50px;
        }
        .header .nav-link {
            color: white !important;
            font-weight: bold;
            transition: color 0.3s, background-color 0.3s;
        }
        .header .nav-link:hover {
            background-color: #004494;
            border-radius: 5px;
            padding: 5px 10px;
        }
        .welcome-text h1 {
            color: #007bff;
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
            border: none;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
        .award-image img {
            width: 100%;
            max-width: 350px;
            border-radius: 10px;
        }
        .welcome-text {
            margin-bottom: 30px;
        }
    </style>
</head>
<body>


<nav class="header navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <img src="img/logo.png" alt="Logo Délice">
        </a>
        <div class="d-flex">
            <a href="add_reclamation.php" class="nav-link mx-2">Ajouter une réclamation</a>
            <a href="afficher_rec.php" class="nav-link mx-2">Mes reclamations</a>
            <a href="logout.php" class="nav-link mx-2">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row align-items-center">
      
        <div class="col-md-6 welcome-text">
            <h1 class="display-5 fw-bold">Bienvenue Dans Notre Espace Client</h1>
            <hr color="#007bff" >
            <p class="fs-5">Bienvenue <?= htmlspecialchars($name); ?>, nous sommes heureux de vous voir utiliser notre produit.</p>
            <a href="profil.php" class="btn btn-custom px-4 py-2">Profil</a>
        </div>
   
        <div class="col-md-6 text-center">
            <img src="img/deliche_holding_ca_2023.jpg" alt="Service Client de l'année 2022" class="award-image">
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
