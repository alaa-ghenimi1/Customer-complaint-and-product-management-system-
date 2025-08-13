<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$message_envoye = false;

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $reclamation_id = $_GET['id'];
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=delice;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT p.emailuser, p.nom_produit
                FROM Reclamation r
                JOIN Produit p ON r.produit_id = p.id
                WHERE r.id = :reclamation_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':reclamation_id', $reclamation_id, PDO::PARAM_INT);
        $stmt->execute();
        $reclamation = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reclamation) {
            echo "<div class='alert alert-danger mt-5 text-center'>Réclamation non trouvée.</div>";
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
            $message = $_POST['message'];
            $to = $reclamation['emailuser'];
            $subject = "Reponse a votre reclamation concernant " . $reclamation['nom_produit'];
            $body = "Bonjour,\n\n" . $message . "\n\nCordialement,\nL equipe Delice";

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'ghenimialaa14@gmail.com';
                $mail->Password = 'cwlc vren icya dxlr';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('ghenimialaa14@gmail.com', 'Delice');
                $mail->addAddress($to);

                $mail->Subject = $subject;
                $mail->Body = $body;

                $mail->send();
                $message_envoye = true;
            } catch (Exception $e) {
                $erreur_mail = "Erreur lors de l'envoi du mail: {$mail->ErrorInfo}";
            }
        }

    } catch (PDOException $e) {
        echo "<div class='alert alert-danger mt-5 text-center'>Erreur : " . $e->getMessage() . "</div>";
        exit();
    }

} else {
    echo "<div class='alert alert-warning mt-5 text-center'>ID de réclamation non valide.</div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Répondre à la Réclamation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<style>
         body {
            background: linear-gradient(to bottom, #2196F3, #BBDEFB);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
</style>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Répondre à la réclamation</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="message" class="form-label">Votre message :</label>
                    <textarea id="message" name="message" class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-success">Envoyer la réponse</button>
                <a href="afficher_rec.php" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
    <a href="admin.php" class="btn btn-primary mt-3">Retour à l'administration</a>
</div>

<?php if ($message_envoye): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Message envoyé !',
        text: 'Votre réponse a bien été envoyée.',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'OK'
    });
</script>
<?php elseif (isset($erreur_mail)): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Erreur !',
        text: '<?php echo $erreur_mail; ?>',
        confirmButtonColor: '#d33',
        confirmButtonText: 'OK'
    });
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
