<?php
require_once 'includes/db.php';

$username = 'admin';
$password_baru = 'admin123';
$hash = password_hash($password_baru, PASSWORD_DEFAULT);


$cek = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$cek->execute([$username]);

if ($cek->fetch()) {
    
    $pdo->prepare("UPDATE users SET password = ? WHERE username = ?")->execute([$hash, $username]);
    echo "<h2>✅ Password Admin Berhasil Direset!</h2>";
} else {

    $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')")->execute([$username, $hash]);
    echo "<h2>✅ Akun Admin Baru Berhasil Dibuat!</h2>";
}
echo "<p>👤 Username: <b>$username</b></p>";
echo "<p>🔑 Password: <b>$password_baru</b></p>";
echo "<hr>";
echo "<a href='login.php' style='display:inline-block; padding:12px 24px; background:#C5A059; color:#3E2723; text-decoration:none; border-radius:8px; font-weight:600; margin-top:10px;'> Coba Login Sekarang</a>";
echo "<p style='color:#B71C1C; margin-top:25px; font-weight:bold;'>️ PENTING: Hapus file <code>reset_password.php</code> setelah berhasil login!</p>";
?>