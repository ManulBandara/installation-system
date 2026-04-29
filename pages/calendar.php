<?php
require_once '../includes/auth.php';
requireLogin();
$pdo=getDB();
$pageTitle='Calendar — TileFlow Pro';

$year=(int)($_GET['year']??date('Y'));
$month=(int)($_GET['month']??date('m'));
$sp=$_GET['sp']??'';

if($month<1){$month=12;$year--;} if($month>12){$month=1;$year++;}
$pm=$month==1?12:$month-1; $py=$month==1?$year-1:$year;
$nm=$month==12?1:$month+1; $ny=$month==12?$year+1:$year;

$sql="SELECT * FROM installations WHERE YEAR(installation_date)=? AND MONTH(installation_date)=?";
$prm=[$year,$month];
if($sp){$sql.=" AND sales_person=?";$prm[]=$sp;}
$stmt=$pdo->prepare($sql);$stmt->execute($prm);
$mInst=$stmt->fetchAll();

$byDay=[];
foreach($mInst as $inst){$d=(int)date('j',strtotime($inst['installation_date']));$byDay[$d][]=$inst;}
$spList=$pdo->query("SELECT DISTINCT sales_person FROM installations WHERE sales_person IS NOT NULL AND sales_person!='' ORDER BY sales_person")->fetchAll(PDO::FETCH_COLUMN);
$dim=cal_days_in_month(CAL_GREGORIAN,$month,$year);
$fdow=(int)date('w',mktime(0,0,0,$month,1,$year));
$mName=date('F',mktime(0,0,0,$month,1,$year));

$pal=[
  ['#dbeafe','#1e40af','#2563eb'],['#d1fae5','#065f46','#16a34a'],
  ['#fce7f3','#9d174d','#db2777'],['#ede9fe','#4c1d95','#7c3aed'],
  ['#ffedd5','#7c2d12','#ea580c'],['#cffafe','#164e63','#0891b2'],
  ['#fef9c3','#78350f','#b45309'],['#ffe4e6','#881337','#e11d48'],
];
$cmap=[];
foreach($spList as $i=>$s) $cmap[$s]=$pal[$i%count($pal)];
$doneC=count(array_filter($mInst,fn($x)=>$x['checkbox_status']==='Done'));

include '../includes/header.php';
?>
<div class="topbar">
  <div class="tl">
    <h1>Calendar View</h1>
    <div class="crumb"><?=$mName?> <?=$year?> &nbsp;·&nbsp; <?=count($mInst)?> jobs &nbsp;·&nbsp; <?=$doneC?> completed</div>
  </div>
  <div class="tr">
    <button class="thbtn" id="thBtn" onclick="toggleTheme()">🌙</button>
    <a href="installations.php?action=new" class="btn btn-p">+ New Installation</a>
  </div>
