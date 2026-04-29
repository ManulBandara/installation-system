<?php
require_once 'includes/auth.php';

if (isLoggedIn()) { 
    header('Location: pages/dashboard.php'); 
    exit(); 
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');

    if (!$u || !$p) {
        $error = 'Please enter username and password.';
    } elseif (login($u, $p)) {
        header('Location: pages/dashboard.php'); 
        exit();
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In — Da Vinci Ceramics Installation Management System</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
  font-family:'Inter',sans-serif;
  background:#f1f5f9;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:16px;
}

.wrap{
  display:flex;
  width:100%;
  max-width:920px;
  min-height:560px;
  background:#fff;
  border-radius:20px;
  box-shadow:0 4px 6px rgba(0,0,0,.05),0 20px 50px rgba(0,0,0,.1);
  overflow:hidden;
  border:1px solid #e2e8f0;
}

.left{
  flex:1;
  background:linear-gradient(145deg,#1e3a8a 0%,#2563eb 55%,#3b82f6 100%);
  padding:52px 44px;
  display:flex;
  flex-direction:column;
  justify-content:space-between;
  position:relative;
  overflow:hidden;
}

.left::before{
  content:'';
  position:absolute;
  top:-100px;
  right:-100px;
  width:350px;
  height:350px;
  border-radius:50%;
  background:rgba(255,255,255,.06);
}

.left::after{
  content:'';
  position:absolute;
  bottom:-80px;
  left:-60px;
  width:280px;
  height:280px;
  border-radius:50%;
  background:rgba(255,255,255,.04);
}

.brand{
  display:flex;
  align-items:center;
  gap:12px;
  position:relative;
  z-index:1;
}

.brand-ico{
  width:44px;
  height:44px;
  background:rgba(255,255,255,.18);
  border-radius:12px;
  display:flex;
  align-items:center;
  justify-content:center;
  border:1px solid rgba(255,255,255,.25);
  overflow:hidden;
}

.brand-ico img{
  width:100%;
  height:100%;
  object-fit:contain;
  border-radius:10px;
  transition:.2s ease;
}

.brand-ico img:hover{
  transform:scale(1.05);
}

.brand-name{
  color:#fff;
  font-size:17px;
  font-weight:800;
  letter-spacing:-.3px;
}

.brand-sub{
  color:rgba(255,255,255,.55);
  font-size:10px;
  text-transform:uppercase;
  letter-spacing:1.5px;
  margin-top:2px;
}

.hero{
  position:relative;
  z-index:1;
}

.hero h2{
  color:#fff;
  font-size:30px;
  font-weight:800;
  line-height:1.2;
  margin-bottom:12px;
}

.hero p{
  color:rgba(255,255,255,.7);
  font-size:14px;
  line-height:1.65;
  max-width:300px;
}

.lstats{
  display:flex;
  gap:28px;
  position:relative;
  z-index:1;
}

.ls .n{
  color:#fff;
  font-size:22px;
  font-weight:800;
}

.ls .l{
  color:rgba(255,255,255,.55);
  font-size:10px;
  text-transform:uppercase;
}

.right{
  width:400px;
  padding:52px 44px;
  display:flex;
  flex-direction:column;
  justify-content:center;
}

.right h3{
  font-size:22px;
  font-weight:800;
  color:#0f172a;
  margin-bottom:4px;
}

.right .sub{
  font-size:13px;
  color:#64748b;
  margin-bottom:32px;
}

.field{margin-bottom:16px;}

.field label{
  display:block;
  font-size:10.5px;
  font-weight:700;
  text-transform:uppercase;
  color:#475569;
  margin-bottom:6px;
}

.field input{
  width:100%;
  border:1.5px solid #e2e8f0;
  border-radius:10px;
  padding:11px 14px;
  font-size:13px;
  background:#f8fafc;
  outline:none;
}

.field input:focus{
  border-color:#2563eb;
  background:#fff;
  box-shadow:0 0 0 3px rgba(37,99,235,.1);
}

.pw{position:relative;}

.pw input{padding-right:42px;}

.eye{
  position:absolute;
  right:13px;
  top:50%;
  transform:translateY(-50%);
  cursor:pointer;
}

.btn-login{
  width:100%;
  padding:12px;
  background:#2563eb;
  border:none;
  border-radius:10px;
  color:#fff;
  font-weight:700;
  cursor:pointer;
}

.btn-login:hover{
  background:#1d4ed8;
}

.err{
  background:#fef2f2;
  border:1.5px solid #fecaca;
  border-radius:9px;
  padding:10px;
  color:#dc2626;
  font-size:12px;
  margin-bottom:16px;
}

.divider{
  display:flex;
  align-items:center;
  gap:10px;
  margin:20px 0;
}

.divider span{
  font-size:11px;
  color:#94a3b8;
}

.divider::before,.divider::after{
  content:'';
  flex:1;
  height:1px;
  background:#e2e8f0;
}

.hint{
  background:#eff6ff;
  border:1.5px solid #bfdbfe;
  border-radius:9px;
  padding:11px;
  text-align:center;
  font-size:12px;
  color:#1d4ed8;
}

.dev{
  margin-top:28px;
  text-align:center;
  font-size:11px;
  color:#94a3b8;
}

.dev strong{
  color:#2563eb;
}

@media(max-width:700px){
  .left{display:none;}
  .right{width:100%;}
}
</style>
</head>

<body>

<div class="wrap">

  <!-- LEFT -->
  <div class="left">
    <div class="brand">
      <div class="brand-ico">
        <img src="logo.png" alt="Company Logo">
      </div>
      <div>
        <div class="brand-name">Da Vinci Ceramics</div>
        <div class="brand-sub">Installation Management</div>
      </div>
    </div>

    <div class="hero">
      <h2>Manage every installation project</h2>
      <p>Track tiles, mosaics, crews, payments and delivery schedules — all in one place.</p>
    </div>

    <div class="lstats">
      <div class="ls"><div class="n">100%</div><div class="l">Trackable</div></div>
      <div class="ls"><div class="n">Live</div><div class="l">Updates</div></div>
      <div class="ls"><div class="n">Smart</div><div class="l">Calendar</div></div>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="right">
    <h3>Welcome back Chanaka 👋</h3>
    <p class="sub">Sign in to your admin account</p>

    <?php if($error): ?>
      <div class="err">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="field">
        <label>Username</label>
        <input type="text" name="username" required>
      </div>

      <div class="field">
        <label>Password</label>
        <div class="pw">
          <input type="password" name="password" id="pwInp" required>
          <span class="eye" onclick="
            const e=document.getElementById('pwInp');
            e.type=e.type==='password'?'text':'password';
          ">👁</span>
        </div>
      </div>

      <button type="submit" class="btn-login">Sign In →</button>
    </form>

    <div class="divider"><span>demo credentials</span></div>

    <div class="hint">
      Username: <strong>admin</strong> · Password: <strong>password</strong>
    </div>

    <div class="dev">
      Developed by <strong>Davinci IT</strong>
    </div>

  </div>

</div>

</body>
</html>