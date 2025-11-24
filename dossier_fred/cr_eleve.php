<?php
session_start();
require_once '_conf.php';
$id_eleve = $_SESSION['id_eleve'] ?? $_SESSION['id'] ?? 1;

$date_du_jour = date('Y-m-d');
$descriptif = "";

// Vérifier si un CR existe déjà
$sql_select = "SELECT descriptif FROM cr WHERE date_cr = ? AND id_eleve = ?";
$stmt = $pdo->prepare($sql_select);
$stmt->execute([$date_du_jour, $id_eleve]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);
if ($result) {
    $descriptif = $result['descriptif'];
}

// Traitement formulaire
if (isset($_POST['submit'])) {
    $descriptif_post = $_POST['descriptif'];
    if ($result) {
        $sql_update = "UPDATE cr SET descriptif = ? WHERE date_cr = ? AND id_eleve = ?";
        $stmt = $pdo->prepare($sql_update);
        $stmt->execute([$descriptif_post, $date_du_jour, $id_eleve]);
        $message = "CR mis à jour avec succès !";
    } else {
        $sql_insert = "INSERT INTO cr (date_cr, descriptif, id_eleve) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql_insert);
        $stmt->execute([$date_du_jour, $descriptif_post, $id_eleve]);
        $message = "CR ajouté avec succès !";
    }
    $descriptif = $descriptif_post;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Compte Rendu Élève</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cr-form-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
        }
        .message {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            resize: vertical;
            box-sizing: border-box;
        }
        textarea:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }
        .form-buttons {
            display: flex;
            gap: 10px;
        }
        button {
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background: #45a049;
        }
        a {
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
        }
        a:hover {
            background: #5a6268;
        }
        .info-box {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #4CAF50;
        }
    </style>
</head>
<body>

<?php include '_menueleve.php'; ?>

<div class="cr-form-container">
    <h1>✍️ Compte Rendu du <?php echo date('d/m/Y', strtotime($date_du_jour)); ?></h1>

    <?php if (isset($message)): ?>
        <div class="message success">✓ <?php echo $message; ?></div>
    <?php endif; ?>

    <div class="info-box">
        <strong>Informations :</strong>
        <p>Vous êtes en train de créer ou modifier votre compte rendu pour aujourd'hui. Décrivez vos activités de la journée de manière claire et détaillée.</p>
    </div>

    <form method="post" action="">
        <div class="form-group">
            <label for="descriptif">📝 Descriptif de votre journée :</label>
            <textarea id="descriptif" name="descriptif" rows="10" required><?php echo htmlspecialchars($descriptif); ?></textarea>
        </div>

        <div class="form-buttons">
            <button type="submit" name="submit">💾 Enregistrer</button>
            <a href="cr_liste_eleve.php">Retour à mes CR</a>
        </div>
    </form>
</div>

</body>
</html>