</div>
<div class="page">

  <div class="card" style="margin-bottom:14px;">
    <div style="padding:11px 15px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;border-bottom:1px solid var(--bd);">
      <div style="display:flex;align-items:center;gap:6px;">
        <a href="?year=<?=$py?>&month=<?=$pm?>&sp=<?=urlencode($sp)?>" class="btn btn-g btn-sm">‹ Prev</a>
        <span style="font-size:14px;font-weight:800;min-width:150px;text-align:center;letter-spacing:-.2px;"><?=$mName?> <?=$year?></span>
        <a href="?year=<?=$ny?>&month=<?=$nm?>&sp=<?=urlencode($sp)?>" class="btn btn-g btn-sm">Next ›</a>
        <a href="?year=<?=date('Y')?>&month=<?=date('m')?>&sp=<?=urlencode($sp)?>" class="btn btn-g btn-sm">Today</a>
      </div>
      <div style="height:18px;width:1px;background:var(--bd)"></div>
      <div style="display:flex;gap:14px;font-size:12px;">
        <span><strong style="color:var(--t1)"><?=count($mInst)?></strong> <span style="color:var(--t4)">total</span></span>
        <span><strong style="color:var(--green)"><?=$doneC?></strong> <span style="color:var(--t4)">done</span></span>
        <span><strong style="color:var(--amber)"><?=count($mInst)-$doneC?></strong> <span style="color:var(--t4)">pending</span></span>
      </div>
    </div>
    <div style="padding:9px 15px;display:flex;align-items:center;gap:7px;flex-wrap:wrap;">
      <span style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--t4);">Salesperson:</span>
      <a href="?year=<?=$year?>&month=<?=$month?>" class="chip <?=!$sp?'on':''?>">All</a>
      <?php foreach($spList as $s): $c=$cmap[$s]??['#f3f4f6','#374151','#374151']; ?>
      <a href="?year=<?=$year?>&month=<?=$month?>&sp=<?=urlencode($s)?>"
         class="chip <?=$sp===$s?'on':''?>"
         style="<?=$sp===$s?'':'background:'.$c[0].';color:'.$c[1].';border-color:'.$c[0].';'?>">
        <?=htmlspecialchars($s)?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if(!$sp&&count($cmap)>0): ?>
  <div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:12px;">
    <?php foreach($cmap as $s=>$c): ?>
    <div style="display:flex;align-items:center;gap:5px;">
      <div style="width:9px;height:9px;border-radius:50%;background:<?=$c[2]?>"></div>
      <span style="font-size:11.5px;color:var(--t3);font-weight:500;"><?=htmlspecialchars($s)?></span>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="card" style="overflow:hidden">
    <div style="display:grid;grid-template-columns:repeat(7,1fr);background:var(--sur2);border-bottom:1px solid var(--bd);">
      <?php foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $dw): ?>
      <div style="padding:9px 10px;text-align:center;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--t4);"><?=$dw?></div>
      <?php endforeach; ?>
    </div>
    <div style="display:grid;grid-template-columns:repeat(7,1fr);">
      <?php for($i=0;$i<$fdow;$i++): ?>
      <div style="min-height:108px;border-right:1px solid var(--bd);border-bottom:1px solid var(--bd);background:var(--sur2)"></div>
      <?php endfor; ?>

      <?php for($d=1;$d<=$dim;$d++):
        $isToday=($d==date('j')&&$month==date('n')&&$year==date('Y'));
        $dJobs=$byDay[$d]??[];
        $dowi=($fdow+$d-1)%7;
        $isWknd=($dowi===0||$dowi===6);
        $bgDef=$isToday?'#eff6ff':($isWknd?'var(--sur2)':'var(--sur)');
        $bgHov=$isToday?'#dbeafe':'var(--sur2)';
      ?>
      <div style="min-height:108px;border-right:1px solid var(--bd);border-bottom:1px solid var(--bd);padding:7px;background:<?=$bgDef?>;transition:background .1s"
           onmouseenter="this.style.background='<?=$bgHov?>'" onmouseleave="this.style.background='<?=$bgDef?>'">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:5px;">
          <span style="<?=$isToday?'background:var(--blue);color:#fff;width:21px;height:21px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;':'font-size:11.5px;font-weight:'.($isWknd?'500':'700').';color:'.($isWknd?'var(--t4)':'var(--t2)').';'?>"><?=$d?></span>
          <?php if(count($dJobs)>0): ?>
          <span style="font-size:9.5px;font-weight:800;background:var(--blue-l);color:var(--blue);padding:1px 5px;border-radius:99px;"><?=count($dJobs)?></span>
          <?php endif; ?>
        </div>
        <?php $shown=0; foreach($dJobs as $inst): if($shown>=2) break;
          $c=$cmap[$inst['sales_person']??'']??['#f3f4f6','#374151','#374151'];
          $ico=['Done'=>'✅','InProgress'=>'🔄','Pending'=>'⏳'][$inst['checkbox_status']??'Pending']??'⏳';
          $shown++;
        ?>
        <div onclick='showDet(<?=json_encode($inst)?>)'
             style="background:<?=$c[0]?>;color:<?=$c[1]?>;border-radius:5px;padding:3px 6px;margin-bottom:2px;cursor:pointer;font-size:10px;border-left:2.5px solid <?=$c[2]?>"
             title="<?=htmlspecialchars($inst['customer'])?>">
          <div style="font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?=$ico?> <?=htmlspecialchars($inst['customer'])?></div>
          <?php if($inst['location']): ?><div style="opacity:.7;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-size:9px;"><?=htmlspecialchars($inst['location'])?></div><?php endif; ?>
        </div>
        <?php endforeach; ?>
        <?php if(count($dJobs)>2): ?>
        <div style="font-size:10px;color:var(--blue);font-weight:600;cursor:pointer;" onclick='showDay(<?=json_encode($dJobs)?>,<?=$d?>)'>+<?=count($dJobs)-2?> more</div>
        <?php endif; ?>
      </div>
      <?php endfor; ?>

      <?php $trail=(7-(($fdow+$dim)%7))%7; for($i=0;$i<$trail;$i++): ?>
      <div style="min-height:108px;border-right:1px solid var(--bd);border-bottom:1px solid var(--bd);background:var(--sur2)"></div>
      <?php endfor; ?>
    </div>
  </div>
