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
    $type = $_POST['type'] ?? 1; // 1 pour élève par défaut

    // Validation
    if (empty($nom) || empty($prenom) || empty($login) || empty($email) || empty($password)) {
        $erreur = "Tous les champs obligatoires doivent être complétés.";
    } elseif ($password !== $password_confirm) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($password) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } else {
        try {
            // Vérifier si le login existe déjà
            $sql_check = "SELECT login FROM utilisateur WHERE login = ?";
            $stmt_check = $pdo->prepare($sql_check);
            $stmt_check->execute([$login]);
            
            if ($stmt_check->rowCount() > 0) {
                $erreur = "Ce login est déjà utilisé.";
            } else {
                // Vérifier si l'email existe déjà
                $sql_check_email = "SELECT email FROM utilisateur WHERE email = ?";
                $stmt_check_email = $pdo->prepare($sql_check_email);
                $stmt_check_email->execute([$email]);
                
                if ($stmt_check_email->rowCount() > 0) {
                    $erreur = "Cet email est déjà utilisé.";
                } else {
                    // Insérer le nouvel utilisateur
                    $mdp_hash = md5($password);
                    $id_eleve = NULL;
                    
                    $sql = "INSERT INTO utilisateur (nom, prenom, login, motdepasse, email, tel, type, id_eleve) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$nom, $prenom, $login, $mdp_hash, $email, $tel, $type, $id_eleve]);
                    
                    $message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                    $_POST = array(); // Réinitialiser le formulaire
                }
            }
        } catch (PDOException $e) {
            $erreur = "Erreur lors de l'inscription : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - Plateforme Stage</title>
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
        
        .inscription-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 480px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .inscription-header {
            text-align: center;
            margin-bottom: 35px;
        }
        
        .inscription-header h1 {
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 28px;
            font-weight: 700;
        }
        
        .inscription-header p {
            color: #718096;
            font-size: 15px;
        }
        
        .form-group {
            margin-bottom: 20px;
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
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            background: #f8fafc;
            color: #2d3748;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-group input::placeholder {
            color: #a0aec0;
        }
        
        .btn-submit {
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
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-submit:active {
            transform: translateY(0);
        }
        
        .message {
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            text-align: center;
            font-weight: 500;
        }
        
        .message.success {
            background-color: #c6f6d5;
            color: #22543d;
            border-left: 4px solid #38a169;
        }
        
        .message.error {
            background-color: #fed7d7;
            color: #c53030;
            border-left: 4px solid #e53e3e;
        }
        
        .login-link {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }
        
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: color 0.2s;
        }
        
        .login-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .required {
            color: #e53e3e;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        @media (max-width: 520px) {
            .form-row {
                flex-direction: column;
                gap: 20px;
            }
            
            .inscription-container {
                padding: 30px 25px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="inscription-container">
        <div class="inscription-header">
            <h1>📝 Créer un compte</h1>
            <p>Rejoignez la plateforme de gestion de stage</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="message success">✅ <?php echo $message; ?></div>
        <?php endif; ?>

        <?php if (!empty($erreur)): ?>
            <div class="message error">❌ <?php echo $erreur; ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom <span class="required">*</span></label>
                    <input type="text" id="nom" name="nom" 
                           value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>" 
                           placeholder="Votre nom" required>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom <span class="required">*</span></label>
                    <input type="text" id="prenom" name="prenom" 
                           value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>" 
                           placeholder="Votre prénom" required>
                </div>
            </div>

            <div class="form-group">
                <label for="login">Login <span class="required">*</span></label>
                <input type="text" id="login" name="login" 
                       value="<?php echo isset($_POST['login']) ? htmlspecialchars($_POST['login']) : ''; ?>" 
                       placeholder="ex: prenom.nom" required>
            </div>

            <div class="form-group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                       placeholder="exemple@domaine.com" required>
            </div>

            <div class="form-group">
                <label for="tel">Téléphone</label>
                <input type="tel" id="tel" name="tel" 
                       value="<?php echo isset($_POST['tel']) ? htmlspecialchars($_POST['tel']) : ''; ?>" 
                       placeholder="06 12 34 56 78">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Mot de passe <span class="required">*</span></label>
                    <input type="password" id="password" name="password" 
                           placeholder="6 caractères minimum" required>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Confirmation <span class="required">*</span></label>
                    <input type="password" id="password_confirm" name="password_confirm" 
                           placeholder="Retapez votre mot de passe" required>
                </div>
            </div>

            <div class="form-group">
                <label for="type">Rôle <span class="required">*</span></label>
                <select id="type" name="type">
                    <option value="1" selected>👨‍🎓 Élève</option>
                    <option value="0">👨‍🏫 Professeur</option>
                </select>
                <small style="display: block; margin-top: 5px; color: #718096; font-size: 13px;">
                    Les élèves peuvent créer des comptes rendus, les professeurs peuvent les consulter.
                </small>
            </div>

            <button type="submit" name="submit" class="btn-submit">Créer mon compte</button>
        </form>

        <div class="login-link">
            Déjà inscrit ? <a href="index.php">Se connecter</a>
        </div>
    </div>
</body>
</html>