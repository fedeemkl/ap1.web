<?php 
session_start();
include '_conf.php';

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

// Récupérer les infos utilisateur via PDO
$sql = "SELECT * FROM utilisateur WHERE num = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil - Plateforme Stage</title>
  <link rel="stylesheet" href="style.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
      background-color: #f7fafc;
      color: #2d3748;
      min-height: 100vh;
    }
    
    .accueil-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 30px 20px;
    }
    
    .accueil-header {
      background: white;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      margin-bottom: 40px;
      text-align: center;
      border-left: 5px solid #667eea;
    }
    
    .accueil-header h1 {
      color: #2d3748;
      margin-bottom: 15px;
      font-size: 32px;
      font-weight: 700;
    }
    
    .accueil-header .role {
      display: inline-block;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 8px 20px;
      border-radius: 20px;
      font-size: 14px;
      font-weight: 600;
      margin: 10px 0;
    }
    
    .accueil-header .login-info {
      color: #718096;
      font-size: 14px;
      margin-top: 15px;
    }
    
    h2 {
      color: #4a5568;
      font-size: 24px;
      margin-bottom: 25px;
      padding-bottom: 10px;
      border-bottom: 2px solid #e2e8f0;
      font-weight: 600;
    }
    
    .quick-links {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px;
      margin: 30px 0 50px;
    }
    
    .quick-link {
      background: white;
      padding: 30px;
      border-radius: 12px;
      text-decoration: none;
      color: #2d3748;
      transition: all 0.3s ease;
      border: 2px solid #e2e8f0;
      display: block;
    }
    
    .quick-link:hover {
      transform: translateY(-5px);
      border-color: #667eea;
      box-shadow: 0 10px 30px rgba(102, 126, 234, 0.15);
    }
    
    .quick-link h3 {
      color: #2d3748;
      margin-bottom: 15px;
      font-size: 20px;
      font-weight: 600;
    }
    
    .quick-link p {
      color: #718096;
      line-height: 1.6;
      font-size: 15px;
    }
    
    .quick-link-icon {
      font-size: 32px;
      margin-bottom: 20px;
      display: inline-block;
      padding: 15px;
      border-radius: 10px;
      background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
      color: #667eea;
    }
    
    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin: 30px 0;
    }
    
    .stat-card {
      background: white;
      padding: 25px;
      border-radius: 12px;
      text-align: center;
      border: 2px solid #e2e8f0;
    }
    
    .stat-number {
      font-size: 36px;
      font-weight: 700;
      color: #667eea;
      margin-bottom: 10px;
    }
    
    .stat-label {
      color: #718096;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    
    .no-session {
      text-align: center;
      padding: 60px 20px;
      background: white;
      border-radius: 15px;
      margin-top: 40px;
      border: 2px dashed #e2e8f0;
    }
    
    .no-session h3 {
      color: #4a5568;
      margin-bottom: 15px;
      font-size: 22px;
    }
    
    .no-session p {
      color: #718096;
      margin-bottom: 25px;
    }
    
    .btn-primary {
      display: inline-block;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 12px 30px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }
    
    @media (max-width: 768px) {
      .accueil-container {
        padding: 20px 15px;
      }
      
      .accueil-header {
        padding: 30px 20px;
      }
      
      .accueil-header h1 {
        font-size: 26px;
      }
      
      .quick-links {
        grid-template-columns: 1fr;
      }
      
      .stats-container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

<?php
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
        <h1><?php echo $icon; ?> Bienvenue, <?php echo htmlspecialchars($_SESSION['prenom']); ?> !</h1>
        <div class="role"><?php echo $role; ?></div>
        <p class="login-info">Login : <?php echo htmlspecialchars($_SESSION['login']); ?></p>
    </div>

    <?php if ($_SESSION['type'] == 0): ?>
        <!-- Espace Professeur -->
        <h2>Tableau de bord Professeur</h2>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php
                    $sql = "SELECT COUNT(*) FROM utilisateur WHERE type = 1";
                    $stmt = $pdo->query($sql);
                    echo $stmt->fetchColumn();
                ?></div>
                <div class="stat-label">Élèves</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php
                    $sql = "SELECT COUNT(*) FROM cr";
                    $stmt = $pdo->query($sql);
                    echo $stmt->fetchColumn();
                ?></div>
                <div class="stat-label">Comptes Rendus</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php
                    $sql = "SELECT COUNT(*) FROM cr WHERE vu = 0";
                    $stmt = $pdo->query($sql);
                    echo $stmt->fetchColumn();
                ?></div>
                <div class="stat-label">À lire</div>
            </div>
        </div>

        <div class="quick-links">
            <a href="eleves_list.php" class="quick-link">
                <div class="quick-link-icon">👥</div>
                <h3>Liste des Élèves</h3>
                <p>Consultez la liste de tous vos élèves et leurs informations. Gérez leur suivi de stage.</p>
            </a>
            
            <a href="cr_prof.php" class="quick-link">
                <div class="quick-link-icon">📋</div>
                <h3>Tous les Comptes Rendus</h3>
                <p>Voir tous les comptes rendus de vos élèves, marquer comme lu et consulter les détails.</p>
            </a>
            
            <a href="profil.php" class="quick-link">
                <div class="quick-link-icon">👤</div>
                <h3>Mon Profil</h3>
                <p>Consulter et gérer vos informations personnelles, email et coordonnées.</p>
            </a>
        </div>

    <?php else: ?>
        <!-- Espace Élève -->
        <h2>Tableau de bord Élève</h2>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php
                    $sql = "SELECT COUNT(*) FROM cr WHERE id_eleve = ?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$_SESSION['id_eleve']]);
                    echo $stmt->fetchColumn();
                ?></div>
                <div class="stat-label">Mes CR</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php
                    $sql = "SELECT COUNT(*) FROM cr WHERE id_eleve = ? AND vu = 1";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$_SESSION['id_eleve']]);
                    echo $stmt->fetchColumn();
                ?></div>
                <div class="stat-label">CR Lus</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php
                    $sql = "SELECT COUNT(*) FROM cr WHERE id_eleve = ? AND DATE(date_cr) = CURDATE()";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$_SESSION['id_eleve']]);
                    echo $stmt->fetchColumn() > 0 ? "✓" : "✗";
                ?></div>
                <div class="stat-label">CR Aujourd'hui</div>
            </div>
        </div>

        <div class="quick-links">
            <a href="cr_eleve.php" class="quick-link">
                <div class="quick-link-icon">✍️</div>
                <h3>Créer un Compte Rendu</h3>
                <p>Créer ou éditer votre compte rendu du jour. Décrivez vos activités et apprentissages.</p>
            </a>
            
            <a href="cr_liste_eleve.php" class="quick-link">
                <div class="quick-link-icon">📚</div>
                <h3>Mes Comptes Rendus</h3>
                <p>Consultez l'historique de tous vos comptes rendus, modifiez-les si nécessaire.</p>
            </a>
            
            <a href="profil.php" class="quick-link">
                <div class="quick-link-icon">👤</div>
                <h3>Mon Profil</h3>
                <p>Consulter et gérer vos informations personnelles, email et coordonnées.</p>
            </a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>