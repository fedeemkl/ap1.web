<?php
session_start();
require_once '_conf.php';

if (!isset($_SESSION['id']) || $_SESSION['type'] != 0) {
    header('Location: index.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: eleves_list.php');
    exit();
}

$id_eleve = $_GET['id'];

// Correction : les élèves sont de type = 1, pas type = 2
$sql_eleve = "SELECT nom, prenom FROM utilisateur WHERE num = ? AND type = 1";
$stmt = $pdo->prepare($sql_eleve);
$stmt->execute([$id_eleve]);
$eleve = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$eleve) {
    die("Élève non trouvé.");
}

$sql = "SELECT num, date_cr, descriptif, vu FROM cr WHERE id_eleve = ? ORDER BY date_cr DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_eleve]);
$comptes_rendus = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Comptes Rendus de <?php echo htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .status-lu {
            background: #d4edda;
            color: #155724;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-non-lu {
            background: #fff3cd;
            color: #856404;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        a {
            color: #4CAF50;
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid #4CAF50;
            border-radius: 3px;
            display: inline-block;
            margin: 2px;
        }
        a:hover {
            background-color: #4CAF50;
            color: white;
        }
        .no-cr {
            text-align: center;
            padding: 50px;
            color: #999;
            font-size: 16px;
        }
        .back-link {
            margin-top: 20px;
            display: inline-block;
        }
        .debug-info {
            background: #f8f9fa;
            padding: 10px;
            margin: 10px 0;
            border-left: 4px solid #4CAF50;
            font-family: monospace;
            font-size: 12px;
        }
    </style>
</head>
<body>

<?php include '_menuprof.php'; ?>

<div class="container">
    <h1>📋 Comptes Rendus de <?php echo htmlspecialchars($eleve['prenom'] . ' ' . $eleve['nom']); ?></h1>

    <!-- Debug info (à supprimer en production) -->
    <div class="debug-info">
        <strong>Debug info:</strong><br>
        ID Élève: <?php echo $id_eleve; ?><br>
        Nombre de CR trouvés: <?php echo count($comptes_rendus); ?><br>
        Requête: SELECT nom, prenom FROM utilisateur WHERE num = <?php echo $id_eleve; ?> AND type = 1
    </div>

    <?php if (count($comptes_rendus) == 0): ?>
        <div class="no-cr">
            <p>Cet élève n'a encore rédigé aucun compte rendu.</p>
        </div>
    <?php else: ?>
        <table>
            <tr>
                <th>Date</th>
                <th>Descriptif</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($comptes_rendus as $cr): ?>
                <tr>
                    <td><?php echo date('d/m/Y', strtotime($cr['date_cr'])); ?></td>
                    <td style="max-width: 400px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        <?php echo htmlspecialchars($cr['descriptif']); ?>
                    </td>
                    <td>
                        <?php if ($cr['vu']): ?>
                            <span class="status-lu">✓ Lu</span>
                        <?php else: ?>
                            <span class="status-non-lu">● Non lu</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="cr_detail_prof.php?id=<?php echo $cr['num']; ?>">👁️ Voir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <a href="eleves_list.php" class="back-link">← Retour à la liste des élèves</a>
</div>

</body>
</html>