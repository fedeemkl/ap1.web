<?php
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

if ($_SESSION['type'] == 1) {
    header('Location: cr_eleve.php');
} else {
    header('Location: cr_prof.php');
}
?>
