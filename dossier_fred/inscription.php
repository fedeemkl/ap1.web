<?php
session_start();
include '_conf.php';

$message = "";
$erreur = "";

if (isset($_POST['submit'])) {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $login = $_POST['login'] ?? '';
    $email = $_POST['email'] ?? '';
    $tel = $_POST['tel'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $type = $_POST['type'] ?? 2;

    if (empty($nom) || empty($prenom) || empty($login) || empty($email) || empty($password) || empty($password_confirm)) {
        $erreur = "Tous les champs obligatoires doivent être complétés.";
    } elseif ($password !== $password_confirm) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($password) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        $bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);
        
        if (!$bdd) {
            $erreur = "Erreur de connexion à la base de données.";
        } else {
            $login_escape = mysqli_real_escape_string($bdd, $login);
            $nom_escape = mysqli_real_escape_string($bdd, $nom);
            $prenom_escape = mysqli_real_escape_string($bdd, $prenom);
            $email_escape = mysqli_real_escape_string($bdd, $email);
            $tel_escape = mysqli_real_escape_string($bdd, $tel);
            
            $mdp_hash = md5($password);
            
            $requete_check = "SELECT login FROM utilisateur WHERE login = ?";
            $stmt_check = mysqli_prepare($bdd, $requete_check);
            mysqli_stmt_bind_param($stmt_check, "s", $login_escape);
            mysqli_stmt_execute($stmt_check);
            $result_check = mysqli_stmt_get_result($stmt_check);
            
            if (mysqli_num_rows($result_check) > 0) {
                $erreur = "Ce login est déjà utilisé.";
            } else {
                $requete = "INSERT INTO utilisateur (nom, prenom, login, motdepasse, email, tel, type, id_eleve) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($bdd, $requete);
                
                $id_eleve = NULL;
                mysqli_stmt_bind_param($stmt, "ssssssii", $nom_escape, $prenom_escape, $login_escape, $mdp_hash, $email_escape, $tel_escape, $type, $id_eleve);
                
                if (mysqli_stmt_execute($stmt)) {
                    $message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                    $_POST = array();
                } else {
                    $erreur = "Erreur lors de l'inscription : " . mysqli_error($bdd);
                }
            }
            
            mysqli_close($bdd);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .inscription-form {
            max-width: 400px;
            margin: 50px auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .inscription-form h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 3px;
            box-sizing: border-box;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }
        .btn-submit {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-submit:hover {
            background-color: #45a049;
        }
        .message {
            text-align: center;
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 3px;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .login-link a {
            color: #4CAF50;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="inscription-form">
    <h2>Créer un compte</h2>

    <?php if (!empty($message)): ?>
        <div class="message success"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if (!empty($erreur)): ?>
        <div class="message error"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="login">Login :</label>
            <input type="text" id="login" name="login" value="<?php echo isset($_POST['login']) ? htmlspecialchars($_POST['login']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="tel">Téléphone (optionnel) :</label>
            <input type="tel" id="tel" name="tel" value="<?php echo isset($_POST['tel']) ? htmlspecialchars($_POST['tel']) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="password_confirm">Confirmer le mot de passe :</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </div>

        <div class="form-group">
            <label for="type">Type de compte :</label>
            <select id="type" name="type">
                <option value="2">Élève</option>
                <option value="0">Professeur</option>
            </select>
        </div>

        <button type="submit" name="submit" class="btn-submit">S'inscrire</button>
    </form>

    <div class="login-link">
        Déjà inscrit ? <a href="index.php">Se connecter</a>
    </div>
</div>

</body>
</html>
