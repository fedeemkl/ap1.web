<?php
session_start();
include "_conf.php";

function genererMDP($longueur = 8) {
    $caracteres = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789';
    $mdp = '';
    for ($i = 0; $i < $longueur; $i++) {
        $mdp .= $caracteres[rand(0, strlen($caracteres) - 1)];
    }
    return $mdp;
}

$message = '';
$message_type = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    
    if (empty($email)) {
        $message = "Veuillez entrer votre email";
        $message_type = 'error';
    } else {
        try {
            $pdo = new PDO(
                "mysql:host=$serveurBDD;dbname=$nomBDD;charset=utf8mb4",
                $userBDD,
                $mdpBDD,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }

        // Vérifier si l'email existe
        $sql = "SELECT num, login FROM utilisateur WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Générer et enregistrer nouveau mot de passe
            $nouveau_mdp = genererMDP();
            $mdp_hash = md5($nouveau_mdp);
            
            $sql_update = "UPDATE utilisateur SET motdepasse = ? WHERE num = ?";
            $stmt_update = $pdo->prepare($sql_update);
            
            if ($stmt_update->execute([$mdp_hash, $user['num']])) {
                $message = "Votre mot de passe a été réinitialisé.<br><br>
                           <strong>Nouveau mot de passe :</strong> $nouveau_mdp<br><br>
                           <em>Notez-le et connectez-vous avec, puis changez-le dans votre profil.</em>";
                $message_type = 'success';
                $email = ''; // Réinitialiser le champ
            } else {
                $message = "Erreur lors de la mise à jour";
                $message_type = 'error';
            }
        } else {
            $message = "Email non trouvé dans la base";
            $message_type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h1 { color: #333; margin-bottom: 20px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input[type="email"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
        button { background: #4CAF50; color: white; border: none; padding: 12px 20px; border-radius: 5px; font-size: 16px; cursor: pointer; width: 100%; }
        button:hover { background: #45a049; }
        .message { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #4CAF50; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
        .password-box { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; font-family: monospace; font-size: 18px; text-align: center; border: 2px dashed #ccc; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Mot de passe oublié</h1>
        
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
                <?php if ($message_type == 'success' && isset($nouveau_mdp)): ?>
                    <div class="password-box"><?php echo htmlspecialchars($nouveau_mdp); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <form method="post" action="">
            <div class="form-group">
                <label for="email">Votre adresse email :</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required placeholder="email@exemple.com">
            </div>
            
            <button type="submit">Réinitialiser le mot de passe</button>
        </form>
        
        <a href="index.php" class="back-link">← Retour à la connexion</a>
    </div>
</body>
</html>