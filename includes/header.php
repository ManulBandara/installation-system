<?php
?><!DOCTYPE html>
<html lang="en" id="htmlEl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'TileFlow Pro' ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>
// Apply theme before paint to avoid flash
(function(){
  if(localStorage.getItem('tfTheme')==='dark')
    document.getElementById('htmlEl').classList.add('dark');
})();
</script>
<style>
/* ===== TOKENS ===== */
:root{
  --bg:#f1f5f9;
  --sur:#ffffff;
  --sur2:#f8fafc;
  --sur3:#f1f5f9;
  --bd:#e2e8f0;
  --bd2:#cbd5e1;
  --t1:#0f172a;
  --t2:#334155;
  --t3:#64748b;
  --t4:#94a3b8;
  --blue:#2563eb;
  --blue-d:#1d4ed8;
  --blue-l:#eff6ff;
  --blue-r:rgba(37,99,235,.12);
  --green:#16a34a;
  --green-bg:#f0fdf4;
  --green-bd:#bbf7d0;
  --amber:#d97706;
  --amber-bg:#fffbeb;
  --amber-bd:#fde68a;
  --red:#dc2626;
  --red-bg:#fef2f2;
  --red-bd:#fecaca;
  --sky:#0284c7;
  --sky-bg:#f0f9ff;
  --sky-bd:#bae6fd;
  --sw:252px;
  --th:58px;
  --sh1:0 1px 2px rgba(0,0,0,.05);
  --sh2:0 1px 3px rgba(0,0,0,.06),0 4px 12px rgba(0,0,0,.06);
  --sh3:0 4px 6px rgba(0,0,0,.04),0 16px 40px rgba(0,0,0,.09);
  --sh4:0 8px 16px rgba(0,0,0,.05),0 32px 64px rgba(0,0,0,.12);
  --r1:6px;--r2:10px;--r3:14px;--r4:18px;
}
.dark{
  --bg:#0d1117;
  --sur:#161b22;
  --sur2:#1c2128;
  --sur3:#21262d;
  --bd:#30363d;
  --bd2:#3d444d;
  --t1:#e6edf3;
  --t2:#b1bac4;
  --t3:#7d8590;
  --t4:#4d5566;
  --blue:#4493f8;
  --blue-d:#388bfd;
  --blue-l:rgba(68,147,248,.1);
  --blue-r:rgba(68,147,248,.2);
  --green:#3fb950;
  --green-bg:rgba(63,185,80,.1);
  --green-bd:rgba(63,185,80,.25);
  --amber:#d29922;
  --amber-bg:rgba(210,153,34,.1);
  --amber-bd:rgba(210,153,34,.25);
  --red:#f85149;
  --red-bg:rgba(248,81,73,.1);
  --red-bd:rgba(248,81,73,.25);
  --sky:#79c0ff;
  --sky-bg:rgba(121,192,255,.1);
  --sky-bd:rgba(121,192,255,.25);
  --sh1:0 1px 2px rgba(0,0,0,.3);
  --sh2:0 1px 3px rgba(0,0,0,.3),0 4px 12px rgba(0,0,0,.3);
  --sh3:0 4px 6px rgba(0,0,0,.3),0 16px 40px rgba(0,0,0,.4);
  --sh4:0 8px 16px rgba(0,0,0,.4),0 32px 64px rgba(0,0,0,.5);
}

/* ===== RESET ===== */
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--t1);min-height:100vh;font-size:13.5px;line-height:1.5;transition:background .2s,color .2s}
a{text-decoration:none;color:inherit}
::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:var(--bd2);border-radius:99px}

