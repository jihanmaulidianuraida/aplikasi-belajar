<?php
session_start();

// Check login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
    header('Location: index.php');
    exit;
}

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'aplikasi_belajar');

// Handle quiz submission
if (isset($_POST['submit_quiz'])) {
    $answers = $_POST['answers'];
    $quizIds = $_POST['quiz_ids'];
    $level = $_POST['level'];
    
    $score = 0;
    $total = count($quizIds);
    
    foreach ($quizIds as $index => $quizId) {
        $result = mysqli_query($conn, "SELECT correct_answer FROM quizzes WHERE id=$quizId");
        $quiz = mysqli_fetch_assoc($result);
        
        if (isset($answers[$index]) && $answers[$index] == $quiz['correct_answer']) {
            $score++;
        }
    }
    
    $percentage = ($score / $total) * 100;
    $userId = $_SESSION['user_id'];
    
    // Save score
    mysqli_query($conn, "INSERT INTO user_scores (user_id, score, total_questions, percentage, level) 
                        VALUES ($userId, $score, $total, $percentage, '$level')");
    
    $_SESSION['quiz_result'] = [
        'score' => $score,
        'total' => $total,
        'percentage' => $percentage,
        'level' => $level
    ];
    
    header('Location: quiz_result.php');
    exit;
}

// Get level from URL
$selectedLevel = isset($_GET['level']) ? $_GET['level'] : null;

// If no level selected, show level selection
if (!$selectedLevel) {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pilih Level Quiz</title>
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
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                overflow: hidden;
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
            
            .level-box {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                padding: 50px;
                border-radius: 25px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                max-width: 550px;
                width: 100%;
                position: relative;
                z-index: 1;
                animation: slideUp 0.6s ease-out;
                border: 1px solid rgba(255,255,255,0.3);
            }
            
            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .level-box h1 {
                text-align: center;
                color: #5dade2;
                margin-bottom: 40px;
                font-size: 42px;
                font-weight: 700;
            }
            
            .level-grid {
                display: grid;
                gap: 20px;
            }
            
            .level-btn {
                display: block;
                padding: 25px;
                background: #5dade2;
                color: white;
                text-decoration: none;
                border-radius: 15px;
                text-align: center;
                font-size: 20px;
                font-weight: 600;
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                box-shadow: 0 8px 25px rgba(93, 173, 226, 0.4);
                position: relative;
                overflow: hidden;
            }
            
            .level-btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
                transition: left 0.5s;
            }
            
            .level-btn:hover::before {
                left: 100%;
            }
            
            .level-btn:hover {
                background: #3498db;
                transform: translateY(-5px) scale(1.02);
                box-shadow: 0 12px 35px rgba(93, 173, 226, 0.5);
            }
            
            .back-btn {
                display: block;
                margin-top: 30px;
                text-align: center;
                color: #5dade2;
                text-decoration: none;
                font-weight: 600;
                font-size: 16px;
                transition: all 0.3s;
            }
            
            .back-btn:hover {
                color: #3498db;
                transform: translateX(-5px);
            }
            
            @media (max-width: 768px) {
                .level-box {
                    padding: 35px;
                    margin: 20px;
                }
                
                .level-box h1 {
                    font-size: 32px;
                }
            }
        </style>
    </head>
    <body>
        <div class="level-box">
            <h1>✍️ Pilih Level Quiz</h1>
            <div class="level-grid">
                <a href="?level=SD" class="level-btn">📚 Quiz Level SD</a>
                <a href="?level=SMP" class="level-btn">📖 Quiz Level SMP</a>
                <a href="?level=SMA" class="level-btn">🎓 Quiz Level SMA</a>
            </div>
            <a href="index.php" class="back-btn">← Kembali ke Dashboard</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Get quizzes for selected level
$quizzes = mysqli_query($conn, "SELECT * FROM quizzes WHERE level='$selectedLevel' ORDER BY RAND()");
$quizCount = mysqli_num_rows($quizzes);

if ($quizCount == 0) {
    echo "<script>alert('Tidak ada quiz untuk level ini!'); window.location='quiz.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Level <?= $selectedLevel ?></title>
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
            padding: 20px;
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
        }
        
        .quiz-container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1;
            animation: slideUp 0.6s ease-out;
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .quiz-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px solid #e1e8ed;
        }
        
        .quiz-header h1 {
            color: #5dade2;
            margin-bottom: 15px;
            font-size: 36px;
            font-weight: 700;
        }
        
        .quiz-header p {
            color: #666;
            font-size: 18px;
            font-weight: 500;
        }
        
        .question-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            animation: fadeIn 0.5s ease-out backwards;
            border: 2px solid #e1e8ed;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .question-box:nth-child(1) { animation-delay: 0.1s; }
        .question-box:nth-child(2) { animation-delay: 0.2s; }
        .question-box:nth-child(3) { animation-delay: 0.3s; }
        
        .question-box h3 {
            color: #333;
            margin-bottom: 25px;
            font-size: 18px;
            line-height: 1.6;
            font-weight: 600;
        }
        
        .option {
            display: block;
            padding: 18px 25px;
            margin-bottom: 15px;
            background: white;
            border: 3px solid #e1e8ed;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            font-weight: 500;
        }
        
        .option:hover {
            border-color: #5dade2;
            background: linear-gradient(135deg, #f0f9ff 0%, #e8f5ff 100%);
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.2);
        }
        
        .option input {
            margin-right: 15px;
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        
        .option:has(input:checked) {
            background: #5dade2;
            border-color: #5dade2;
            color: white;
            transform: translateX(5px);
            box-shadow: 0 6px 20px rgba(93, 173, 226, 0.4);
        }
        
        .submit-btn {
            width: 100%;
            padding: 18px;
            background: #5dade2;
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 30px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(93, 173, 226, 0.4);
            position: relative;
            overflow: hidden;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn:hover {
            background: #3498db;
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(93, 173, 226, 0.5);
        }
        
        @media (max-width: 768px) {
            .quiz-container {
                padding: 25px;
            }
            
            .quiz-header h1 {
                font-size: 28px;
            }
            
            .question-box {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="quiz-container">
        <div class="quiz-header">
            <h1>✍️ Quiz Level <?= $selectedLevel ?></h1>
            <p>📝 Total <?= $quizCount ?> Soal</p>
        </div>
        
        <form method="POST">
            <input type="hidden" name="level" value="<?= $selectedLevel ?>">
            
            <?php 
            $questionNumber = 1;
            while ($quiz = mysqli_fetch_assoc($quizzes)): 
            ?>
                <div class="question-box">
                    <h3>❓ Soal <?= $questionNumber ?>: <?= htmlspecialchars($quiz['question']) ?></h3>
                    
                    <input type="hidden" name="quiz_ids[]" value="<?= $quiz['id'] ?>">
                    
                    <label class="option">
                        <input type="radio" name="answers[<?= $questionNumber - 1 ?>]" value="1" required>
                        A. <?= htmlspecialchars($quiz['option_1']) ?>
                    </label>
                    
                    <label class="option">
                        <input type="radio" name="answers[<?= $questionNumber - 1 ?>]" value="2">
                        B. <?= htmlspecialchars($quiz['option_2']) ?>
                    </label>
                    
                    <label class="option">
                        <input type="radio" name="answers[<?= $questionNumber - 1 ?>]" value="3">
                        C. <?= htmlspecialchars($quiz['option_3']) ?>
                    </label>
                    
                    <label class="option">
                        <input type="radio" name="answers[<?= $questionNumber - 1 ?>]" value="4">
                        D. <?= htmlspecialchars($quiz['option_4']) ?>
                    </label>
                </div>
            <?php 
            $questionNumber++;
            endwhile; 
            ?>
            
            <button type="submit" name="submit_quiz" class="submit-btn">✓ Submit Jawaban</button>
        </form>
    </div>
</body>
</html> 