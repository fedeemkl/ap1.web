<?php 
session_start();
include '_conf.php';

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_SESSION['id'];
$bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);
$login_escape = mysqli_real_escape_string($bdd, $_SESSION['login']);
$requete = "SELECT num, nom, prenom, tel, email, login, type FROM utilisateur WHERE num = $id";
$resultat = mysqli_query($bdd, $requete);
$utilisateur = mysqli_fetch_assoc($resultat);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mon Profil</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
if ($_SESSION['type'] == 0) {
    require "_menuprof.php";
} else {
    require "_menueleve.php";
}
?>

<style>
    main {
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
    }
    h1 {
        color: #333;
        border-bottom: 2px solid #4CAF50;
        padding-bottom: 10px;
        margin-bottom: 30px;
    }
    .profil-info {
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    .profil-info p {
        margin: 15px 0;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
        font-size: 16px;
    }
    .profil-info p:last-child {
        border-bottom: none;
    }
    .profil-info strong {
        color: #4CAF50;
        font-weight: bold;
        margin-right: 10px;
    }
    .info-value {
        color: #333;
        font-size: 16px;
    }
    .error {
        color: #d32f2f;
        text-align: center;
        padding: 20px;
    }
</style>

<main>
    <h1>👤 Mon Profil</h1>
    
    <?php if ($utilisateur): ?>
        <div class="profil-info">
            <p><strong>Nom :</strong> <span class="info-value"><?php echo htmlspecialchars($utilisateur['nom']); ?></span></p>
            <p><strong>Prénom :</strong> <span class="info-value"><?php echo htmlspecialchars($utilisateur['prenom']); ?></span></p>
            <p><strong>Login :</strong> <span class="info-value"><?php echo htmlspecialchars($utilisateur['login']); ?></span></p>
            <p><strong>Email :</strong> <span class="info-value"><?php echo htmlspecialchars($utilisateur['email']); ?></span></p>
            <p><strong>Téléphone :</strong> <span class="info-value"><?php echo $utilisateur['tel'] ? htmlspecialchars($utilisateur['tel']) : '—'; ?></span></p>
            <p><strong>Rôle :</strong> 
                <span class="info-value">
                    <?php 
                        if ($utilisateur['type'] == 0) echo "👨‍🏫 Professeur";
                        elseif ($utilisateur['type'] == 1) echo "🔐 Admin";
                        elseif ($utilisateur['type'] == 2) echo "👨‍🎓 Élève";
                        else echo "❓ Inconnu";
                    ?>
                </span>
            </p>
        </div>
    <?php else: ?>
        <p class="error">❌ Impossible de charger les informations de profil.</p>
    <?php endif; ?>
</main>

<?php mysqli_close($bdd); ?>