/* ===== SIDEBAR ===== */
.sb{position:fixed;inset-block:0;left:0;width:var(--sw);background:var(--sur);border-right:1px solid var(--bd);display:flex;flex-direction:column;z-index:100;transition:background .2s,border-color .2s}
.sb-head{padding:15px 14px;border-bottom:1px solid var(--bd);display:flex;align-items:center;gap:10px}
.sb-logo{width:34px;height:34px;background:linear-gradient(135deg,#1e3a8a,#3b82f6);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0;box-shadow:0 2px 8px rgba(37,99,235,.3)}
.sb-name{font-size:14px;font-weight:800;color:var(--t1);letter-spacing:-.3px}
.sb-tag{font-size:9px;text-transform:uppercase;letter-spacing:1.2px;color:var(--t4);margin-top:1px}
.sb-nav{padding:10px 10px;flex:1;overflow-y:auto}
.sb-sec{margin-bottom:18px}
.sb-sec-title{font-size:9.5px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--t4);padding:0 8px;margin-bottom:4px}
.na{display:flex;align-items:center;gap:9px;padding:7px 10px;border-radius:var(--r2);color:var(--t3);font-size:13px;font-weight:500;transition:all .12s;margin-bottom:1px}
.na:hover{background:var(--sur3);color:var(--t2)}
.na.on{background:var(--blue-l);color:var(--blue);font-weight:600}
.ni{width:17px;text-align:center;font-size:14px;flex-shrink:0}
.sb-foot{padding:11px 10px;border-top:1px solid var(--bd)}
.urow{display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:var(--r2);background:var(--sur2);border:1px solid var(--bd)}
.uav{width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#1e3a8a,#3b82f6);color:#fff;font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.uinfo{flex:1;min-width:0}
.uname{font-size:12px;font-weight:700;color:var(--t1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.urole{font-size:9px;text-transform:uppercase;letter-spacing:.6px;color:var(--t4)}
.logbtn{width:26px;height:26px;border:1px solid var(--bd);border-radius:6px;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:12px;color:var(--t4);transition:all .12s;text-decoration:none}
.logbtn:hover{background:var(--red-bg);color:var(--red);border-color:var(--red-bd)}

/* ===== LAYOUT ===== */
.main{margin-left:var(--sw);min-height:100vh;display:flex;flex-direction:column}
.topbar{height:var(--th);background:var(--sur);border-bottom:1px solid var(--bd);display:flex;align-items:center;justify-content:space-between;padding:0 22px;position:sticky;top:0;z-index:50;transition:background .2s}
.tl h1{font-size:16px;font-weight:800;color:var(--t1);letter-spacing:-.3px}
.tl .crumb{font-size:11px;color:var(--t4);margin-top:1px}
.tr{display:flex;align-items:center;gap:8px}
.page{padding:22px;flex:1}

/* ===== BUTTONS ===== */
.btn{display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:var(--r2);font-family:'Inter',sans-serif;font-size:12.5px;font-weight:600;cursor:pointer;border:none;transition:all .14s;text-decoration:none;white-space:nowrap}
.btn-p{background:var(--blue);color:#fff}
.btn-p:hover{background:var(--blue-d);box-shadow:0 2px 10px rgba(37,99,235,.3);transform:translateY(-1px)}
.btn-p:active{transform:none}
.btn-g{background:var(--sur);color:var(--t2);border:1px solid var(--bd)}
.btn-g:hover{background:var(--sur2);border-color:var(--bd2)}
.btn-d{background:var(--red-bg);color:var(--red);border:1px solid var(--red-bd)}
.btn-d:hover{background:#fee2e2}
.btn-sm{padding:5px 11px;font-size:12px}
.btn-xs{padding:4px 9px;font-size:11px}
.btn-ico{width:30px;height:30px;padding:0;justify-content:center;font-size:13px}
.thbtn{width:34px;height:34px;border-radius:var(--r2);border:1px solid var(--bd);background:var(--sur2);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:15px;transition:all .14s}
.thbtn:hover{border-color:var(--bd2);background:var(--sur3)}

/* ===== CARDS ===== */
.card{background:var(--sur);border:1px solid var(--bd);border-radius:var(--r3);box-shadow:var(--sh1);overflow:hidden;transition:background .2s,border-color .2s}
.ch{padding:14px 18px;border-bottom:1px solid var(--bd);display:flex;align-items:center;justify-content:space-between}
.ch h3{font-size:13.5px;font-weight:700;color:var(--t1)}
.ch p{font-size:11px;color:var(--t4);margin-top:2px}
.cb{padding:18px}

/* ===== STAT CARDS ===== */
.sgrid{display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:14px;margin-bottom:20px}
.stat{background:var(--sur);border:1px solid var(--bd);border-radius:var(--r3);padding:18px 16px;box-shadow:var(--sh1);transition:all .15s;cursor:default}
.stat:hover{box-shadow:var(--sh2);transform:translateY(-2px);border-color:var(--bd2)}
.stop{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px}
.sico{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:17px}
.ic-bl{background:var(--blue-l)}
.ic-gr{background:var(--green-bg)}
.ic-am{background:var(--amber-bg)}
.ic-re{background:var(--red-bg)}
.ic-sk{background:var(--sky-bg)}
.sval{font-size:24px;font-weight:800;color:var(--t1);letter-spacing:-.5px;line-height:1}
.slbl{font-size:11.5px;color:var(--t3);font-weight:500;margin-top:3px}
.ssub{font-size:10.5px;margin-top:8px;font-weight:500}
.sup{color:var(--green)}.sdn{color:var(--red)}.sneu{color:var(--t4)}

/* ===== BADGES ===== */
.badge{display:inline-flex;align-items:center;padding:2px 8px;border-radius:99px;font-size:11px;font-weight:600;white-space:nowrap}
.bg{background:var(--green-bg);color:var(--green);border:1px solid var(--green-bd)}
.ba{background:var(--amber-bg);color:var(--amber);border:1px solid var(--amber-bd)}
.br{background:var(--red-bg);color:var(--red);border:1px solid var(--red-bd)}
.bs{background:var(--sky-bg);color:var(--sky);border:1px solid var(--sky-bd)}
.bb{background:var(--blue-l);color:var(--blue);border:1px solid rgba(37,99,235,.2)}
.bx{background:var(--sur3);color:var(--t3);border:1px solid var(--bd)}

/* ===== TABLE ===== */
.tw{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:1180px}
thead th{background:var(--sur2);padding:9px 13px;text-align:left;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--t3);border-bottom:1px solid var(--bd);white-space:nowrap}
tbody tr{border-bottom:1px solid var(--bd);transition:background .08s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:var(--sur2)}
tbody td{padding:10px 13px;vertical-align:middle;color:var(--t2)}
.tp{font-weight:700;color:var(--t1)}
.tm{color:var(--t4);font-size:12px}
.tno{font-variant-numeric:tabular-nums;font-size:12px}

/* ===== FORM ===== */
.fg{display:grid;gap:13px}
.fg2{grid-template-columns:1fr 1fr}
.fg3{grid-template-columns:1fr 1fr 1fr}
.fg4{grid-template-columns:1fr 1fr 1fr 1fr}
.fl label{display:block;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--t3);margin-bottom:5px}
.fi,.fs,.fta{width:100%;background:var(--sur);border:1.5px solid var(--bd);border-radius:var(--r2);padding:8px 11px;color:var(--t1);font-family:'Inter',sans-serif;font-size:13px;outline:none;transition:all .14s}
.fi:focus,.fs:focus,.fta:focus{border-color:var(--blue);box-shadow:0 0 0 3px var(--blue-r)}
.fi::placeholder{color:var(--t4)}
.fs{appearance:none;cursor:pointer;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath fill='%2364748b' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center;padding-right:28px}
.fta{resize:vertical;min-height:72px}
.fchk{display:flex;align-items:center;gap:7px;cursor:pointer;font-size:13px;color:var(--t2);font-weight:500}
.fchk input{width:14px;height:14px;accent-color:var(--blue);cursor:pointer}
.fsec{background:var(--sur2);border:1px solid var(--bd);border-radius:var(--r2);padding:14px 15px;margin-bottom:13px}
.fsec-t{font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.8px;color:var(--t3);margin-bottom:11px}

/* ===== MODAL ===== */
.bkd{position:fixed;inset:0;background:rgba(0,0,0,.35);backdrop-filter:blur(4px);z-index:200;display:none;align-items:center;justify-content:center;padding:20px}
.bkd.open{display:flex}
.modal{background:var(--sur);border:1px solid var(--bd);border-radius:var(--r4);width:100%;max-width:760px;max-height:92vh;overflow-y:auto;box-shadow:var(--sh4);animation:mpop .16s ease}
@keyframes mpop{from{opacity:0;transform:scale(.96) translateY(6px)}to{opacity:1;transform:none}}
.mh{padding:18px 22px;border-bottom:1px solid var(--bd);display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;background:var(--sur);z-index:1}
.mh h3{font-size:15px;font-weight:800;color:var(--t1);letter-spacing:-.2px}
.mx{width:28px;height:28px;border-radius:7px;background:var(--sur3);border:1px solid var(--bd);display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--t3);font-size:13px;transition:all .12s}
.mx:hover{background:var(--red-bg);color:var(--red);border-color:var(--red-bd)}
.mb{padding:18px 22px}
.mf{padding:13px 22px;border-top:1px solid var(--bd);display:flex;justify-content:flex-end;gap:8px;background:var(--sur2)}

/* ===== SEARCH ===== */
.sbox{position:relative;flex:1;min-width:200px}
.sbox .si{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--t4);font-size:13px;pointer-events:none}
.sbox input{width:100%;background:var(--sur);border:1.5px solid var(--bd);border-radius:var(--r2);padding:7px 11px 7px 32px;font-family:'Inter',sans-serif;font-size:13px;color:var(--t1);outline:none;transition:all .14s}
.sbox input:focus{border-color:var(--blue);box-shadow:0 0 0 3px var(--blue-r)}
.sbox input::placeholder{color:var(--t4)}

/* ===== CHIPS ===== */
.chip{display:inline-flex;align-items:center;gap:4px;padding:4px 11px;border-radius:99px;border:1.5px solid var(--bd);background:var(--sur);color:var(--t3);font-size:11.5px;font-weight:600;cursor:pointer;transition:all .12s;text-decoration:none}
.chip:hover,.chip.on{border-color:var(--blue);color:var(--blue);background:var(--blue-l)}

/* ===== TOAST ===== */
.toasts{position:fixed;top:14px;right:14px;z-index:9999;display:flex;flex-direction:column;gap:7px;pointer-events:none}
.toast{background:var(--sur);border:1px solid var(--bd);border-radius:11px;padding:11px 15px;min-width:250px;max-width:320px;display:flex;align-items:center;gap:9px;box-shadow:var(--sh3);animation:tin .22s ease;font-size:12.5px;font-weight:500;pointer-events:all}
.tok{border-color:var(--green-bd);color:var(--green)}
.terr{border-color:var(--red-bd);color:var(--red)}
@keyframes tin{from{opacity:0;transform:translateX(14px)}to{opacity:1;transform:none}}

/* ===== EMPTY ===== */
.empty{text-align:center;padding:48px 20px;color:var(--t3)}
.empty-i{font-size:40px;margin-bottom:12px;opacity:.55}
.empty h4{font-size:15px;font-weight:700;color:var(--t2);margin-bottom:5px}
.empty p{font-size:12.5px}

/* ===== MISC ===== */
.prog{height:4px;background:var(--sur3);border-radius:99px;overflow:hidden;margin-top:5px}
.progb{height:100%;background:linear-gradient(90deg,var(--blue),#60a5fa);border-radius:99px;transition:width .5s ease}
.crew{display:inline-flex;align-items:center;gap:4px;background:var(--sur3);border:1px solid var(--bd);border-radius:99px;padding:2px 8px 2px 3px;font-size:11px;color:var(--t2);white-space:nowrap}
.crew-av{width:17px;height:17px;border-radius:50%;background:linear-gradient(135deg,#1e3a8a,#3b82f6);color:#fff;font-size:8px;font-weight:800;display:flex;align-items:center;justify-content:center}
.qa{display:flex;align-items:center;gap:12px;padding:13px 15px;border-radius:var(--r3);background:var(--sur);border:1px solid var(--bd);transition:all .14s;text-decoration:none;cursor:pointer}
.qa:hover{border-color:var(--blue);background:var(--blue-l);transform:translateY(-1px);box-shadow:var(--sh2)}
.qa-ico{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0}
.qa-t{font-size:13px;font-weight:700;color:var(--t1)}
.qa-s{font-size:11px;color:var(--t4);margin-top:1px}
.qa-arr{margin-left:auto;color:var(--t4);font-size:13px}
</style>
</head>
<body>
<?php $user = getCurrentUser(); ?>
<aside class="sb">
  <div class="sb-head">
    <div class="sb-logo">🪟</div>
    <div>
      <div class="sb-name">Da Vinci Ceramics</div>
      <div class="sb-tag">Installation Management System</div>
    </div>
  </div>
  <div class="sb-nav">
    <div class="sb-sec">
      <div class="sb-sec-title">Overview</div>
      <a href="dashboard.php" class="na <?= basename($_SERVER['PHP_SELF'])==='dashboard.php'?'on':'' ?>"><span class="ni">📊</span>Dashboard</a>
    </div>
    <div class="sb-sec">
      <div class="sb-sec-title">Jobs</div>
      <a href="installations.php" class="na <?= basename($_SERVER['PHP_SELF'])==='installations.php'&&!($_GET['filter']??'')?'on':'' ?>"><span class="ni">📋</span>All Installations</a>
      <a href="installations.php?filter=pending" class="na <?= ($_GET['filter']??'')==='pending'?'on':'' ?>"><span class="ni">⏳</span>Pending</a>
      <a href="installations.php?filter=inprogress" class="na <?= ($_GET['filter']??'')==='inprogress'?'on':'' ?>"><span class="ni">⚙️</span>In Progress</a>
      <a href="installations.php?filter=done" class="na <?= ($_GET['filter']??'')==='done'?'on':'' ?>"><span class="ni">✅</span>Completed</a>
    </div>
    <div class="sb-sec">
      <div class="sb-sec-title">Finance</div>
      <a href="installations.php?filter=unpaid" class="na <?= ($_GET['filter']??'')==='unpaid'?'on':'' ?>"><span class="ni">💳</span>Unpaid</a>
    </div>
    <div class="sb-sec">
      <div class="sb-sec-title">Schedule</div>
      <a href="calendar.php" class="na <?= basename($_SERVER['PHP_SELF'])==='calendar.php'?'on':'' ?>"><span class="ni">📅</span>Calendar View</a>
    </div>
  </div>
  <div class="sb-foot">
    <div class="urow">
      <div class="uav"><?= strtoupper(substr($user['name'],0,1)) ?></div>
      <div class="uinfo">
        <div class="uname"><?= htmlspecialchars($user['name']) ?></div>
        <div class="urole"><?= htmlspecialchars($user['role']) ?></div>
      </div>
      <a href="logout.php" class="logbtn" title="Sign out">🚪</a>
    </div>
  </div>
</aside>
<div class="toasts" id="toasts"></div>
<div class="main">