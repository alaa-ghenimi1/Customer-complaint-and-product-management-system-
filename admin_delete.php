<?php

try {
    $pdo = new PDO("mysql:host=localhost;dbname=delice", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_GET['id']) && !empty($_GET['id'])) {
        $reclamation_id = intval($_GET['id']); 

 
        $sql_verif = "SELECT * FROM Reclamation WHERE id = :id";
        $stmt_verif = $pdo->prepare($sql_verif);
        $stmt_verif->bindParam(':id', $reclamation_id, PDO::PARAM_INT);
        $stmt_verif->execute();

        if ($stmt_verif->rowCount() > 0) {
          
            $sql_delete_reclamation = "DELETE FROM Reclamation WHERE id = :id";
            $stmt_delete_reclamation = $pdo->prepare($sql_delete_reclamation);
            $stmt_delete_reclamation->bindParam(':id', $reclamation_id, PDO::PARAM_INT);

            if ($stmt_delete_reclamation->execute()) {
               
                $sql_delete_produit = "DELETE FROM Produit WHERE id = :id";
                $stmt_delete_produit = $pdo->prepare($sql_delete_produit);
                $stmt_delete_produit->bindParam(':id', $reclamation_id, PDO::PARAM_INT);
                $stmt_delete_produit->execute();

           
                header("Location: admin.php?success=1");
                exit();
            } else {
               
                echo "Erreur : Impossible de supprimer la réclamation.";
            }
        } else {
           
            echo "Erreur : La réclamation avec l'ID $reclamation_id est déja supprimer par le client.";
        }
    } else {
      
        echo "Erreur : ID non spécifié ou invalide.";
    }
} catch (PDOException $e) {
   
    echo "Erreur : " . $e->getMessage();
    exit();
}
?>