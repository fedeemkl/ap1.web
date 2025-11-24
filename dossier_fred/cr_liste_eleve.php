<?php
session_start();
require_once '_conf.php';

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

$id_eleve = $_SESSION['id_eleve'] ?? $_SESSION['id'];

$sql = "SELECT num, date_cr, descriptif, vu FROM cr WHERE id_eleve = ? ORDER BY date_cr DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_eleve]);
$comptes_rendus = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Comptes Rendus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include '_menueleve.php'; ?>

<style>
    .cr-eleve-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
    }
    h1 {
        color: #333;
        border-bottom: 2px solid #4CAF50;
        padding-bottom: 10px;
    }
    .btn-new-cr {
        display: inline-block;
        margin: 20px 0;
        padding: 10px 20px;
        background: #4CAF50;
        color: white;
        text-decoration: none;
        border-radius: 3px;
    }
    .btn-new-cr:hover {
        background: #45a049;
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

<div class="cr-eleve-container">
    <h1>📚 Mes Comptes Rendus</h1>
    
    <a href="cr_eleve.php" class="btn-new-cr">+ Créer un nouveau compte rendu</a>

    <?php if (count($comptes_rendus) == 0): ?>
        <div class="no-cr">
            <p>Vous n'avez aucun compte rendu pour le moment.</p>
            <p>Cliquez sur le bouton ci-dessus pour en créer un.</p>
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
                    <td><strong><?php echo date('d/m/Y', strtotime($cr['date_cr'])); ?></strong></td>
                    <td style="max-width: 400px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        <?php echo htmlspecialchars($cr['descriptif']); ?>
                    </td>
                    <td>
                        <?php if ($cr['vu']): ?>
                            <span class="status-lu">✓ Lu par le prof</span>
                        <?php else: ?>
                            <span class="status-non-lu">● En attente</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="cr_detail_eleve.php?id=<?php echo $cr['num']; ?>">👁️ Voir</a>
                        <a href="cr_edit_eleve.php?id=<?php echo $cr['num']; ?>">✏️ Éditer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>

</body>
</html>