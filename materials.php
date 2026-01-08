<?php
session_start();

// Check login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: index.php');
    exit;
}

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'aplikasi_belajar');

// Mark material as completed
if (isset($_POST['mark_completed'])) {
    $materialId = $_POST['material_id'];
    $userId = $_SESSION['user_id'];
    
    // Check if already completed
    $check = mysqli_query($conn, "SELECT * FROM user_progress WHERE user_id=$userId AND material_id=$materialId");
    
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO user_progress (user_id, material_id, completed, completed_at) VALUES ($userId, $materialId, 1, NOW())");
        $success = "Materi ditandai selesai!";
    } else {
        $info = "Materi sudah ditandai selesai sebelumnya.";
    }
}

// Get all materials
$materials = mysqli_query($conn, "SELECT * FROM materials ORDER BY 
    CASE level 
        WHEN 'SD' THEN 1 
        WHEN 'SMP' THEN 2 
        WHEN 'SMA' THEN 3 
    END, id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi Pembelajaran</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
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
        
        .material-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            animation: fadeIn 0.8s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .material-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255,255,255,0.3);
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
        
        .material-card:nth-child(1) { animation-delay: 0.1s; }
        .material-card:nth-child(2) { animation-delay: 0.2s; }
        .material-card:nth-child(3) { animation-delay: 0.3s; }
        .material-card:nth-child(4) { animation-delay: 0.4s; }
        .material-card:nth-child(5) { animation-delay: 0.5s; }
        .material-card:nth-child(6) { animation-delay: 0.6s; }
        
        .material-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        }
        
        .material-header {
            background: #5dade2;
            color: white;
            padding: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .material-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 3s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
        
        .material-header h3 {
            margin-bottom: 10px;
            font-size: 24px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }
        
        .material-header .level {
            opacity: 0.95;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            padding: 5px 15px;
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            position: relative;
            z-index: 1;
        }
        
        .material-body {
            padding: 30px;
        }
        
        .material-body p {
            color: #555;
            line-height: 1.8;
            margin-bottom: 25px;
            font-size: 15px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #5dade2;
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.3);
        }
        
        .btn:hover {
            background: #3498db;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(93, 173, 226, 0.4);
        }
        
        .alert {
            padding: 18px 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            font-weight: 500;
            animation: slideDown 0.4s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border: 2px solid #b1dfbb;
        }
        
        .alert-info {
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
            color: #0c5460;
            border: 2px solid #abdde5;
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
            
            .material-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>📚 Materi Pembelajaran</h2>
        <a href="index.php">← Kembali</a>
    </div>
    
    <div class="container">
        <div class="page-header">
            <h1>📖 Materi Pembelajaran</h1>
            <p>Pilih materi yang ingin dipelajari</p>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success">✓ <?= $success ?></div>
        <?php endif; ?>
        
        <?php if (isset($info)): ?>
            <div class="alert alert-info">ℹ <?= $info ?></div>
        <?php endif; ?>
        
        <div class="material-grid">
            <?php while ($material = mysqli_fetch_assoc($materials)): ?>
                <div class="material-card">
                    <div class="material-header">
                        <h3><?= htmlspecialchars($material['title']) ?></h3>
                        <div class="level">📌 Level: <?= $material['level'] ?></div>
                    </div>
                    <div class="material-body">
                        <p><?= nl2br(htmlspecialchars($material['content'])) ?></p>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="material_id" value="<?= $material['id'] ?>">
                            <button type="submit" name="mark_completed" class="btn">✓ Tandai Selesai</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>