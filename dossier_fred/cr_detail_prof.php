<?php
session_start();
// require_once 'bdd_stage.php'; // À supprimer

// Connexion directe à la BDD
require_once '_conf.php';

try {
    $pdo = new PDO("mysql:host=$serveurBDD;dbname=$nomBDD", $userBDD, $mdpBDD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("ERREUR: Impossible de se connecter. " . $e->getMessage());
}

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

if ($_SESSION['type'] != 0) {
    header('Location: accueil.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: cr_prof.php');
    exit();
}

$id_cr = $_GET['id'];

$sql = "SELECT cr.num, cr.date_cr, cr.descriptif, cr.vu, u.nom, u.prenom, u.email 
        FROM cr 
        JOIN utilisateur u ON cr.id_eleve = u.num 
        WHERE cr.num = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_cr]);
$cr = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cr) {
    die("Compte rendu non trouvé.");
}

if (isset($_POST['marquer_vu'])) {
    $sql_update = "UPDATE cr SET vu = 1 WHERE num = ?";
    $stmt = $pdo->prepare($sql_update);
    $stmt->execute([$id_cr]);
    $cr['vu'] = 1;
    
    // Redirection pour éviter le re-soumission du formulaire
    header('Location: cr_detail_prof.php?id=' . $id_cr);
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail du Compte Rendu</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .cr-detail {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 20px auto;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        p {
            margin: 10px 0;
            line-height: 1.6;
        }
        .descriptif {
            background: #f9f9f9;
            padding: 15px;
            border-left: 4px solid #4CAF50;
            margin-top: 20px;
        }
        button, a {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }
        button:hover, a:hover {
            background-color: #45a049;
        }
        form {
            display: inline;
        }
    </style>
</head>
<body>

<?php include '_menuprof.php'; ?>

<div class="cr-detail">
    <h1>Compte Rendu de <?php echo htmlspecialchars($cr['prenom'] . ' ' . $cr['nom']); ?></h1>
    
    <p><strong>Élève :</strong> <?php echo htmlspecialchars($cr['prenom'] . ' ' . $cr['nom']); ?></p>
    <p><strong>Email :</strong> <?php echo htmlspecialchars($cr['email']); ?></p>
    <p><strong>Date :</strong> <?php echo date('d/m/Y', strtotime($cr['date_cr'])); ?></p>
    <p><strong>Statut :</strong> 
        <?php if ($cr['vu']): ?>
            <span style="color: green; font-weight: bold;">✓ Lu</span>
        <?php else: ?>
            <span style="color: red; font-weight: bold;">● Non lu</span>
        <?php endif; ?>
    </p>
    
    <hr>
    
    <div class="descriptif">
        <h3>Descriptif :</h3>
        <?php echo nl2br(htmlspecialchars($cr['descriptif'])); ?>
    </div>
</div>

<div style="text-align: center; margin-top: 20px;">
    <?php if (!$cr['vu']): ?>
        <form method="post" action="">
            <button type="submit" name="marquer_vu">Marquer comme vu</button>
        </form>
    <?php endif; ?>
    
    <a href="cr_prof.php">← Retour à la liste</a>
</div>

</body>
</html>