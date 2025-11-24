<?php
session_start();
require_once '_conf.php';

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: cr_liste_eleve.php');
    exit();
}

$id_cr = $_GET['id'];
$id_eleve = $_SESSION['id_eleve'] ?? $_SESSION['id'];

$sql = "SELECT num, date_cr, descriptif, vu FROM cr WHERE num = ? AND id_eleve = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_cr, $id_eleve]);
$cr = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cr) {
    die("Compte rendu non trouvé.");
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
        .descriptif {
            margin-top: 20px;
            line-height: 1.6;
            white-space: pre-wrap;
        }
        a {
            color: #4CAF50;
            text-decoration: none;
            padding: 8px 16px;
            border: 1px solid #4CAF50;
            border-radius: 3px;
            margin: 5px;
            display: inline-block;
        }
        a:hover {
            background-color: #4CAF50;
            color: white;
        }
        .status-vu {
            color: #4CAF50;
            font-weight: bold;
        }
        .status-non-vu {
            color: #ff9800;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php include '_menueleve.php'; ?>

<div class="cr-detail">
    <h1>📄 Compte Rendu du <?php echo date('d/m/Y', strtotime($cr['date_cr'])); ?></h1>
    
    <p><strong>Date :</strong> <?php echo date('d/m/Y', strtotime($cr['date_cr'])); ?></p>
    <p><strong>Statut :</strong> 
        <?php if ($cr['vu']): ?>
            <span class="status-vu">✓ Lu par le professeur</span>
        <?php else: ?>
            <span class="status-non-vu">● En attente de lecture</span>
        <?php endif; ?>
    </p>
    <hr>
    <div class="descriptif">
        <strong>Descriptif :</strong><br><br>
        <?php echo nl2br(htmlspecialchars($cr['descriptif'])); ?>
    </div>
</div>

<div style="text-align: center; margin-top: 20px;">
    <a href="cr_edit_eleve.php?id=<?php echo $cr['num']; ?>">✏️ Éditer</a>
    <a href="cr_liste_eleve.php">← Retour à la liste</a>
</div>

</body>
</html>