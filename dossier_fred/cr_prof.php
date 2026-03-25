<?php
session_start();
require_once '_conf.php';

// Création de la connexion PDO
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

$sql = "SELECT cr.num, cr.date_cr, cr.descriptif, cr.vu, u.nom, u.prenom 
        FROM cr 
        JOIN utilisateur u ON cr.id_eleve = u.num 
        ORDER BY cr.date_cr DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$comptes_rendus = $stmt->fetchAll(PDO::FETCH_ASSOC);

$non_lus = count(array_filter($comptes_rendus, function($cr) { return !$cr['vu']; }));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tous les Comptes Rendus</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cr-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
        }
        .cr-stats {
            display: flex;
            gap: 20px;
            margin: 20px 0;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .stat-box {
            flex: 1;
            padding: 10px;
            background: white;
            border-left: 4px solid #4CAF50;
            border-radius: 3px;
        }
        .stat-box strong {
            display: block;
            font-size: 24px;
            color: #4CAF50;
        }
        .stat-box small {
            color: #999;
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
    </style>
</head>
<body>

<?php include '_menuprof.php'; ?>

<div class="cr-container">
    <h1>📋 Tous les Comptes Rendus</h1>

    <div class="cr-stats">
        <div class="stat-box">
            <strong><?php echo count($comptes_rendus); ?></strong>
            <small>Comptes rendus total</small>
        </div>
        <div class="stat-box">
            <strong style="color: #ffc107;"><?php echo $non_lus; ?></strong>
            <small>Non lus à consulter</small>
        </div>
        <div class="stat-box">
            <strong style="color: #28a745;"><?php echo count($comptes_rendus) - $non_lus; ?></strong>
            <small>Comptes rendus lus</small>
        </div>
    </div>

    <?php if (count($comptes_rendus) == 0): ?>
        <div class="no-cr">
            <p>Aucun compte rendu disponible pour le moment.</p>
        </div>
    <?php else: ?>
        <table>
            <tr>
                <th>Élève</th>
                <th>Date</th>
                <th>Descriptif</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($comptes_rendus as $cr): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($cr['prenom'] . ' ' . $cr['nom']); ?></strong></td>
                    <td><?php echo date('d/m/Y', strtotime($cr['date_cr'])); ?></td>
                    <td style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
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
                        <?php if (!$cr['vu']): ?>
                            <a href="cr_marquer_vu.php?id=<?php echo $cr['num']; ?>" style="background: #ffc107;">Marquer</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>

</body>
</html>