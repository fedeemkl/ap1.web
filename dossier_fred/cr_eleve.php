<?php
session_start();
require_once '_conf.php';

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

if ($_SESSION['type'] != 1) {
    header('Location: accueil.php');
    exit();
}

$id_eleve = $_SESSION['id_eleve'] ?? $_SESSION['id'];
$date_du_jour = date('Y-m-d');
$descriptif = "";
$message = "";
$message_type = "";

// Vérifier si un CR existe déjà
$sql_select = "SELECT num, descriptif FROM cr WHERE date_cr = ? AND id_eleve = ?";
$stmt = $pdo->prepare($sql_select);
$stmt->execute([$date_du_jour, $id_eleve]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if ($result) {
    $descriptif = $result['descriptif'];
    $cr_id = $result['num'];
    $is_edit = true;
} else {
    $is_edit = false;
    $cr_id = null;
}

// Traitement formulaire
if (isset($_POST['submit'])) {
    $descriptif_post = trim($_POST['descriptif']);
    
    if (empty($descriptif_post)) {
        $message = "Veuillez remplir le descriptif";
        $message_type = "error";
    } else {
        try {
            if ($is_edit) {
                $sql_update = "UPDATE cr SET descriptif = ?, vu = 0 WHERE num = ?";
                $stmt = $pdo->prepare($sql_update);
                $stmt->execute([$descriptif_post, $cr_id]);
                $message = "✅ Compte rendu mis à jour avec succès !";
                $message_type = "success";
            } else {
                $sql_insert = "INSERT INTO cr (date_cr, descriptif, id_eleve, vu) VALUES (?, ?, ?, 0)";
                $stmt = $pdo->prepare($sql_insert);
                $stmt->execute([$date_du_jour, $descriptif_post, $id_eleve]);
                $message = "✅ Compte rendu créé avec succès !";
                $message_type = "success";
                
                // Récupérer le nouvel ID
                $cr_id = $pdo->lastInsertId();
                $is_edit = true;
            }
            $descriptif = $descriptif_post;
        } catch (PDOException $e) {
            $message = "❌ Erreur : " . $e->getMessage();
            $message_type = "error";
        }
    }
}

// Récupérer le nombre de mots
$word_count = str_word_count(strip_tags($descriptif));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Compte Rendu - <?php echo date('d/m/Y'); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: #333;
        }
        
        .cr-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .cr-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .cr-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .cr-header h1 {
            color: white;
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .cr-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .date-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin-top: 10px;
            backdrop-filter: blur(10px);
        }
        
        .cr-form-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 30px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 15px;
            color: #2d3748;
            font-weight: 600;
            font-size: 18px;
        }
        
        .textarea-container {
            position: relative;
        }
        
        .cr-textarea {
            width: 100%;
            min-height: 300px;
            padding: 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            line-height: 1.6;
            resize: vertical;
            transition: all 0.3s;
            background: #f8fafc;
            color: #2d3748;
        }
        
        .cr-textarea:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .word-counter {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background: rgba(102, 126, 234, 0.1);
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 13px;
            color: #667eea;
            font-weight: 600;
        }
        
        .writing-tips {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 20px;
            border-radius: 8px;
            margin-top: 25px;
        }
        
        .writing-tips h4 {
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .writing-tips ul {
            color: #4a5568;
            padding-left: 20px;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .writing-tips li {
            margin-bottom: 8px;
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #e2e8f0;
        }
        
        .btn {
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            flex: 1;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
            padding: 14px 25px;
        }
        
        .btn-secondary:hover {
            background: #cbd5e0;
            color: #2d3748;
        }
        
        .message {
            padding: 18px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.5s ease;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .info-box {
            background: #e8f4fd;
            border-left: 4px solid #2196f3;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            color: #0c5460;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @media (max-width: 768px) {
            .cr-container {
                padding: 20px 15px;
            }
            
            .cr-header {
                padding: 25px 20px;
            }
            
            .cr-form-container {
                padding: 25px 20px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<?php include '_menueleve.php'; ?>

<div class="cr-container">
    <div class="cr-header">
        <h1>✍️ Compte Rendu du Jour</h1>
        <p class="cr-subtitle">Partagez vos activités et apprentissages de la journée</p>
        <div class="date-badge"><?php echo date('d/m/Y'); ?></div>
    </div>
    
    <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo $message_type === 'success' ? '✅' : '❌'; ?>
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <div class="info-box">
        <strong>💡 Information :</strong> Votre compte rendu sera visible par votre professeur référent.
        <?php if ($is_edit): ?>
            <p style="margin-top: 5px;">Vous modifiez un compte rendu existant. Le statut "lu" sera réinitialisé.</p>
        <?php endif; ?>
    </div>
    
    <div class="cr-form-container">
        <form method="post" action="">
            <div class="form-group">
                <label for="descriptif">📝 Description de votre journée :</label>
                <div class="textarea-container">
                    <textarea 
                        id="descriptif" 
                        name="descriptif" 
                        class="cr-textarea" 
                        placeholder="Décrivez ici vos activités, tâches réalisées, difficultés rencontrées, et apprentissages du jour..." 
                        required><?php echo htmlspecialchars($descriptif); ?></textarea>
                    <div class="word-counter">
                        <span id="wordCount"><?php echo $word_count; ?></span> mots
                    </div>
                </div>
            </div>
            
            <div class="writing-tips">
                <h4>📌 Conseils pour rédiger un bon compte rendu :</h4>
                <ul>
                    <li>Soyez précis et concis</li>
                    <li>Décrivez les tâches réalisées</li>
                    <li>Notez les difficultés rencontrées</li>
                    <li>Mentionnez les apprentissages nouveaux</li>
                    <li>Indiquez vos objectifs pour demain</li>
                </ul>
            </div>
            
            <div class="form-actions">
                <button type="submit" name="submit" class="btn btn-primary">
                    <?php echo $is_edit ? '💾 Mettre à jour' : '📤 Envoyer le compte rendu'; ?>
                </button>
                <a href="cr_liste_eleve.php" class="btn btn-secondary">
                    ← Retour à mes CR
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Compteur de mots en temps réel
    const textarea = document.getElementById('descriptif');
    const wordCountSpan = document.getElementById('wordCount');
    
    function updateWordCount() {
        const text = textarea.value.trim();
        const words = text ? text.split(/\s+/).filter(word => word.length > 0).length : 0;
        wordCountSpan.textContent = words;
        
        // Changer la couleur selon le nombre de mots
        if (words < 50) {
            wordCountSpan.style.color = '#e53e3e';
        } else if (words < 100) {
            wordCountSpan.style.color = '#d69e2e';
        } else {
            wordCountSpan.style.color = '#38a169';
        }
    }
    
    textarea.addEventListener('input', updateWordCount);
    
    // Auto-extension de la zone de texte
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
    
    // Initialiser la hauteur
    textarea.style.height = 'auto';
    textarea.style.height = (textarea.scrollHeight) + 'px';
</script>

</body>
</html>