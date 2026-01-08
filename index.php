<?php
session_start();

// Database config
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'aplikasi_belajar';

// Connect to database
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Handle Login
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}

// Handle Register
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['reg_username']);
    $email = mysqli_real_escape_string($conn, $_POST['reg_email']);
    $password = mysqli_real_escape_string($conn, $_POST['reg_password']);
    $role = mysqli_real_escape_string($conn, $_POST['reg_role']);
    
    // Check if username exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $query = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
        if (mysqli_query($conn, $query)) {
            $success = "Registrasi berhasil! Silakan login.";
        } else {
            $error = "Registrasi gagal: " . mysqli_error($conn);
        }
    }
}

// Check if logged in
$isLoggedIn = isset($_SESSION['user_id']);
$currentUser = null;
if ($isLoggedIn) {
    $userId = $_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id=$userId");
    $currentUser = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Belajar Pengetahuan Umum</title>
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
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.3) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            z-index: 1;
        }
        
        /* AUTH STYLES */
        .auth-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 50px;
            border-radius: 25px;
            box-shadow: 
                0 20px 60px rgba(0,0,0,0.3),
                inset 0 1px 0 rgba(255,255,255,0.6);
            max-width: 450px;
            margin: 60px auto;
            animation: slideUp 0.6s ease-out;
            border: 1px solid rgba(255,255,255,0.2);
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
        
        .auth-box h1 {
            text-align: center;
            color: #5dade2;
            margin-bottom: 10px;
            font-size: 36px;
            font-weight: 700;
        }
        
        .auth-box h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-weight: 600;
            font-size: 24px;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #444;
            font-size: 14px;
            transition: color 0.3s;
        }
        
        .form-group input,
        .form-group select {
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
        .form-group select:focus {
            outline: none;
            border-color: #5dade2;
            box-shadow: 0 0 0 4px rgba(93, 173, 226, 0.15);
            transform: translateY(-2px);
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            background: #5dade2;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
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
            background: #3498db;
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(93, 173, 226, 0.5);
        }
        
        .btn:active {
            transform: translateY(-1px);
        }
        
        .switch-form {
            text-align: center;
            margin-top: 25px;
            color: #666;
            font-size: 14px;
        }
        
        .switch-form a {
            color: #5dade2;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .switch-form a:hover {
            color: #3498db;
            text-decoration: underline;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            animation: slideDown 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-error {
            background: #fee;
            color: #c33;
            border: 2px solid #fcc;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }
        
        .hidden {
            display: none;
        }
        
        /* NAVBAR */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 20px 40px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            border-radius: 20px;
            animation: slideDown 0.6s ease-out;
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        .navbar h2 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 28px;
            font-weight: 700;
        }
        
        .navbar .user-info {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .navbar .user-info span {
            color: #444;
            font-weight: 500;
            padding: 10px 20px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 10px;
        }
        
        .navbar .logout-btn {
            padding: 12px 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .navbar .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        /* DASHBOARD */
        .page-title {
            color: white;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
            text-shadow: 0 2px 20px rgba(0,0,0,0.2);
            animation: fadeIn 0.8s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        
        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 35px;
            border-radius: 20px;
            box-shadow: 
                0 10px 40px rgba(0,0,0,0.15),
                inset 0 1px 0 rgba(255,255,255,0.6);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255,255,255,0.3);
            position: relative;
            overflow: hidden;
            animation: scaleIn 0.5s ease-out backwards;
        }
        
        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #5dade2;
            opacity: 0;
            transition: opacity 0.4s;
            z-index: 0;
        }
        
        .dashboard-card:hover::before {
            opacity: 0.05;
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
        
        .dashboard-card:nth-child(1) { animation-delay: 0.1s; }
        .dashboard-card:nth-child(2) { animation-delay: 0.2s; }
        .dashboard-card:nth-child(3) { animation-delay: 0.3s; }
        .dashboard-card:nth-child(4) { animation-delay: 0.4s; }
        
        .dashboard-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 
                0 20px 60px rgba(0,0,0,0.25),
                inset 0 1px 0 rgba(255,255,255,0.6);
        }
        
        .dashboard-card h3 {
            color: #5dade2;
            margin-bottom: 15px;
            font-size: 24px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }
        
        .dashboard-card p {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }
        
        .dashboard-card a {
            display: inline-block;
            padding: 12px 30px;
            background: #5dade2;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(93, 173, 226, 0.3);
            position: relative;
            z-index: 1;
        }
        
        .dashboard-card a:hover {
            background: #3498db;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(93, 173, 226, 0.4);
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .auth-box {
                padding: 35px;
                margin: 30px 20px;
            }
            
            .navbar {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }
            
            .navbar .user-info {
                flex-direction: column;
                gap: 10px;
            }
            
            .page-title {
                font-size: 32px;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>
<body>

<?php if (!$isLoggedIn): ?>
    <!-- AUTH FORM -->
    <div class="auth-box">
        <h1>🎓 Aplikasi Belajar</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <!-- LOGIN FORM -->
        <div id="loginForm" class="<?= isset($_GET['register']) ? 'hidden' : '' ?>">
            <h2>Masuk</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" name="login" class="btn">Masuk</button>
            </form>
            <div class="switch-form">
                Belum punya akun? <a href="?register=1">Daftar sekarang</a>
            </div>
        </div>
        
        <!-- REGISTER FORM -->
        <div id="registerForm" class="<?= !isset($_GET['register']) ? 'hidden' : '' ?>">
            <h2>Daftar</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="reg_username" placeholder="Pilih username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="reg_email" placeholder="email@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="reg_password" placeholder="Buat password" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="reg_role" required>
                        <option value="">Pilih Role</option>
                        <option value="siswa">Siswa</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" name="register" class="btn">Daftar</button>
            </form>
            <div class="switch-form">
                Sudah punya akun? <a href="index.php">Masuk di sini</a>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- DASHBOARD -->
    <div class="container">
        <div class="navbar">
            <h2>🎓 Aplikasi Belajar</h2>
            <div class="user-info">
                <span><?= $currentUser['username'] ?> (<?= ucfirst($currentUser['role']) ?>)</span>
                <a href="?logout=1" class="logout-btn">Keluar</a>
            </div>
        </div>
        
        <h1 class="page-title">
            <?= $currentUser['role'] == 'admin' ? '⚙️ Dashboard Admin' : '📚 Dashboard Siswa' ?>
        </h1>
        
        <?php if ($currentUser['role'] == 'admin'): ?>
            <!-- ADMIN DASHBOARD -->
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>👥 Manajemen User</h3>
                    <p>Kelola pengguna aplikasi dengan mudah</p>
                    <a href="admin_users.php">Kelola User →</a>
                </div>
                <div class="dashboard-card">
                    <h3>📖 Manajemen Materi</h3>
                    <p>Tambah dan edit materi pembelajaran</p>
                    <a href="admin_materials.php">Kelola Materi →</a>
                </div>
                <div class="dashboard-card">
                    <h3>❓ Manajemen Quiz</h3>
                    <p>Buat dan kelola soal quiz</p>
                    <a href="admin_quizzes.php">Kelola Quiz →</a>
                </div>
                <div class="dashboard-card">
                    <h3>📊 Laporan Progress</h3>
                    <p>Lihat progress belajar siswa</p>
                    <a href="admin_report.php">Lihat Laporan →</a>
                </div>
            </div>
        <?php else: ?>
            <!-- STUDENT DASHBOARD -->
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>📚 Materi Pembelajaran</h3>
                    <p>Akses materi pengetahuan umum</p>
                    <a href="materials.php">Lihat Materi →</a>
                </div>
                <div class="dashboard-card">
                    <h3>✍️ Quiz</h3>
                    <p>Uji pengetahuan Anda</p>
                    <a href="quiz.php">Mulai Quiz →</a>
                </div>
                <div class="dashboard-card">
                    <h3>📈 Progress Saya</h3>
                    <p>Lihat perkembangan belajar Anda</p>
                    <a href="my_progress.php">Lihat Progress →</a>
                </div>
                <div class="dashboard-card">
                    <h3>🏆 Ranking</h3>
                    <p>Lihat peringkat siswa</p>
                    <a href="ranking.php">Lihat Ranking →</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

</body>
</html>