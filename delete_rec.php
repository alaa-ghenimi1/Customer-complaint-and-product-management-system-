<?php
session_start();
include "config.php";


if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}


if (isset($_GET['id'])) {
    $reclamation_id = $_GET['id'];

    try {
    
        $pdo = new PDO("mysql:host=localhost;dbname=delice;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql = "DELETE FROM reclamation WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $reclamation_id, PDO::PARAM_INT);
        $stmt->execute();
        header("Location: afficher_rec.php?message=deleted");
        exit();

    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
        exit();
    }
} else {
   
    header("Location: afficher_rec.php");
    exit();
}
?>
