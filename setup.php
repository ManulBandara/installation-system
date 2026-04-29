<?php
require_once 'includes/config.php';
$pdo  = getDB();
$hash = password_hash('password', PASSWORD_DEFAULT);
$pdo->exec("DELETE FROM admin_users WHERE username='admin'");
$pdo->prepare("INSERT INTO admin_users (username,password,full_name,role) VALUES (?,?,?,?)")
    ->execute(['admin', $hash, 'System Administrator', 'superadmin']);
echo "<div style='font-family:sans-serif;padding:40px;max-width:400px;margin:auto;'>
<h2 style='color:#16a34a'>✅ Admin created!</h2>
<p style='margin:12px 0'>Username: <strong>admin</strong><br>Password: <strong>password</strong></p>
<p style='color:#dc2626;font-weight:700;margin-bottom:16px'>⚠️ Delete this file now!</p>
<a href='index.php' style='background:#2563eb;color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;'>Go to Login →</a>
</div>";
?>