<?php
session_start();
include '_conf.php'; // Fichier de configuration qui contient les variables de connexion.
if (isset($_POST["send_deco"]))
{
    session_destroy();
    echo "deconnexion réussi<br>";
}

// Test de la connexion à la BDD
$bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);
if (!$bdd) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}
// (Optionnel : tu peux afficher un message pour debug, à enlever en production)
// echo "Connexion à la base de données réussie.<br>";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Plateforme Stage</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .login-header p {
            color: #666;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
            font-size: 14px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .form-links {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .btn-link {
            flex: 1;
            padding: 10px;
            background: #f0f0f0;
            color: #333;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            display: block;
        }
        .btn-link:hover {
            background: #e0e0e0;
            border-color: #667eea;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        .signup-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .signup-link p {
            color: #666;
            font-size: 14px;
        }
        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🎓 Plateforme Stage</h1>
            <p>Bienvenue - Connectez-vous</p>
        </div>

        <form method="POST" action="accueil.php">
            <div class="form-group">
                <label for="login">👤 Login :</label>
                <input type="text" id="login" name="login" required>
            </div>

            <div class="form-group">
                <label for="password">🔒 Mot de passe :</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" name="send_con" value="send_con" class="btn-login">Se connecter</button>
        </form>

        <div class="form-links">
            <a href="oublie.php" class="btn-link">❓ Mot de passe oublié ?</a>
        </div>

        <div class="signup-link">
            <p>Pas encore inscrit ?</p>
            <a href="inscription.php">📝 Créer un compte</a>
        </div>
    </div>
</body>
</html>
