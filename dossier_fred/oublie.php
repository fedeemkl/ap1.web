<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Formulaire Email</title>
</head>
<body>
<?php

// Connexion à la BDD
if ($bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD)) {
    echo "Connexion BDD réussie !<br>";
} else {
    echo "Erreur de connexion à la base de données.<br>";
}

// Vérifie si le formulaire a été soumis
if (isset($_POST['email'])) {
    $lemail = $_POST['email'];
    echo "Le formulaire a été envoyé avec comme email la valeur : " . htmlspecialchars($lemail);
} else {
?>
    <form method="post">
        <label>Saisir email :</label>
        <input type="text" name="email" required>
        <input type="submit" value="OK">
    </form>
<?php
}
?>
</body>
</html>
