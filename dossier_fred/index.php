<?php
session_start();
include '_conf.php';

if (isset($_POST["send_deco"])) {
    session_destroy();
    header('Location: index.php');
    exit();
}

$erreur = "";

if (isset($_POST['send_con'])) {
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);
    
    if (empty($login) || empty($password)) {
        $erreur = "Veuillez remplir tous les champs";
    } else {
        $utilisateur = verifierUtilisateur($login, $password);
        
        if ($utilisateur) {
            $_SESSION['id'] = $utilisateur['num'];
            $_SESSION['login'] = $utilisateur['login'];
            $_SESSION['type'] = $utilisateur['type'];
            $_SESSION['nom'] = $utilisateur['nom'];
            $_SESSION['prenom'] = $utilisateur['prenom'];
            $_SESSION['id_eleve'] = $utilisateur['id_eleve'] ?? $utilisateur['num'];
            
            header('Location: accueil.php');
            exit();
        } else {
            $erreur = "❌ Erreur : Login ou mot de passe incorrect.";
        }
    }
}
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 420px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }
        
        .login-header h1 {
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 28px;
            font-weight: 700;
        }
        
        .login-header p {
            color: #718096;
            font-size: 15px;
            margin-top: 8px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #4a5568;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            background: #f8fafc;
            color: #2d3748;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-group input::placeholder {
            color: #a0aec0;
        }
        
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .error-message {
            background-color: #fed7d7;
            color: #c53030;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid #e53e3e;
            font-size: 14px;
            text-align: center;
            font-weight: 500;
        }
        
        .signup-link {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }
        
        .signup-link p {
            color: #718096;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: color 0.2s;
        }
        
        .signup-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .password-forgot {
            text-align: center;
            margin-top: 20px;
        }
        
        .password-forgot a {
            color: #718096;
            font-size: 14px;
            text-decoration: none;
            transition: color 0.2s;
        }
        
        .password-forgot a:hover {
            color: #667eea;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 25px;
            }
            
            body {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🎓 Plateforme Stage</h1>
            <p>Connexion à votre espace</p>
        </div>

        <?php if (!empty($erreur)): ?>
            <div class="error-message"><?php echo $erreur; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="login">Identifiant</label>
                <input type="text" id="login" name="login" placeholder="Votre login" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="Votre mot de passe" required>
            </div>

            <button type="submit" name="send_con" value="send_con" class="btn-login">Se connecter</button>
        </form>

        <div class="password-forgot">
            <a href="oublie.php">Mot de passe oublié ?</a>
        </div>

        <div class="signup-link">
            <p>Première visite ?</p>
            <a href="inscription.php">📝 Créer un compte</a>
        </div>
    </div>
</body>
</html>