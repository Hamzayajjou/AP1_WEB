<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/phpmailer/Exception.php';
require __DIR__ . '/phpmailer/PHPMailer.php';
require __DIR__ . '/phpmailer/SMTP.php';

include "_conf.php"; // Configuration BDD

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {

    $lemail = $_POST['email'];

    // Connexion à la BDD
    $bdd = mysqli_connect(hostname: $serveurBDD, $userBDD, $mdpBDD, $nomBDD);
    if (!$bdd) {
        die("Connexion échouée : " . mysqli_connect_error());
    }

    // Chercher l'utilisateur par email
    $requete = "SELECT login, motdepasse FROM utilisateur WHERE email='$lemail'";
    $resultat = mysqli_query($bdd, $requete);

    if ($donnees = mysqli_fetch_assoc($resultat)) {

        $login = $donnees['login'];
        $mdp   = $donnees['motdepasse'];

        // Envoi du mail avec PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.hostinger.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'contact@sioslam.fr';
            $mail->Password   = '&5&Y@*QHb';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('contact@sioslam.fr', 'CONTACT SIOSLAM');
            $mail->addAddress($lemail, $login);

            $mail->isHTML(true);
            $mail->Subject = 'Oubli de votre mot de passe';
            $mail->Body    = "Bonjour $login,<br><br>Voici votre mot de passe : <strong>$mdp</strong>";
            $mail->AltBody = "Bonjour $login, voici votre mot de passe : $mdp";

            $mail->send();
            $message = "Email envoyé ! Vérifiez votre boîte mail.";

        } catch (Exception $e) {
            $message = "Erreur d'envoi : " . $mail->ErrorInfo;
        }

    } else {
        $message = "Aucun utilisateur trouvé avec cet email.";
    }

    mysqli_close($bdd);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Retrouvez votre mot de passe</title>
</head>
<body>
<h2>Retrouvez votre mot de passe</h2>
<hr>

<?php if (!empty($message)): ?>
    <p><?php echo $message; ?></p>
<?php endif; ?>

<form method="post">
    <label>Saisir votre email :</label><br>
    <input type="email" name="email" required>
    <input type="submit" value="Envoyer">
</form>

</body>
</html>
