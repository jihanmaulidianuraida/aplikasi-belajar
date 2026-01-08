<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: index.php');
    exit;
}

$conn = mysqli_connect('localhost', 'root', '', 'aplikasi_belajar');
$userId = $_SESSION['user_id'];

// Get statistics
$scoresResult = mysqli_query($conn, "SELECT * FROM user_scores WHERE user_id=$userId ORDER BY quiz_date DESC");
$scores = [];
$totalQuiz = 0;
$totalPercentage = 0;

while ($row = mysqli_fetch_assoc($scoresResult)) {
    $scores[] = $row;
    $totalQuiz++;
    $totalPercentage += $row['percentage'];
}

$avgPercentage = $totalQuiz > 0 ? $totalPercentage / $totalQuiz : 0;

// Get completed materials
$completedMaterials = mysqli_query($conn, "SELECT COUNT(*) as total FROM user_progress WHERE user_id=$userId AND completed=1");
$materialsCount = mysqli_fetch_assoc($completedMaterials)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress Saya</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #a8d8ea;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 20px 40px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            position: relative;
            z-index: 10;
            border-bottom: 1px solid rgba(255,255,255,0.3);
        }
        
        .navbar h2 {
            color: #5dade2;
            font-size: 28px;
            font-weight: 700;
        }
        
        .navbar a {
            padding: 12px 28px;
            background: #5dade2;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.3);
        }
        
        .navbar a:hover {
            background: #3498db;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(93, 173, 226, 0.4);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            z-index: 1;
        }
        
        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            text-align: center;
            border: 1px solid rgba(255,255,255,0.3);
            animation: slideDown 0.6s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .page-header h1 {
            color: #5dade2;
            margin-bottom: 15px;
            font-size: 42px;
            font-weight: 700;
        }
        
        .page-header p {
            color: #666;
            font-size: 18px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255,255,255,0.3);
            position: relative;
            overflow: hidden;
            animation: scaleIn 0.5s ease-out backwards;
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #5dade2;
            opacity: 0;
            transition: opacity 0.4s;
        }
        
        .stat-card:hover::before {
            opacity: 0.05;
        }
        
        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        }
        
        .stat-card h3 {
            color: #666;
            font-size: 16px;
            margin-bottom: 20px;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }
        
        .stat-value {
            font-size: 64px;
            font-weight: 800;
            color: #5dade2;
            position: relative;
            z-index: 1;
        }
        
        .table-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            animation: fadeIn 0.8s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        table {
            width: 100%;
        }
        
        table th {
            background: #5dade2;
            color: white;
            padding: 20px;
            text-align: left;
            font-weight: 600;
            font-size: 15px;
        }
        
        table td {
            padding: 20px;
            border-bottom: 1px solid #e1e8ed;
            color: #333;
            font-weight: 500;
        }
        
        table tr {
            transition: all 0.3s ease;
        }
        
        table tr:hover {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            transform: scale(1.01);
        }
        
        .empty-state {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 60px 40px;
            text-align: center;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        .empty-state p {
            color: #666;
            font-size: 20px;
            margin-bottom: 30px;
            font-weight: 500;
        }
        
        .empty-state a {
            display: inline-block;
            padding: 15px 35px;
            background: #5dade2;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(93, 173, 226, 0.4);
        }
        
        .empty-state a:hover {
            background: #3498db;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(93, 173, 226, 0.5);
        }
        
        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }
            
            .page-header {
                padding: 30px 20px;
            }
            
            .page-header h1 {
                font-size: 32px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            table {
                font-size: 14px;
            }
            
            table th,
            table td {
                padding: 15px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>📈 Progress Belajar Saya</h2>
        <a href="index.php">← Kembali</a>
    </div>
    
    <div class="container">
        <div class="page-header">
            <h1>📊 Progress Belajar Saya</h1>
            <p>Lihat perkembangan belajar Anda</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>📝 Total Quiz Dikerjakan</h3>
                <div class="stat-value"><?= $totalQuiz ?></div>
            </div>
            <div class="stat-card">
                <h3>⭐ Rata-rata Skor</h3>
                <div class="stat-value"><?= number_format($avgPercentage, 1) ?>%</div>
            </div>
            <div class="stat-card">
                <h3>✅ Materi Selesai</h3>
                <div class="stat-value"><?= $materialsCount ?></div>
            </div>
        </div>
        
        <?php if ($totalQuiz > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>📅 Tanggal</th>
                            <th>📚 Level</th>
                            <th>✍️ Skor</th>
                            <th>📊 Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($scores as $score): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($score['quiz_date'])) ?></td>
                                <td><strong><?= $score['level'] ?></strong></td>
                                <td><?= $score['score'] ?>/<?= $score['total_questions'] ?></td>
                                <td><strong><?= number_format($score['percentage'], 1) ?>%</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>📭 Belum ada data quiz. Yuk mulai quiz sekarang!</p>
                <a href="quiz.php">🚀 Mulai Quiz</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>