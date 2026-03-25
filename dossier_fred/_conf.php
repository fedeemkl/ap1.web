<?php
// Configuration de la base de données
$serveurBDD = "localhost";  
$userBDD    = "root";       
$mdpBDD     = "root";           
$nomBDD     = "projet_fede";  

// Connexion PDO
try {
    $pdo = new PDO(
        "mysql:host=$serveurBDD;dbname=$nomBDD;charset=utf8mb4",
        $userBDD,
        $mdpBDD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Fonction pour vérifier l'utilisateur
function verifierUtilisateur($login, $password) {
    global $pdo;
    
    $sql = "SELECT * FROM utilisateur WHERE login = :login AND motdepasse = :mdp";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':login' => $login,
        ':mdp' => md5($password)
    ]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>