<?php
session_start();

if (!isset($_SESSION['quiz_result'])) {
    header('Location: quiz.php');
    exit;
}

$result = $_SESSION['quiz_result'];
$score = $result['score'];
$total = $result['total'];
$percentage = $result['percentage'];
$level = $result['level'];

// Generate message
if ($percentage >= 80) {
    $message = "Luar biasa! Pertahankan prestasi Anda!";
    $color = "#28a745";
    $emoji = "🎉";
} elseif ($percentage >= 60) {
    $message = "Bagus! Terus belajar untuk hasil lebih baik!";
    $color = "#ffc107";
    $emoji = "👍";
} else {
    $message = "Jangan menyerah! Coba lagi untuk hasil lebih baik!";
    $color = "#dc3545";
    $emoji = "💪";
}

// Clear result from session
unset($_SESSION['quiz_result']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Quiz</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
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
        }
        
        /* Confetti Animation */
        @keyframes confetti-fall {
            0% {
                transform: translateY(-100vh) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }
        
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background: #f0f;
            top: -10px;
            animation: confetti-fall 3s linear infinite;
            z-index: 0;
        }
        
        <?php if ($percentage >= 80): ?>
        .confetti:nth-child(1) { left: 10%; animation-delay: 0s; background: #ff6b6b; }
        .confetti:nth-child(2) { left: 20%; animation-delay: 0.2s; background: #4ecdc4; }
        .confetti:nth-child(3) { left: 30%; animation-delay: 0.4s; background: #ffe66d; }
        .confetti:nth-child(4) { left: 40%; animation-delay: 0.6s; background: #95e1d3; }
        .confetti:nth-child(5) { left: 50%; animation-delay: 0.8s; background: #ff6b9d; }
        .confetti:nth-child(6) { left: 60%; animation-delay: 1s; background: #c44569; }
        .confetti:nth-child(7) { left: 70%; animation-delay: 1.2s; background: #f9ca24; }
        .confetti:nth-child(8) { left: 80%; animation-delay: 1.4s; background: #6ab04c; }
        .confetti:nth-child(9) { left: 90%; animation-delay: 1.6s; background: #4834df; }
        <?php endif; ?>
        
        .result-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.3);
            text-align: center;
            max-width: 450px;
            width: 100%;
            position: relative;
            z-index: 1;
            animation: scaleIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255,255,255,0.3);
            margin: 20px auto;
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .result-box h1 {
            color: #5dade2;
            margin-bottom: 15px;
            font-size: 28px;
            font-weight: 800;
        }
        
        .emoji-display {
            font-size: 50px;
            margin: 10px 0;
            animation: bounce 1s ease infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .score-display {
            font-size: 56px;
            font-weight: 800;
            color: <?= $color ?>;
            margin: 15px 0;
            text-shadow: 0 4px 20px rgba(0,0,0,0.1);
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .percentage {
            font-size: 20px;
            color: #666;
            margin-bottom: 15px;
            font-weight: 700;
        }
        
        .message {
            font-size: 14px;
            color: #333;
            margin-bottom: 20px;
            padding: 15px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            font-weight: 600;
            border: 2px solid #e1e8ed;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 4px;
            background: #5dade2;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.4);
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
        }
        
        .btn-secondary:hover {
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.5);
        }
        
        .stats-row {
            display: flex;
            justify-content: space-around;
            margin: 15px 0;
            gap: 10px;
        }
        
        .stat-item {
            flex: 1;
            padding: 12px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            border: 2px solid #e1e8ed;
        }
        
        .stat-label {
            font-size: 11px;
            color: #666;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .stat-value {
            font-size: 18px;
            font-weight: 700;
            color: #333;
        }
        
        @media (max-width: 768px) {
            .result-box {
                padding: 25px 18px;
            }
            
            .result-box h1 {
                font-size: 24px;
            }
            
            .score-display {
                font-size: 48px;
            }
            
            .percentage {
                font-size: 18px;
            }
            
            .message {
                font-size: 13px;
            }
            
            .stats-row {
                flex-direction: column;
                gap: 8px;
            }
            
            .btn {
                display: block;
                margin: 6px 0;
            }
        }
    </style>
</head>
<body>
    <?php if ($percentage >= 80): ?>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
        <div class="confetti"></div>
    <?php endif; ?>
    
    <div class="result-box">
        <h1>🎯 Hasil Quiz</h1>
        
        <div class="emoji-display"><?= $emoji ?></div>
        
        <div class="score-display"><?= $score ?>/<?= $total ?></div>
        
        <div class="percentage">Persentase: <?= number_format($percentage, 1) ?>%</div>
        
        <div class="stats-row">
            <div class="stat-item">
                <div class="stat-label">Level</div>
                <div class="stat-value"><?= $level ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Benar</div>
                <div class="stat-value" style="color: #28a745;"><?= $score ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Salah</div>
                <div class="stat-value" style="color: #dc3545;"><?= $total - $score ?></div>
            </div>
        </div>
        
        <div class="message"><?= $message ?></div>
        
        <a href="quiz.php" class="btn">🔄 Quiz Lagi</a>
        <a href="my_progress.php" class="btn btn-secondary">📊 Lihat Progress</a>
        <br><br>
        <a href="index.php" class="btn btn-secondary">🏠 Kembali ke Dashboard</a>
    </div>
</body>
</html>