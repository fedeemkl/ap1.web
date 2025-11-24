<?php
session_start();
require_once '_conf.php';

// Vérification de session et type d'utilisateur
if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

// Vérification que l'utilisateur est bien un professeur (type = 0)
if ($_SESSION['type'] != 0) {
    header('Location: accueil.php');
    exit();
}

// Correction : les élèves sont de type = 1, pas type = 2
$sql = "SELECT num, nom, prenom, email, login FROM utilisateur WHERE type = 1 ORDER BY nom, prenom";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Élèves</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .eleves-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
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
        a {
            color: #4CAF50;
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid #4CAF50;
            border-radius: 3px;
        }
        a:hover {
            background-color: #4CAF50;
            color: white;
        }
        .no-eleves {
            text-align: center;
            padding: 50px;
            color: #999;
            font-size: 16px;
        }
        .debug-info {
            background: #f8f9fa;
            padding: 10px;
            margin: 10px 0;
            border-left: 4px solid #4CAF50;
            font-family: monospace;
        }
    </style>
</head>
<body>

<?php include '_menuprof.php'; ?>

<div class="eleves-container">
    <h1>👥 Liste des Élèves (<?php echo count($eleves); ?> élève<?php echo count($eleves) > 1 ? 's' : ''; ?>)</h1>

    <!-- Debug info (à supprimer en production) -->
    <div class="debug-info">
        <strong>Debug info:</strong><br>
        Session ID: <?php echo $_SESSION['id'] ?? 'Non défini'; ?><br>
        Type utilisateur: <?php echo $_SESSION['type'] ?? 'Non défini'; ?><br>
        Requête SQL: SELECT ... WHERE type = 1<br>
        Nombre d'élèves trouvés: <?php echo count($eleves); ?>
    </div>

    <?php if (count($eleves) == 0): ?>
        <div class="no-eleves">
            <p>Aucun élève trouvé dans la base de données.</p>
            <p>Vérifiez que :</p>
            <ul style="text-align: left; display: inline-block;">
                <li>La table 'utilisateur' existe</li>
                <li>Il y a des utilisateurs avec type = 1 (élèves)</li>
                <li>La base de données 'forum' est correcte</li>
            </ul>
        </div>
    <?php else: ?>
        <table>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Login</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($eleves as $eleve): ?>
                <tr>
                    <td><?php echo htmlspecialchars($eleve['nom']); ?></td>
                    <td><?php echo htmlspecialchars($eleve['prenom']); ?></td>
                    <td><?php echo htmlspecialchars($eleve['login']); ?></td>
                    <td><?php echo htmlspecialchars($eleve['email']); ?></td>
                    <td>
                        <a href="eleves_cr.php?id=<?php echo $eleve['num']; ?>">📋 Voir ses CR</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>

</body>
</html>