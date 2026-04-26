<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

// 🗑️ HANDLE HAPUS
if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare("DELETE FROM schedules WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: schedules.php?msg=Jadwal berhasil dihapus');
    exit;
}

// 💾 HANDLE SIMPAN / UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $platform_name = trim($_POST['platform_name']);
    $content_type = $_POST['content_type'];
    $caption = trim($_POST['caption']);
    $schedule_date = $_POST['schedule_date'];
    $schedule_time = $_POST['schedule_time'];
    $status = $_POST['status'];

    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO schedules (platform_name, content_type, caption, schedule_date, schedule_time, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$platform_name, $content_type, $caption, $schedule_date, $schedule_time, $status]);
        $msg = "Jadwal berhasil ditambahkan";
    } else {
        $stmt = $pdo->prepare("UPDATE schedules SET platform_name=?, content_type=?, caption=?, schedule_date=?, schedule_time=?, status=? WHERE id=?");
        $stmt->execute([$platform_name, $content_type, $caption, $schedule_date, $schedule_time, $status, $id]);
        $msg = "Jadwal berhasil diupdate";
    }
    header('Location: schedules.php?msg=' . urlencode($msg));
    exit;
}

// 📊 AMBIL DATA
$schedules = [];
$editData = null;
if ($action === 'list') {
    $schedules = $pdo->query("SELECT * FROM schedules ORDER BY schedule_date DESC, schedule_time DESC")->fetchAll();
} elseif ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM schedules WHERE id = ?");
    $stmt->execute([$id]);
    $editData = $stmt->fetch();
    if (!$editData) { header('Location: schedules.php'); exit; }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjadwalan Konten | D'beauty House</title>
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
        .badge-Draft { background: #e2e8f0; color: #475569; }
        .badge-Scheduled { background: #dbeafe; color: #1e40af; }
        .badge-Posted { background: #d4edda; color: #155724; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .form-box { max-width: 600px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; color: var(--brown-dark); font-weight: 600; margin-bottom: 6px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 11px; border: 1px solid var(--cream-dark); border-radius: 8px; font-size: 14px; }
        .empty { text-align: center; padding: 40px; color: var(--brown-medium); }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h2>📅 Penjadwalan Konten</h2>
                <p>Atur jadwal posting Instagram, TikTok, & Facebook.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="dashboard.php" class="btn btn-back">← Dashboard</a>
                <?php if ($action === 'list'): ?>
                    <a href="schedules.php?action=create" class="btn btn-primary">+ Tambah Jadwal</a>
                <?php else: ?>
                    <a href="schedules.php" class="btn btn-back">← Batal</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

        <div class="card">
            <?php if ($action === 'create' || $action === 'edit'): ?>
                <!-- 📝 FORM TAMBAH / EDIT -->
                <div class="form-box">
                    <h3 style="color:var(--brown-dark); margin-bottom:20px;">
                        <?= $action === 'create' ? '➕ Tambah Jadwal Baru' : '✏️ Edit Jadwal' ?>
                    </h3>
                    <form method="POST">
                        <div class="form-group">
                            <label>Platform *</label>
                            <input type="text" name="platform_name" value="<?= htmlspecialchars($editData['platform_name'] ?? '') ?>" required placeholder="Contoh: Instagram, TikTok">
                        </div>
                        <div class="form-group">
                            <label>Jenis Konten *</label>
                            <select name="content_type">
                                <option value="Feed" <?= ($editData['content_type'] ?? '') === 'Feed' ? 'selected' : '' ?>>Feed</option>
                                <option value="Reels" <?= ($editData['content_type'] ?? '') === 'Reels' ? 'selected' : '' ?>>Reels</option>
                                <option value="Story" <?= ($editData['content_type'] ?? '') === 'Story' ? 'selected' : '' ?>>Story</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Caption</label>
                            <textarea name="caption" rows="4" placeholder="Tulis caption konten..."><?= htmlspecialchars($editData['caption'] ?? '') ?></textarea>
                        </div>
                        <div style="display: flex; gap: 15px;">
                            <div class="form-group" style="flex:1;">
                                <label>Tanggal *</label>
                                <input type="date" name="schedule_date" value="<?= htmlspecialchars($editData['schedule_date'] ?? '') ?>" required>
                            </div>
                            <div class="form-group" style="flex:1;">
                                <label>Waktu *</label>
                                <input type="time" name="schedule_time" value="<?= htmlspecialchars($editData['schedule_time'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="Draft" <?= ($editData['status'] ?? '') === 'Draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="Scheduled" <?= ($editData['status'] ?? '') === 'Scheduled' ? 'selected' : '' ?>>Scheduled</option>
                                <option value="Posted" <?= ($editData['status'] ?? '') === 'Posted' ? 'selected' : '' ?>>Posted</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">💾 Simpan</button>
                    </form>
                </div>

            <?php elseif (empty($schedules)): ?>
                <div class="empty">Belum ada jadwal. Silakan tambah jadwal baru.</div>

            <?php else: ?>
                <!-- 📊 TABEL JADWAL -->
                <table>
                    <thead>
                        <tr><th>No</th><th>Platform</th><th>Jenis</th><th>Tanggal & Waktu</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($schedules as $i => $s): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= htmlspecialchars($s['platform_name']) ?></strong></td>
                            <td><?= htmlspecialchars($s['content_type']) ?></td>
                            <td><?= date('d M Y', strtotime($s['schedule_date'])) ?> • <?= date('H:i', strtotime($s['schedule_time'])) ?></td>
                            <td><span class="badge badge-<?= $s['status'] ?>"><?= $s['status'] ?></span></td>
                            <td>
                                <a href="schedules.php?action=edit&id=<?= $s['id'] ?>" class="btn btn-warning">Edit</a>
                                <a href="schedules.php?action=delete&id=<?= $s['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus jadwal ini?')">Hapus</a>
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