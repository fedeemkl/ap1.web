<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/phpmailer/Exception.php';
require __DIR__ . '/phpmailer/PHPMailer.php';
require __DIR__ . '/phpmailer/SMTP.php';

include "_conf.php"; // Configuration BDD
include "_smtp.php"; // Configuration SMTP

function chaineAleatoire($longueur = 10) {
    // Inclut lettres, chiffres et caractères spéciaux courants
    $caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()-_=+[]{};:,.<>?';
    $chaine = '';
    $maxIndex = strlen($caracteres) - 1;

    for ($i = 0; $i < $longueur; $i++) {
        $indexAleatoire = random_int(0, $maxIndex);
        $chaine .= $caracteres[$indexAleatoire];
    }

    return $chaine;
}

// Exemple d'utilisation
 //echo chaineAleatoire();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {

    $lemail = $_POST['email'];

    // Connexion à la BDD
    $bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);
    if (!$bdd) {
        die("Connexion échouée : " . mysqli_connect_error());
    }

    $requete = "SELECT login, motdepasse FROM utilisateur WHERE email=?";
    $stmt = mysqli_prepare($bdd, $requete);
    mysqli_stmt_bind_param($stmt, "s", $lemail);
    mysqli_stmt_execute($stmt);
    $resultat = mysqli_stmt_get_result($stmt);

    if ($donnees = mysqli_fetch_assoc($resultat)) {

        $login = $donnees['login'];
        $mdp   = $donnees['motdepasse'];

        // Envoi du mail avec PHPMailer
        $mail = new PHPMailer(true);

        // Correction : nom de fonction correct
        $newmdp = chaineAleatoire(10); // <--- Corrected function name (was: genererchaineAleatoire)
        

        // Correction : point-virgule manquant
        $mdphash = md5($newmdp); // <--- Added semicolon

        $requete2 = "UPDATE utilisateur SET motdepasse = ? WHERE email = ?";
        $stmt2 = mysqli_prepare($bdd, $requete2);
        mysqli_stmt_bind_param($stmt2, "ss", $mdphash, $lemail);
        if (!mysqli_stmt_execute($stmt2)) {
            echo "<br>Erreur : " . mysqli_error($bdd) . "<br>";
        }

        try {
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USERNAME;
            $mail->Password   = SMTP_PASSWORD;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = SMTP_PORT;

            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $mail->addAddress($lemail, $login);

            $mail->isHTML(true);
            $mail->Subject = 'Oubli de votre mot de passe';

            // Correction : afficher le NOUVEAU mot de passe, pas l'ancien
            $mail->Body    = "Bonjour $login,<br><br>Voici votre nouveau mot de passe : <strong>$newmdp</strong>";
            $mail->AltBody = "Bonjour $login, voici votre nouveau mot de passe : $newmdp.";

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
