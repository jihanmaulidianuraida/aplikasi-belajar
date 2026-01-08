<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit;
}

$conn = mysqli_connect('localhost', 'root', '', 'aplikasi_belajar');

// Handle add material
if (isset($_POST['add_material'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    
    mysqli_query($conn, "INSERT INTO materials (title, level, content) VALUES ('$title', '$level', '$content')");
    $success = "Materi berhasil ditambahkan!";
}

// Handle delete material
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM materials WHERE id=$deleteId");
    $success = "Materi berhasil dihapus!";
}

// Handle edit material
if (isset($_POST['edit_material'])) {
    $id = (int)$_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    
    mysqli_query($conn, "UPDATE materials SET title='$title', level='$level', content='$content' WHERE id=$id");
    $success = "Materi berhasil diupdate!";
}

// Get material for editing
$editMaterial = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM materials WHERE id=$editId");
    $editMaterial = mysqli_fetch_assoc($result);
}

// Get all materials
$materials = mysqli_query($conn, "SELECT * FROM materials ORDER BY level, id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Materi</title>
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
            margin-bottom: 25px;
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
        
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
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
            display: inline-block;
            text-decoration: none;
        }
        
        .btn:hover {
            background: #3498db;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(93, 173, 226, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
            margin-left: 10px;
        }
        
        .btn-secondary:hover {
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
        }
        
        .material-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 25px;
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
        
        .material-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        }
        
        .material-header {
            background: #5dade2;
            color: white;
            padding: 25px;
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
        }
        
        .material-header h3 {
            margin-bottom: 8px;
            font-size: 20px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }
        
        .material-header div {
            position: relative;
            z-index: 1;
            font-size: 14px;
            opacity: 0.95;
        }
        
        .material-body {
            padding: 25px;
        }
        
        .material-body p {
            color: #555;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .btn-edit {
            padding: 10px 20px;
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: #333;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            margin-right: 8px;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }
        
        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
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
            
            .form-box {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>📖 Manajemen Materi</h2>
        <a href="index.php">← Kembali</a>
    </div>
    
    <div class="container">
        <div class="page-header">
            <h1>📚 Manajemen Materi</h1>
            <p>Kelola materi pembelajaran</p>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success">✓ <?= $success ?></div>
        <?php endif; ?>
        
        <div class="form-box">
            <h3><?= $editMaterial ? '✏️ Edit Materi' : '➕ Tambah Materi Baru' ?></h3>
            <form method="POST">
                <?php if ($editMaterial): ?>
                    <input type="hidden" name="id" value="<?= $editMaterial['id'] ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>📝 Judul Materi</label>
                    <input type="text" name="title" value="<?= $editMaterial['title'] ?? '' ?>" placeholder="Masukkan judul materi" required>
                </div>
                
                <div class="form-group">
                    <label>🎓 Level</label>
                    <select name="level" required>
                        <option value="SD" <?= ($editMaterial['level'] ?? '') == 'SD' ? 'selected' : '' ?>>SD</option>
                        <option value="SMP" <?= ($editMaterial['level'] ?? '') == 'SMP' ? 'selected' : '' ?>>SMP</option>
                        <option value="SMA" <?= ($editMaterial['level'] ?? '') == 'SMA' ? 'selected' : '' ?>>SMA</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>📄 Konten</label>
                    <textarea name="content" placeholder="Masukkan konten materi" required><?= $editMaterial['content'] ?? '' ?></textarea>
                </div>
                
                <button type="submit" name="<?= $editMaterial ? 'edit_material' : 'add_material' ?>" class="btn">
                    <?= $editMaterial ? '💾 Update' : '➕ Tambah' ?> Materi
                </button>
                
                <?php if ($editMaterial): ?>
                    <a href="admin_materials.php" class="btn btn-secondary">❌ Batal</a>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="material-grid">
            <?php while ($material = mysqli_fetch_assoc($materials)): ?>
                <div class="material-card">
                    <div class="material-header">
                        <h3><?= htmlspecialchars($material['title']) ?></h3>
                        <div>📌 Level: <?= $material['level'] ?></div>
                    </div>
                    <div class="material-body">
                        <p><?= substr(htmlspecialchars($material['content']), 0, 150) ?>...</p>
                        <a href="?edit=<?= $material['id'] ?>" class="btn-edit">✏️ Edit</a>
                        <a href="?delete=<?= $material['id'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus materi ini?')">🗑️ Hapus</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>