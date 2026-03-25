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

$sql = "SELECT num, date_cr, descriptif FROM cr WHERE num = ? AND id_eleve = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_cr, $id_eleve]);
$cr = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cr) {
    die("Compte rendu non trouvé.");
}

$message = "";

if (isset($_POST['submit'])) {
    $descriptif_post = $_POST['descriptif'];
    $sql_update = "UPDATE cr SET descriptif = ? WHERE num = ? AND id_eleve = ?";
    $stmt = $pdo->prepare($sql_update);
    $stmt->execute([$descriptif_post, $id_cr, $id_eleve]);
    $message = "CR mis à jour avec succès !";
    $cr['descriptif'] = $descriptif_post;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Éditer le Compte Rendu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include '_menueleve.php'; ?>

<h1>Éditer le Compte Rendu du <?php echo htmlspecialchars($cr['date_cr']); ?></h1>

<?php if (!empty($message)): ?>
    <p style="color: green;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="post" action="">
    <label for="descriptif">Descriptif :</label><br>
    <textarea id="descriptif" name="descriptif" rows="10" cols="80" required><?php echo htmlspecialchars($cr['descriptif']); ?></textarea><br><br>
    <button type="submit" name="submit">Mettre à jour</button>
    <a href="cr_liste_eleve.php">Annuler</a>
</form>

</body>
</html>
