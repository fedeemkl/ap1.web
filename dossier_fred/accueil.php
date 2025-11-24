<?php 
session_start();
include '_conf.php';

if (isset($_POST['send_con'])) {
    $login = $_POST['login'];
    $password = md5($_POST['password']);

    $bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD);

    $login_escape = mysqli_real_escape_string($bdd, $login);
    $requete = "SELECT * FROM utilisateur WHERE login=? AND motdepasse=?";
    $stmt = mysqli_prepare($bdd, $requete);
    mysqli_stmt_bind_param($stmt, "ss", $login_escape, $password);
    mysqli_stmt_execute($stmt);
    $resultat = mysqli_stmt_get_result($stmt);
    $trouve = 0;

    while ($donnees = mysqli_fetch_assoc($resultat)) {
        $trouve = 1;
        $_SESSION['id'] = $donnees['num'];
        $_SESSION['id_eleve'] = $donnees['id_eleve'] ?? $donnees['num'];
        $_SESSION['login'] = $donnees['login'];
        $_SESSION['type'] = $donnees['type'];
        $_SESSION['nom'] = $donnees['nom'];
        $_SESSION['prenom'] = $donnees['prenom'];
    }

    if ($trouve == 0) {
        $erreur_connexion = "❌ Erreur : Login ou mot de passe incorrect.";
    } 
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .accueil-container {
      max-width: 900px;
      margin: 0 auto;
      padding: 20px;
    }
    .accueil-header {
      text-align: center;
      margin-bottom: 40px;
      border-bottom: 2px solid #4CAF50;
      padding-bottom: 20px;
    }
    .accueil-header h1 {
      margin: 10px 0;
      color: #333;
    }
    .accueil-header p {
      color: #666;
      font-size: 16px;
    }
    .quick-links {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin: 30px 0;
    }
    .quick-link {
      padding: 20px;
      background: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 5px;
      text-decoration: none;
      color: #333;
      transition: all 0.3s ease;
    }
    .quick-link:hover {
      background: #f0f0f0;
      border-color: #4CAF50;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .quick-link h3 {
      margin-top: 0;
      color: #4CAF50;
    }
    .error-message {
      background-color: #f8d7da;
      color: #721c24;
      padding: 12px;
      border-radius: 4px;
      margin-bottom: 20px;
      border: 1px solid #f5c6cb;
    }
  </style>
</head>
<body>

<?php
if (isset($_SESSION['id'])) {
    if ($_SESSION['type'] == 0) {
        require "_menuprof.php";
        $role = "Professeur";
        $icon = "👨‍🏫";
    } else {
        require "_menueleve.php";
        $role = "Élève";
        $icon = "👨‍🎓";
    }
    ?>
    
    <div class="accueil-container">
        <div class="accueil-header">
            <h1><?php echo $icon; ?> Bienvenue, <?php echo htmlspecialchars($_SESSION['prenom']); ?>!</h1>
            <p>Connecté en tant que <strong><?php echo $role; ?></strong></p>
            <p style="font-size: 14px; color: #999;">Login: <?php echo htmlspecialchars($_SESSION['login']); ?></p>
        </div>

        <?php if ($_SESSION['type'] == 0): ?>
            <h2>Espace Professeur</h2>
            <div class="quick-links">
                <a href="eleves_list.php" class="quick-link">
                    <h3>👥 Liste des Élèves</h3>
                    <p>Consultez la liste de tous vos élèves et leurs informations.</p>
                </a>
                <a href="cr_prof.php" class="quick-link">
                    <h3>📋 Tous les Comptes Rendus</h3>
                    <p>Voir tous les comptes rendus de vos élèves et marquer comme vu.</p>
                </a>
                <a href="profil.php" class="quick-link">
                    <h3>👤 Mon Profil</h3>
                    <p>Consulter et gérer vos informations personnelles.</p>
                </a>
            </div>

        <?php else: ?>
            <h2>Espace Élève</h2>
            <div class="quick-links">
                <a href="cr_eleve.php" class="quick-link">
                    <h3>✍️ Créer un Compte Rendu</h3>
                    <p>Créer ou éditer votre compte rendu du jour.</p>
                </a>
                <a href="cr_liste_eleve.php" class="quick-link">
                    <h3>📚 Mes Comptes Rendus</h3>
                    <p>Consultez la liste de tous vos comptes rendus.</p>
                </a>
                <a href="profil.php" class="quick-link">
                    <h3>👤 Mon Profil</h3>
                    <p>Consulter et gérer vos informations personnelles.</p>
                </a>
            </div>
        <?php endif; ?>
    </div>

<?php
} else {
    if (!empty($erreur_connexion)) {
        echo "<div class='error-message'>" . $erreur_connexion . "</div>";
    }
    echo "La connexion est perdue, veuillez revenir à la <a href='index.php'>page de connexion</a> pour vous reconnecter.";
}
?>

</body>
</html>
