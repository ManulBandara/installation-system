<?php
require_once '../includes/auth.php';
requireLogin();
$pdo=getDB();
$pageTitle='Dashboard — TileFlow Pro';
$total     =$pdo->query("SELECT COUNT(*) FROM installations")->fetchColumn();
$done      =$pdo->query("SELECT COUNT(*) FROM installations WHERE checkbox_status='Done'")->fetchColumn();
$inprog    =$pdo->query("SELECT COUNT(*) FROM installations WHERE checkbox_status='InProgress'")->fetchColumn();
$pending   =$pdo->query("SELECT COUNT(*) FROM installations WHERE checkbox_status='Pending'")->fetchColumn();
$fullypaid =$pdo->query("SELECT COUNT(*) FROM installations WHERE payment_status='fullypaid'")->fetchColumn();
$unpaid    =$pdo->query("SELECT COUNT(*) FROM installations WHERE payment_status IN ('pending','unpaid')")->fetchColumn();
$thisMonth =$pdo->query("SELECT COUNT(*) FROM installations WHERE MONTH(installation_date)=MONTH(NOW()) AND YEAR(installation_date)=YEAR(NOW())")->fetchColumn();
$recent    =$pdo->query("SELECT * FROM installations ORDER BY created_at DESC LIMIT 8")->fetchAll();
$spStats   =$pdo->query("SELECT sales_person,COUNT(*) as cnt FROM installations WHERE sales_person IS NOT NULL AND sales_person!='' GROUP BY sales_person ORDER BY cnt DESC LIMIT 6")->fetchAll();
$upcoming  =$pdo->query("SELECT * FROM installations WHERE installation_date>=CURDATE() ORDER BY installation_date ASC LIMIT 5")->fetchAll();
include '../includes/header.php';
$pc=['fullypaid'=>'bg','partialpaid'=>'ba','pending'=>'ba','unpaid'=>'br'];
$pl=['fullypaid'=>'Fully Paid','partialpaid'=>'Partial','pending'=>'Pending','unpaid'=>'Unpaid'];
$sc=['Done'=>'bg','InProgress'=>'bs','Pending'=>'ba'];
?>
<div class="topbar">
  <div class="tl">
    <h1>Dashboard</h1>
    <div class="crumb"><?= date('l, F j, Y') ?> &nbsp;·&nbsp; <?= $thisMonth ?> jobs this month</div>
  </div>
  <div class="tr">
    <button class="thbtn" id="thBtn" onclick="toggleTheme()" title="Toggle dark mode">🌙</button>
    <a href="installations.php?action=new" class="btn btn-p">+ New Installation</a>
  </div>     
