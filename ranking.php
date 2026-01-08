<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: index.php');
    exit;
}

$conn = mysqli_connect('localhost', 'root', '', 'aplikasi_belajar');

// Get ranking
$rankingQuery = "
    SELECT 
        u.id,
        u.username,
        COUNT(us.id) as total_quiz,
        ROUND(AVG(us.percentage), 1) as avg_score,
        (SELECT COUNT(*) FROM user_progress WHERE user_id=u.id AND completed=1) as materials_completed
    FROM users u
    LEFT JOIN user_scores us ON u.id = us.user_id
    WHERE u.role = 'siswa'
    GROUP BY u.id, u.username
    ORDER BY avg_score DESC, total_quiz DESC
";

$rankings = mysqli_query($conn, $rankingQuery);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranking Siswa</title>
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
        
        .rank-1 {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%) !important;
            font-weight: 700 !important;
            position: relative;
        }
        
        .rank-1::before {
            content: '🥇';
            position: absolute;
            left: -10px;
            font-size: 24px;
        }
        
        .rank-2 {
            background: linear-gradient(135deg, #c0c0c0 0%, #e8e8e8 100%) !important;
            font-weight: 700 !important;
            position: relative;
        }
        
        .rank-2::before {
            content: '🥈';
            position: absolute;
            left: -10px;
            font-size: 24px;
        }
        
        .rank-3 {
            background: linear-gradient(135deg, #cd7f32 0%, #e9a96b 100%) !important;
            font-weight: 700 !important;
            position: relative;
        }
        
        .rank-3::before {
            content: '🥉';
            position: absolute;
            left: -10px;
            font-size: 24px;
        }
        
        .current-user {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%) !important;
            border-left: 5px solid #2196f3 !important;
            font-weight: 600 !important;
        }
        
        .rank-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 18px;
        }
        
        .rank-1 .rank-badge {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            color: #856404;
        }
        
        .rank-2 .rank-badge {
            background: linear-gradient(135deg, #c0c0c0 0%, #e8e8e8 100%);
            color: #495057;
        }
        
        .rank-3 .rank-badge {
            background: linear-gradient(135deg, #cd7f32 0%, #e9a96b 100%);
            color: #fff;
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
            
            table {
                font-size: 13px;
            }
            
            table th,
            table td {
                padding: 12px 8px;
            }
            
            .rank-1::before,
            .rank-2::before,
            .rank-3::before {
                font-size: 18px;
                left: -5px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>🏆 Ranking Siswa</h2>
        <a href="index.php">← Kembali</a>
    </div>
    
    <div class="container">
        <div class="page-header">
            <h1>🏆 Ranking Siswa</h1>
            <p>Peringkat siswa berdasarkan rata-rata skor</p>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>🏅 Peringkat</th>
                        <th>👤 Username</th>
                        <th>📝 Total Quiz</th>
                        <th>⭐ Rata-rata Skor</th>
                        <th>✅ Materi Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $rank = 1;
                    while ($student = mysqli_fetch_assoc($rankings)): 
                        $rowClass = '';
                        if ($rank == 1) $rowClass = 'rank-1';
                        elseif ($rank == 2) $rowClass = 'rank-2';
                        elseif ($rank == 3) $rowClass = 'rank-3';
                        
                        if ($student['id'] == $_SESSION['user_id']) {
                            $rowClass .= ' current-user';
                        }
                    ?>
                        <tr class="<?= $rowClass ?>">
                            <td>
                                <?php if ($rank <= 3): ?>
                                    <span class="rank-badge">#<?= $rank ?></span>
                                <?php else: ?>
                                    <strong>#<?= $rank ?></strong>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($student['username']) ?></strong>
                                <?= $student['id'] == $_SESSION['user_id'] ? ' 👈 <em>(Anda)</em>' : '' ?>
                            </td>
                            <td><?= $student['total_quiz'] ?></td>
                            <td><strong><?= $student['avg_score'] ?>%</strong></td>
                            <td><?= $student['materials_completed'] ?></td>
                        </tr>
                    <?php 
                    $rank++;
                    endwhile; 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>