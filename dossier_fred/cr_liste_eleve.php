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

// Récupérer les CR avec pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Compter le nombre total de CR
$sql_count = "SELECT COUNT(*) as total FROM cr WHERE id_eleve = ?";
$stmt_count = $pdo->prepare($sql_count);
$stmt_count->execute([$id_eleve]);
$total_cr = $stmt_count->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_cr / $limit);

// Récupérer les CR
$sql = "SELECT num, date_cr, descriptif, vu FROM cr WHERE id_eleve = ? ORDER BY date_cr DESC LIMIT ? OFFSET ?";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(1, $id_eleve, PDO::PARAM_INT);
$stmt->bindValue(2, $limit, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);
$stmt->execute();
$comptes_rendus = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Statistiques
$sql_stats = "SELECT 
    COUNT(*) as total,
    SUM(vu = 1) as lus,
    SUM(vu = 0) as non_lus,
    SUM(DATE(date_cr) = CURDATE()) as aujourdhui
    FROM cr WHERE id_eleve = ?";
$stmt_stats = $pdo->prepare($sql_stats);
$stmt_stats->execute([$id_eleve]);
$stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Comptes Rendus - Plateforme Stage</title>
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
        
        .cr-list-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .page-header h1 {
            color: white;
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .page-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            margin-bottom: 20px;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: white;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .cr-list-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 25px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .btn-new-cr {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .btn-new-cr:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            color: white;
            text-decoration: none;
        }
        
        .cr-table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        
        .cr-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .cr-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .cr-table th {
            padding: 20px;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .cr-table tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: background-color 0.2s;
        }
        
        .cr-table tbody tr:hover {
            background-color: #f8fafc;
        }
        
        .cr-table tbody tr:last-child {
            border-bottom: none;
        }
        
        .cr-table td {
            padding: 20px;
            color: #4a5568;
        }
        
        .cr-date {
            font-weight: 600;
            color: #2d3748;
            white-space: nowrap;
        }
        
        .cr-preview {
            max-width: 400px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: #4a5568;
            line-height: 1.5;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-read {
            background: #c6f6d5;
            color: #22543d;
        }
        
        .status-unread {
            background: #feebc8;
            color: #744210;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .action-btn {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-view {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .btn-view:hover {
            background: #bbdefb;
            color: #1565c0;
        }
        
        .btn-edit {
            background: #f3e5f5;
            color: #7b1fa2;
        }
        
        .btn-edit:hover {
            background: #e1bee7;
            color: #6a1b9a;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 40px;
            color: #718096;
        }
        
        .empty-state-icon {
            font-size: 60px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .empty-state h3 {
            color: #4a5568;
            margin-bottom: 15px;
            font-size: 22px;
        }
        
        .empty-state p {
            color: #718096;
            margin-bottom: 30px;
            font-size: 16px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }
        
        .page-link {
            padding: 10px 18px;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            text-decoration: none;
            color: #4a5568;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .page-link:hover {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }
        
        .page-link.active {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }
        
        .page-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .page-info {
            text-align: center;
            color: #718096;
            font-size: 14px;
            margin-top: 15px;
        }
        
        @media (max-width: 1024px) {
            .cr-table {
                display: block;
                overflow-x: auto;
            }
            
            .cr-preview {
                max-width: 300px;
            }
        }
        
        @media (max-width: 768px) {
            .cr-list-container {
                padding: 20px 15px;
            }
            
            .page-header {
                padding: 25px 20px;
            }
            
            .page-header h1 {
                font-size: 26px;
            }
            
            .cr-list-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 8px;
            }
            
            .cr-table th,
            .cr-table td {
                padding: 15px 12px;
            }
        }
        
        @media (max-width: 480px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .pagination {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>

<?php include '_menueleve.php'; ?>

<div class="cr-list-container">
    <div class="page-header">
        <h1>📚 Mes Comptes Rendus</h1>
        <p class="page-subtitle">Historique de tous vos comptes rendus de stage</p>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total']; ?></div>
                <div class="stat-label">Total CR</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['lus']; ?></div>
                <div class="stat-label">CR Lus</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['non_lus']; ?></div>
                <div class="stat-label">À Lire</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['aujourdhui']; ?></div>
                <div class="stat-label">Aujourd'hui</div>
            </div>
        </div>
    </div>
    
    <div class="cr-list-header">
        <div>
            <h2 style="color: #2d3748; font-size: 20px; margin-bottom: 5px;">
                Liste de vos comptes rendus
            </h2>
            <p style="color: #718096; font-size: 14px;">
                Cliquez sur "Voir" pour consulter le détail d'un compte rendu
            </p>
        </div>
        
        <a href="cr_eleve.php" class="btn-new-cr">
            <span>+</span> Nouveau compte rendu
        </a>
    </div>
    
    <?php if (count($comptes_rendus) == 0): ?>
        <div class="empty-state">
            <div class="empty-state-icon">📝</div>
            <h3>Aucun compte rendu trouvé</h3>
            <p>Vous n'avez pas encore créé de compte rendu. Commencez par en créer un pour suivre vos activités de stage.</p>
            <a href="cr_eleve.php" class="btn-new-cr" style="display: inline-flex; margin-top: 20px;">
                Créer mon premier compte rendu
            </a>
        </div>
    <?php else: ?>
        <div class="cr-table-container">
            <table class="cr-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comptes_rendus as $cr): ?>
                        <tr>
                            <td class="cr-date">
                                <div style="font-weight: 700; font-size: 16px;">
                                    <?php echo date('d/m/Y', strtotime($cr['date_cr'])); ?>
                                </div>
                                <div style="font-size: 13px; color: #718096; margin-top: 5px;">
                                    <?php echo date('l', strtotime($cr['date_cr'])); ?>
                                </div>
                            </td>
                            <td>
                                <div class="cr-preview" title="<?php echo htmlspecialchars($cr['descriptif']); ?>">
                                    <?php 
                                    $preview = strip_tags($cr['descriptif']);
                                    echo mb_strlen($preview) > 100 ? mb_substr($preview, 0, 100) . '...' : $preview;
                                    ?>
                                </div>
                                <div style="font-size: 12px; color: #a0aec0; margin-top: 5px;">
                                    <?php echo str_word_count($cr['descriptif']); ?> mots
                                </div>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $cr['vu'] ? 'status-read' : 'status-unread'; ?>">
                                    <?php echo $cr['vu'] ? '✓ Lu par le prof' : '● En attente'; ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="cr_detail_eleve.php?id=<?php echo $cr['num']; ?>" class="action-btn btn-view" title="Voir le détail">
                                        👁️ Voir
                                    </a>
                                    <a href="cr_edit_eleve.php?id=<?php echo $cr['num']; ?>" class="action-btn btn-edit" title="Modifier">
                                        ✏️ Éditer
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>" class="page-link">‹ Précédent</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?>" class="page-link">Suivant ›</a>
                <?php endif; ?>
            </div>
            
            <div class="page-info">
                Page <?php echo $page; ?> sur <?php echo $total_pages; ?> • 
                Affichage de <?php echo count($comptes_rendus); ?> compte<?php echo count($comptes_rendus) > 1 ? 's' : ''; ?> rendu<?php echo count($comptes_rendus) > 1 ? 's' : ''; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script>
    // Animation d'apparition des lignes
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('.cr-table tbody tr');
        rows.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateY(0)';
            }, index * 100);
        });
        
        // Tooltip pour les preview
        const previews = document.querySelectorAll('.cr-preview');
        previews.forEach(preview => {
            preview.addEventListener('mouseenter', function() {
                const fullText = this.getAttribute('title');
                if (fullText && fullText.length > 100) {
                    this.setAttribute('data-tooltip', fullText);
                }
            });
        });
    });
</script>

</body>
</html>