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

$sql = "SELECT num, date_cr, descriptif, vu FROM cr WHERE num = ? AND id_eleve = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_cr, $id_eleve]);
$cr = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cr) {
    die("Compte rendu non trouvé.");
}

// Calculer le nombre de mots
$word_count = str_word_count(strip_tags($cr['descriptif']));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail du Compte Rendu - Plateforme Stage</title>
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
        
        .cr-detail-container {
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
        
        .cr-header h1 {
            color: white;
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .cr-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }
        
        .meta-item {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 10px 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-read {
            background: rgba(198, 246, 213, 0.9);
            color: #22543d;
        }
        
        .status-unread {
            background: rgba(254, 235, 200, 0.9);
            color: #744210;
        }
        
        .cr-content {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .cr-description {
            font-size: 16px;
            line-height: 1.8;
            color: #2d3748;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        
        .cr-description h3 {
            color: #2d3748;
            margin: 25px 0 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
            font-size: 20px;
        }
        
        .cr-description p {
            margin-bottom: 20px;
        }
        
        .cr-description ul, .cr-description ol {
            margin-left: 30px;
            margin-bottom: 20px;
        }
        
        .cr-description li {
            margin-bottom: 10px;
        }
        
        .cr-stats {
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            display: flex;
            justify-content: space-around;
            text-align: center;
            border: 1px solid #e2e8f0;
        }
        
        .stat-item {
            padding: 10px;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #718096;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 40px;
            padding-top: 40px;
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
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }
        
        .btn-secondary:hover {
            background: #cbd5e0;
            color: #2d3748;
        }
        
        @media (max-width: 768px) {
            .cr-detail-container {
                padding: 20px 15px;
            }
            
            .cr-header {
                padding: 25px 20px;
            }
            
            .cr-content {
                padding: 25px 20px;
            }
            
            .cr-meta {
                flex-direction: column;
                gap: 10px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
            
            .cr-stats {
                flex-direction: column;
                gap: 20px;
            }
        }
    </style>
</head>
<body>

<?php include '_menueleve.php'; ?>

<div class="cr-detail-container">
    <div class="cr-header">
        <h1>📄 Détail du Compte Rendu</h1>
        <div class="cr-meta">
            <div class="meta-item">
                <span>📅</span>
                <strong><?php echo date('d/m/Y', strtotime($cr['date_cr'])); ?></strong>
            </div>
            
            <div class="meta-item">
                <span>📝</span>
                <strong><?php echo $word_count; ?> mots</strong>
            </div>
            
            <div class="meta-item">
                <span>👁️</span>
                <span class="status-badge <?php echo $cr['vu'] ? 'status-read' : 'status-unread'; ?>">
                    <?php echo $cr['vu'] ? '✓ Lu par le professeur' : '● En attente de lecture'; ?>
                </span>
            </div>
        </div>
    </div>
    
    <div class="cr-content">
        <div class="cr-description">
            <?php echo nl2br(htmlspecialchars($cr['descriptif'])); ?>
        </div>
        
        <div class="cr-stats">
            <div class="stat-item">
                <div class="stat-number"><?php echo $word_count; ?></div>
                <div class="stat-label">Mots</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number"><?php echo strlen($cr['descriptif']); ?></div>
                <div class="stat-label">Caractères</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number"><?php echo substr_count($cr['descriptif'], "\n") + 1; ?></div>
                <div class="stat-label">Lignes</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number"><?php echo date('H:i', strtotime('today')); ?></div>
                <div class="stat-label">Heure de consultation</div>
            </div>
        </div>
    </div>
    
    <div class="action-buttons">
        <a href="cr_edit_eleve.php?id=<?php echo $cr['num']; ?>" class="btn btn-primary">
            ✏️ Éditer ce compte rendu
        </a>
        <a href="cr_liste_eleve.php" class="btn btn-secondary">
            ← Retour à la liste
        </a>
    </div>
</div>

<script>
    // Mise en forme automatique du texte
    document.addEventListener('DOMContentLoaded', function() {
        const description = document.querySelector('.cr-description');
        let text = description.innerHTML;
        
        // Remplacer les retours à la ligne multiples par des paragraphes
        text = text.replace(/\n\s*\n/g, '</p><p>');
        text = text.replace(/\n/g, '<br>');
        
        // Encadrer avec des paragraphes
        if (!text.startsWith('<p>')) {
            text = '<p>' + text + '</p>';
        }
        
        // Ajouter des titres pour les sections communes
        const commonSections = {
            'activités': '🎯 Activités réalisées',
            'tâches': '✅ Tâches accomplies',
            'difficultés': '⚠️ Difficultés rencontrées',
            'apprentissages': '📚 Apprentissages',
            'objectifs': '🎯 Objectifs pour demain'
        };
        
        Object.keys(commonSections).forEach(key => {
            const regex = new RegExp(`(^|\\n)(\\s*)(${key}.*?)(\\n|$)`, 'gi');
            text = text.replace(regex, `$1$2<h3>${commonSections[key]}</h3>$4`);
        });
        
        description.innerHTML = text;
    });
</script>

</body>
</html>