</div>
<div class="page">
  <div class="sgrid">
    <div class="stat"><div class="stop"><div><div class="sval"><?=$total?></div><div class="slbl">Total Jobs</div></div><div class="sico ic-bl">📋</div></div><div class="ssub sneu">All records</div></div>
    <div class="stat"><div class="stop"><div><div class="sval"><?=$done?></div><div class="slbl">Completed</div></div><div class="sico ic-gr">✅</div></div><div class="ssub sup">↑ <?=$total>0?round($done/$total*100):0?>% rate</div></div>
    <div class="stat"><div class="stop"><div><div class="sval"><?=$inprog?></div><div class="slbl">In Progress</div></div><div class="sico ic-sk">⚙️</div></div><div class="ssub sneu">Active now</div></div>
    <div class="stat"><div class="stop"><div><div class="sval"><?=$pending?></div><div class="slbl">Pending</div></div><div class="sico ic-am">⏳</div></div><div class="ssub sdn">Needs attention</div></div>
    <div class="stat"><div class="stop"><div><div class="sval"><?=$fullypaid?></div><div class="slbl">Fully Paid</div></div><div class="sico ic-gr">💰</div></div><div class="ssub sup">↑ <?=$total>0?round($fullypaid/$total*100):0?>% paid</div></div>
    <div class="stat"><div class="stop"><div><div class="sval"><?=$unpaid?></div><div class="slbl">Unpaid</div></div><div class="sico ic-re">💳</div></div><div class="ssub sdn">Pending payment</div></div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 300px;gap:16px;margin-bottom:16px;">
    <div class="card">
      <div class="ch"><div><h3>Recent Installations</h3><p>Latest job entries</p></div><a href="installations.php" class="btn btn-g btn-sm">View all →</a></div>
      <div class="tw">
        <table>
          <thead><tr><th>Invoice</th><th>Customer</th><th>Location</th><th>Crew</th><th>Date</th><th>Payment</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach($recent as $r): $ps=$r['payment_status']??'pending';$st=$r['checkbox_status']??'Pending'; ?>
          <tr>
            <td><span style="color:var(--blue);font-weight:700;font-size:11.5px;"><?=htmlspecialchars($r['invoice_no'])?></span></td>
            <td class="tp"><?=htmlspecialchars($r['customer'])?></td>
            <td class="tm"><?=htmlspecialchars($r['location']??'—')?></td>
            <td><?php if($r['installation_crew']): ?><div class="crew"><div class="crew-av"><?=strtoupper(substr($r['installation_crew'],0,1))?></div><?=htmlspecialchars($r['installation_crew'])?></div><?php else: ?>—<?php endif; ?></td>
            <td class="tm" style="white-space:nowrap"><?=$r['installation_date']?date('d M Y',strtotime($r['installation_date'])):'—'?></td>
            <td><span class="badge <?=$pc[$ps]??'bx'?>"><?=$pl[$ps]??$ps?></span></td>
            <td><span class="badge <?=$sc[$st]??'bx'?>"><?=$st?></span></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:14px;">
      <div class="card" style="flex:1">
        <div class="ch"><div><h3>📅 Upcoming</h3></div><a href="calendar.php" class="btn btn-g btn-xs">Calendar</a></div>
        <?php if(empty($upcoming)): ?>
        <div style="padding:24px;text-align:center;color:var(--t4);font-size:12px;">No upcoming jobs</div>
        <?php else: ?>
        <?php foreach($upcoming as $j): ?>
        <div style="padding:10px 15px;border-bottom:1px solid var(--bd);display:flex;align-items:center;gap:10px;">
          <div style="width:36px;height:36px;border-radius:9px;background:var(--blue-l);border:1px solid rgba(37,99,235,.15);display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;">
            <span style="font-size:8px;font-weight:800;color:var(--blue);text-transform:uppercase;"><?=date('M',strtotime($j['installation_date']))?></span>
            <span style="font-size:15px;font-weight:800;color:var(--blue);line-height:1.1;"><?=date('d',strtotime($j['installation_date']))?></span>
          </div>
          <div style="flex:1;min-width:0;">
            <div style="font-size:12.5px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?=htmlspecialchars($j['customer'])?></div>
            <div style="font-size:11px;color:var(--t4);margin-top:1px;"><?=htmlspecialchars($j['location']??'—')?></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="card">
        <div class="ch"><h3>👤 Sales Leaderboard</h3></div>
        <div class="cb">
        <?php foreach($spStats as $idx=>$sp): ?>
        <div style="margin-bottom:12px;">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
            <div style="display:flex;align-items:center;gap:6px;">
              <span style="font-size:10px;font-weight:700;color:var(--t4);width:14px;"><?=$idx+1?>.</span>
              <span style="font-size:12.5px;font-weight:600;"><?=htmlspecialchars($sp['sales_person'])?></span>
            </div>
            <span style="font-size:12px;font-weight:800;color:var(--blue);"><?=$sp['cnt']?></span>
          </div>
          <div class="prog"><div class="progb" style="width:<?=$total>0?round($sp['cnt']/$total*100):0?>%"></div></div>
        </div>
        <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
    <a href="installations.php?action=new" class="qa"><div class="qa-ico ic-bl">➕</div><div><div class="qa-t">New Installation</div><div class="qa-s">Add a job</div></div><div class="qa-arr">→</div></a>
    <a href="installations.php?filter=pending" class="qa"><div class="qa-ico ic-am">⏳</div><div><div class="qa-t">Pending</div><div class="qa-s"><?=$pending?> waiting</div></div><div class="qa-arr">→</div></a>
    <a href="installations.php?filter=unpaid" class="qa"><div class="qa-ico ic-re">💳</div><div><div class="qa-t">Unpaid</div><div class="qa-s"><?=$unpaid?> outstanding</div></div><div class="qa-arr">→</div></a>
    <a href="calendar.php" class="qa"><div class="qa-ico ic-sk">📅</div><div><div class="qa-t">Calendar</div><div class="qa-s">View schedule</div></div><div class="qa-arr">→</div></a>
  </div>
</div>
<?php include '../includes/footer.php'; ?>