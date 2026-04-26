<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare("DELETE FROM platforms WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: platform.php?msg=Platform berhasil dihapus');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $account_url = trim($_POST['account_url']);
    $followers = (int)$_POST['followers_count'];
    $status = $_POST['status'];

    if ($action === 'create') {
    
        $stmt = $pdo->prepare("INSERT INTO platforms (name, username, account_url, followers_count, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $username, $account_url, $followers, $status]);
        $msg = "Platform berhasil ditambahkan";
    } else {
        
        $stmt = $pdo->prepare("UPDATE platforms SET name=?, username=?, account_url=?, followers_count=?, status=? WHERE id=?");
        $stmt->execute([$name, $username, $account_url, $followers, $status, $id]);
        $msg = "Platform berhasil diupdate";
    }
    header('Location: platform.php?msg=' . urlencode($msg));
    exit;
}

$platforms = [];
$editData = null;

if ($action === 'list') {
   
    $platforms = $pdo->query("SELECT * FROM platforms ORDER BY created_at DESC")->fetchAll();
} elseif ($action === 'edit' && $id > 0) {
    
    $stmt = $pdo->prepare("SELECT * FROM platforms WHERE id = ?");
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
    if (!$editData) { 
        header('Location: platform.php'); 
        exit; 
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Platform | D'beauty House</title>
    <link rel="stylesheet" href="public/css/style.css">
    <style>
        :root {
            --gold: #C5A059; --gold-light: #E8D9B0;
            --brown-dark: #3E2723; --brown-medium: #5D4037;
            --cream: #FDF8E8; --cream-dark: #F5E9C9; --white: #FFFFFF;
        }
        body { background: var(--cream); padding: 30px; font-family: 'Segoe UI', sans-serif; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
        .header h2 { color: var(--brown-dark); font-size: 28px; margin: 0; }
        .header p { color: var(--brown-medium); margin: 5px 0 0 0; }
        .btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block; transition: 0.3s; font-size: 14px; cursor: pointer; border: none; }
        .btn-primary { background: var(--gold); color: var(--brown-dark); }
        .btn-primary:hover { background: var(--brown-dark); color: var(--gold); }
        .btn-warning { background: #D4AF37; color: #fff; }
        .btn-danger { background: #8B4513; color: #fff; }
        .btn-back { background: var(--brown-medium); color: var(--cream); }
        .card { background: var(--white); border-radius: 12px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid var(--cream-dark); }
        th { background: var(--gold-light); color: var(--brown-dark); font-weight: 600; }
        tr:hover { background: #faf7f2; }
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-active { background: #d4edda; color: #155724; }
        .badge-inactive { background: #f8d7da; color: #721c24; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .empty { text-align: center; padding: 40px; color: var(--brown-medium); }
        .form-box { max-width: 500px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; color: var(--brown-dark); font-weight: 600; margin-bottom: 6px; }
        .form-group input, .form-group select { width: 100%; padding: 11px; border: 1px solid var(--cream-dark); border-radius: 8px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h2>📱 Data Platform Media Sosial</h2>
                <p>Kelola akun Instagram, TikTok, Facebook, dll.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="dashboard.php" class="btn btn-back">← Dashboard</a>
                <?php if ($action === 'create' || $action === 'edit'): ?>
                    <a href="platform.php" class="btn btn-back">← Batal</a>
                <?php else: ?>
                    <a href="platform.php?action=create" class="btn btn-primary">+ Tambah Platform</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

        <div class="card">
            <?php if ($action === 'create' || $action === 'edit'): ?>
                <div class="form-box">
                    <h3 style="color:var(--brown-dark); margin-bottom:20px;">
                        <?= $action === 'create' ? '➕ Tambah Platform Baru' : '✏️ Edit Platform' ?>
                    </h3>
                    <form method="POST">
                        <div class="form-group"><label>Nama Platform *</label><input type="text" name="name" value="<?= htmlspecialchars($editData['name'] ?? '') ?>" required></div>
                        <div class="form-group"><label>Username *</label><input type="text" name="username" value="<?= htmlspecialchars($editData['username'] ?? '') ?>" required></div>
                        <div class="form-group"><label>URL Akun</label><input type="url" name="account_url" value="<?= htmlspecialchars($editData['account_url'] ?? '') ?>"></div>
                        <div class="form-group"><label>Followers</label><input type="number" name="followers_count" value="<?= $editData['followers_count'] ?? 0 ?>"></div>
                        <div class="form-group"><label>Status</label>
                            <select name="status">
                                <option value="active" <?= ($editData['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= ($editData['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">💾 Simpan</button>
                    </form>
                </div>

            <?php elseif (empty($platforms)): ?>
                <div class="empty">Belum ada data platform. Silakan tambah data baru.</div>

            <?php else: ?>
               
                <table>
                    <thead>
                        <tr><th>No</th><th>Platform</th><th>Username</th><th>Followers</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($platforms as $i => $p): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                            <td><?= htmlspecialchars($p['username']) ?></td>
                            <td><?= number_format($p['followers_count']) ?></td>
                            <td><span class="badge badge-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
                            <td>
                                <a href="platform.php?action=edit&id=<?= $p['id'] ?>" class="btn btn-warning">Edit</a>
                                <a href="platform.php?action=delete&id=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus platform ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>