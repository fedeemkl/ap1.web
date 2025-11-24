<?php
session_start();
require_once '_conf.php';

if (!isset($_SESSION['id']) || $_SESSION['type'] != 0) {
    header('Location: index.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: cr_prof.php');
    exit();
}

$id_cr = $_GET['id'];

$sql = "UPDATE cr SET vu = 1 WHERE num = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_cr]);

header('Location: cr_prof.php');
exit();
?>