</div>

<div class="bkd" id="detMod">
  <div class="modal" style="max-width:480px">
    <div class="mh"><h3 id="dTitle">Details</h3><div class="mx" onclick="closeModal('detMod')">✕</div></div>
    <div class="mb" id="dBody"></div>
    <div class="mf">
      <button class="btn btn-g" onclick="closeModal('detMod')">Close</button>
      <a id="dEdit" href="#" class="btn btn-p">✏️ Edit</a>
    </div>
  </div>
</div>

<div class="bkd" id="dayMod">
  <div class="modal" style="max-width:400px">
    <div class="mh"><h3 id="dayTitle">Jobs</h3><div class="mx" onclick="closeModal('dayMod')">✕</div></div>
    <div id="dayBody" style="max-height:380px;overflow-y:auto;padding:6px 0"></div>
  </div>
</div>

<script>
const CMAP=<?=json_encode($cmap)?>;
const pc={fullypaid:'bg',partialpaid:'ba',pending:'ba',unpaid:'br'};
const pl={fullypaid:'Fully Paid',partialpaid:'Partial',pending:'Pending',unpaid:'Unpaid'};
const sc={Done:'bg',InProgress:'bs',Pending:'ba'};

function row(l,v){return `<div><div style="font-size:9.5px;font-weight:800;text-transform:uppercase;letter-spacing:.7px;color:var(--t4);margin-bottom:2px;">${l}</div><div style="font-size:12.5px;">${v}</div></div>`;}

function showDet(r){
  document.getElementById('dTitle').textContent=r.customer;
  document.getElementById('dEdit').href='installations.php?action=edit&id='+r.id;
  document.getElementById('dBody').innerHTML=`
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
      ${row('Invoice No','<span style="color:var(--blue);font-weight:800;">'+r.invoice_no+'</span>')}
      ${row('Customer','<strong>'+r.customer+'</strong>')}
      ${row('Description',r.description||'—')}
      ${row('Location',r.location||'—')}
      ${row('Area (sqft)',r.area_sqft||'—')}
      ${row('Tiles/Mosaics',r.tiles_mosaics||'—')}
      ${row('Qty',r.qty||'—')}
      ${row('Grout',r.grout||'—')}
      ${row('Crew',r.installation_crew||'—')}
      ${row('Salesperson',r.sales_person||'—')}
      ${row('Install Date',r.installation_date||'—')}
      ${row('Completion',r.completion_date||'—')}
      ${row('Payment','<span class="badge '+(pc[r.payment_status]||'bx')+'">'+(pl[r.payment_status]||r.payment_status)+'</span>')}
      ${row('Status','<span class="badge '+(sc[r.checkbox_status]||'bx')+'">'+r.checkbox_status+'</span>')}
    </div>
    ${r.remark?`<div style="background:var(--sur2);border:1px solid var(--bd);border-radius:8px;padding:10px 12px;font-size:12px;color:var(--t3);margin-bottom:12px;">📝 ${r.remark}</div>`:''}
    <div style="display:flex;gap:18px;font-size:12px;color:var(--t2);">
      <span>${r.invoice_received=='1'?'✅':'⬜'} Invoice Received</span>
      <span>${r.payment_receipt_received=='1'?'✅':'⬜'} Payment Receipt</span>
    </div>`;
  openModal('detMod');
}

function showDay(jobs,d){
  document.getElementById('dayTitle').textContent='Jobs — Day '+d;
  document.getElementById('dayBody').innerHTML=jobs.map(r=>{
    const c=CMAP[r.sales_person]||['#f3f4f6','#374151','#374151'];
    return `<div style="padding:11px 18px;border-bottom:1px solid var(--bd);display:flex;align-items:center;gap:10px;cursor:pointer;" onclick="closeModal('dayMod');showDet(${JSON.stringify(r).replace(/"/g,'&quot;')})">
      <div style="width:8px;height:8px;border-radius:50%;background:${c[2]};flex-shrink:0;"></div>
      <div style="flex:1;"><div style="font-size:13px;font-weight:600;">${r.customer}</div><div style="font-size:11px;color:var(--t4);">${r.location||''} ${r.sales_person?'· '+r.sales_person:''}</div></div>
      <span style="color:var(--t4);font-size:12px;">→</span>
    </div>`;
  }).join('');
  openModal('dayMod');
}
</script>
<?php include '../includes/footer.php'; ?>