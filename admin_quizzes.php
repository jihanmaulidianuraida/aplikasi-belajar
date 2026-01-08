<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit;
}

$conn = mysqli_connect('localhost', 'root', '', 'aplikasi_belajar');

// Handle add quiz
if (isset($_POST['add_quiz'])) {
    $question = mysqli_real_escape_string($conn, $_POST['question']);
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $option1 = mysqli_real_escape_string($conn, $_POST['option_1']);
    $option2 = mysqli_real_escape_string($conn, $_POST['option_2']);
    $option3 = mysqli_real_escape_string($conn, $_POST['option_3']);
    $option4 = mysqli_real_escape_string($conn, $_POST['option_4']);
    $correct = (int)$_POST['correct_answer'];
    
    mysqli_query($conn, "INSERT INTO quizzes (question, level, category, option_1, option_2, option_3, option_4, correct_answer) 
                        VALUES ('$question', '$level', '$category', '$option1', '$option2', '$option3', '$option4', $correct)");
    $success = "Quiz berhasil ditambahkan!";
}

// Handle delete quiz
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM quizzes WHERE id=$deleteId");
    $success = "Quiz berhasil dihapus!";
}

// Get all quizzes
$quizzes = mysqli_query($conn, "SELECT * FROM quizzes ORDER BY level, id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Quiz</title>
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
            max-width: 1400px;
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
        
        .form-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 35px;
            border-radius: 20px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            animation: fadeIn 0.7s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .form-box h3 {
            color: #333;
            margin-bottom: 25px;
            font-size: 24px;
            font-weight: 700;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #444;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #5dade2;
            box-shadow: 0 0 0 4px rgba(93, 173, 226, 0.1);
        }
        
        .btn {
            padding: 14px 30px;
            background: #5dade2;
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.3);
        }
        
        .btn:hover {
            background: #3498db;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(93, 173, 226, 0.4);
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
        }
        
        .btn-delete {
            padding: 10px 20px;
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }
        
        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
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
            
            .form-box {
                padding: 25px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            table {
                font-size: 13px;
            }
            
            table th,
            table td {
                padding: 12px 8px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>❓ Manajemen Quiz</h2>
        <a href="index.php">← Kembali</a>
    </div>
    
    <div class="container">
        <div class="page-header">
            <h1>✍️ Manajemen Quiz</h1>
            <p>Kelola soal quiz</p>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success">✓ <?= $success ?></div>
        <?php endif; ?>
        
        <div class="form-box">
            <h3>➕ Tambah Quiz Baru</h3>
            <form method="POST">
                <div class="form-group">
                    <label>❓ Pertanyaan</label>
                    <textarea name="question" placeholder="Masukkan pertanyaan quiz" required></textarea>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>🎓 Level</label>
                        <select name="level" required>
                            <option value="">Pilih Level</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>📚 Kategori</label>
                        <input type="text" name="category" placeholder="Contoh: Biologi, Fisika" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>A. Opsi 1</label>
                    <input type="text" name="option_1" placeholder="Masukkan opsi A" required>
                </div>
                
                <div class="form-group">
                    <label>B. Opsi 2</label>
                    <input type="text" name="option_2" placeholder="Masukkan opsi B" required>
                </div>
                
                <div class="form-group">
                    <label>C. Opsi 3</label>
                    <input type="text" name="option_3" placeholder="Masukkan opsi C" required>
                </div>
                
                <div class="form-group">
                    <label>D. Opsi 4</label>
                    <input type="text" name="option_4" placeholder="Masukkan opsi D" required>
                </div>
                
                <div class="form-group">
                    <label>✅ Jawaban Benar</label>
                    <select name="correct_answer" required>
                        <option value="">Pilih Jawaban Benar</option>
                        <option value="1">Opsi 1 (A)</option>
                        <option value="2">Opsi 2 (B)</option>
                        <option value="3">Opsi 3 (C)</option>
                        <option value="4">Opsi 4 (D)</option>
                    </select>
                </div>
                
                <button type="submit" name="add_quiz" class="btn">➕ Tambah Quiz</button>
            </form>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pertanyaan</th>
                        <th>Level</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($quiz = mysqli_fetch_assoc($quizzes)): ?>
                        <tr>
                            <td><strong>#<?= $quiz['id'] ?></strong></td>
                            <td><?= substr(htmlspecialchars($quiz['question']), 0, 60) ?>...</td>
                            <td><strong><?= $quiz['level'] ?></strong></td>
                            <td><?= htmlspecialchars($quiz['category']) ?></td>
                            <td>
                                <a href="?delete=<?= $quiz['id'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus quiz ini?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>