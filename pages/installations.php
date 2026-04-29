<?php
require_once '../includes/auth.php';
requireLogin();
$pdo=getDB();
$pageTitle='Installations — TileFlow Pro';
$action=$_GET['action']??'';
$id=(int)($_GET['id']??0);

if($action==='delete'&&$id>0){
    $pdo->prepare("DELETE FROM installations WHERE id=?")->execute([$id]);
    header('Location: installations.php?success='.urlencode('Record deleted.')); exit();
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $eid=(int)($_POST['edit_id']??0);
    $d=[
        trim($_POST['invoice_no']??''),
        trim($_POST['customer']??''),
        trim($_POST['description']??''),
        trim($_POST['location']??''),
        $_POST['area_sqft']!==''?$_POST['area_sqft']:null,
        trim($_POST['tiles_mosaics']??''),
        $_POST['qty']!==''?$_POST['qty']:null,
        trim($_POST['grout']??''),
        trim($_POST['installation_crew']??''),
        !empty($_POST['installation_date'])?$_POST['installation_date']:null,
        !empty($_POST['completion_date'])?$_POST['completion_date']:null,
        trim($_POST['sales_person']??''),
        $_POST['payment_status']??'pending',
        $_POST['checkbox_status']??'Pending',
        trim($_POST['remark']??''),
        isset($_POST['invoice_received'])?1:0,
        isset($_POST['payment_receipt_received'])?1:0,
    ];
    if($eid>0){
        $d[]=$eid;
        $pdo->prepare("UPDATE installations SET invoice_no=?,customer=?,description=?,location=?,area_sqft=?,tiles_mosaics=?,qty=?,grout=?,installation_crew=?,installation_date=?,completion_date=?,sales_person=?,payment_status=?,checkbox_status=?,remark=?,invoice_received=?,payment_receipt_received=? WHERE id=?")->execute($d);
        header('Location: installations.php?success='.urlencode('Installation updated.')); exit();
    } else {
        $pdo->prepare("INSERT INTO installations (invoice_no,customer,description,location,area_sqft,tiles_mosaics,qty,grout,installation_crew,installation_date,completion_date,sales_person,payment_status,checkbox_status,remark,invoice_received,payment_receipt_received) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute($d);
        header('Location: installations.php?success='.urlencode('Installation added.')); exit();
    }
}

$filter=$_GET['filter']??''; $search=$_GET['q']??'';
$where=['1=1']; $params=[];
if($filter==='pending')   {$where[]="checkbox_status='Pending'";}
if($filter==='inprogress'){$where[]="checkbox_status='InProgress'";}
if($filter==='done')      {$where[]="checkbox_status='Done'";}
if($filter==='unpaid')    {$where[]="payment_status IN ('pending','unpaid','partialpaid')";}
if($search){$where[]="(customer LIKE ? OR invoice_no LIKE ? OR location LIKE ? OR sales_person LIKE ? OR installation_crew LIKE ? OR description LIKE ?)";$s="%$search%";array_push($params,$s,$s,$s,$s,$s,$s);}
$stmt=$pdo->prepare("SELECT * FROM installations WHERE ".implode(' AND ',$where)." ORDER BY installation_date DESC,created_at DESC");
$stmt->execute($params); $rows=$stmt->fetchAll();

$tot_all =$pdo->query("SELECT COUNT(*) FROM installations")->fetchColumn();
$cnt_pen =$pdo->query("SELECT COUNT(*) FROM installations WHERE checkbox_status='Pending'")->fetchColumn();
$cnt_ip  =$pdo->query("SELECT COUNT(*) FROM installations WHERE checkbox_status='InProgress'")->fetchColumn();
$cnt_done=$pdo->query("SELECT COUNT(*) FROM installations WHERE checkbox_status='Done'")->fetchColumn();
$cnt_unp =$pdo->query("SELECT COUNT(*) FROM installations WHERE payment_status IN ('pending','unpaid','partialpaid')")->fetchColumn();

$editRec=null;
if($action==='edit'&&$id>0){$s2=$pdo->prepare("SELECT * FROM installations WHERE id=?");$s2->execute([$id]);$editRec=$s2->fetch();}

include '../includes/header.php';
$pc=['fullypaid'=>'bg','partialpaid'=>'ba','pending'=>'ba','unpaid'=>'br'];
$pl=['fullypaid'=>'Fully Paid','partialpaid'=>'Partial','pending'=>'Pending','unpaid'=>'Unpaid'];
$sc=['Done'=>'bg','InProgress'=>'bs','Pending'=>'ba'];
?>
<div class="topbar">
  <div class="tl">
    <h1>Installation Sheet</h1>
    <div class="crumb"><?=count($rows)?> records<?=$filter?" · $filter":''?><?=$search?" · \"$search\"":''?></div>
  </div>
  <div class="tr">
    <button class="thbtn" id="thBtn" onclick="toggleTheme()">🌙</button>
    <button class="btn btn-p" onclick="resetForm();openModal('iMod')">+ Add Installation</button>
  </div>
</div>
<div class="page">

  <div class="card" style="margin-bottom:14px;">
    <div style="padding:12px 15px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;border-bottom:1px solid var(--bd);">
      <div class="sbox">
        <span class="si">🔍</span>
        <input type="text" id="sInp" placeholder="Search customer, invoice, location, crew…" value="<?=htmlspecialchars($search)?>"
               onkeydown="if(event.key==='Enter')window.location='installations.php?q='+encodeURIComponent(this.value)+'<?=$filter?'&filter='.$filter:''?>'">
      </div>
      <button class="btn btn-g btn-sm" onclick="window.location='installations.php?q='+encodeURIComponent(document.getElementById('sInp').value)+'<?=$filter?'&filter='.$filter:''?>'">Search</button>
      <?php if($search||$filter): ?><a href="installations.php" class="btn btn-g btn-sm">✕ Clear</a><?php endif; ?>
    </div>
    <div style="padding:9px 15px;display:flex;align-items:center;gap:7px;flex-wrap:wrap;">
      <span style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--t4);">Filter:</span>
      <a href="installations.php" class="chip <?=!$filter?'on':''?>">All (<?=$tot_all?>)</a>
      <a href="installations.php?filter=pending" class="chip <?=$filter==='pending'?'on':''?>">⏳ Pending (<?=$cnt_pen?>)</a>
      <a href="installations.php?filter=inprogress" class="chip <?=$filter==='inprogress'?'on':''?>">⚙️ In Progress (<?=$cnt_ip?>)</a>
      <a href="installations.php?filter=done" class="chip <?=$filter==='done'?'on':''?>">✅ Done (<?=$cnt_done?>)</a>
      <a href="installations.php?filter=unpaid" class="chip <?=$filter==='unpaid'?'on':''?>">💳 Unpaid (<?=$cnt_unp?>)</a>
    </div>
  </div>

  <div class="card">
    <div class="tw">
      <table>
        <thead>
          <tr>
            <th>#</th><th>Invoice No</th><th>Customer</th><th>Description</th><th>Location</th>
            <th>Area sqft</th><th>Tiles / Mosaics</th><th>Qty</th><th>Grout</th><th>Crew</th>
            <th>Install Date</th><th>Completion</th><th>Salesperson</th><th>Payment</th><th>Status</th>
            <th>Inv.</th><th>Rcpt.</th><th>Remark</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if(empty($rows)): ?>
          <tr><td colspan="19"><div class="empty"><div class="empty-i">📋</div><h4>No Records Found</h4><p><?=$search||$filter?'Try adjusting your search or filter.':'Click "+ Add Installation" to get started.'?></p></div></td></tr>
        <?php else: ?>
        <?php foreach($rows as $i=>$r): $ps=$r['payment_status']??'pending';$st=$r['checkbox_status']??'Pending'; ?>
        <tr>
          <td class="tm" style="font-size:11px;"><?=$i+1?></td>
          <td><span style="color:var(--blue);font-weight:800;font-size:11.5px;"><?=htmlspecialchars($r['invoice_no'])?></span></td>
          <td class="tp" style="white-space:nowrap"><?=htmlspecialchars($r['customer'])?></td>
          <td class="tm" style="max-width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="<?=htmlspecialchars($r['description']??'')?>"><?=htmlspecialchars($r['description']??'—')?></td>
          <td style="white-space:nowrap"><?=htmlspecialchars($r['location']??'—')?></td>
          <td class="tno" style="text-align:right"><?=$r['area_sqft']?number_format($r['area_sqft'],2):'—'?></td>
          <td class="tm"><?=htmlspecialchars($r['tiles_mosaics']??'—')?></td>
          <td class="tno" style="text-align:right"><?=$r['qty']??'—'?></td>
          <td class="tm"><?=htmlspecialchars($r['grout']??'—')?></td>
          <td><?php if($r['installation_crew']): ?><div class="crew"><div class="crew-av"><?=strtoupper(substr($r['installation_crew'],0,1))?></div><?=htmlspecialchars($r['installation_crew'])?></div><?php else: ?>—<?php endif; ?></td>
          <td class="tm" style="white-space:nowrap"><?=$r['installation_date']?date('d M Y',strtotime($r['installation_date'])):'—'?></td>
          <td class="tm" style="white-space:nowrap"><?=$r['completion_date']?date('d M Y',strtotime($r['completion_date'])):'—'?></td>
          <td style="white-space:nowrap;font-weight:500"><?=htmlspecialchars($r['sales_person']??'—')?></td>
          <td><span class="badge <?=$pc[$ps]??'bx'?>"><?=$pl[$ps]??$ps?></span></td>
          <td><span class="badge <?=$sc[$st]??'bx'?>"><?=$st?></span></td>
          <td style="text-align:center;font-size:14px"><?=$r['invoice_received']?'✅':'⬜'?></td>
          <td style="text-align:center;font-size:14px"><?=$r['payment_receipt_received']?'✅':'⬜'?></td>
          <td class="tm" style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="<?=htmlspecialchars($r['remark']??'')?>"><?=$r['remark']?htmlspecialchars($r['remark']):'—'?></td>
          <td style="white-space:nowrap">
            <button class="btn btn-g btn-ico btn-sm" onclick='openEdit(<?=json_encode($r)?>)' title="Edit">✏️</button>
            <a href="installations.php?action=delete&id=<?=$r['id']?>" class="btn btn-d btn-ico btn-sm" onclick="return confirm('Delete this record?')" title="Delete">🗑️</a>
          </td>
        </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
    <?php if(!empty($rows)): ?>
    <div style="padding:10px 15px;background:var(--sur2);border-top:1px solid var(--bd);display:flex;justify-content:space-between;align-items:center;">
      <span style="font-size:11.5px;color:var(--t4);">Showing <strong style="color:var(--t2)"><?=count($rows)?></strong> of <strong style="color:var(--t2)"><?=$tot_all?></strong> records</span>
      <span style="font-size:11px;color:var(--t4)">Updated <?=date('d M Y, H:i')?></span>
    </div>
    <?php endif; ?>
  </div>
</div>

<div class="bkd" id="iMod">
  <div class="modal">
    <div class="mh"><h3 id="mTitle">New Installation</h3><div class="mx" onclick="closeModal('iMod')">✕</div></div>
    <form method="POST" id="iForm">
      <input type="hidden" name="edit_id" id="eId" value="0">
      <div class="mb">
        <div class="fsec">
          <div class="fsec-t">📄 Basic Information</div>
          <div class="fg fg3">
            <div class="fl"><label>Invoice No *</label><input type="text" name="invoice_no" class="fi" placeholder="e.g. 2025-08-15" required id="f_invoice_no"></div>
            <div class="fl"><label>Customer *</label><input type="text" name="customer" class="fi" placeholder="Full name" required id="f_customer"></div>
            <div class="fl"><label>Description</label><input type="text" name="description" class="fi" placeholder="e.g. Mosaics laying" id="f_description"></div>
          </div>
        </div>
        <div class="fsec">
          <div class="fsec-t">🪟 Job Details</div>
          <div class="fg fg3" style="margin-bottom:12px">
            <div class="fl"><label>Location</label><input type="text" name="location" class="fi" placeholder="City / Area" id="f_location"></div>
            <div class="fl"><label>Area (sq.ft)</label><input type="number" name="area_sqft" class="fi" step="0.01" placeholder="0.00" id="f_area_sqft"></div>
            <div class="fl"><label>Tiles / Mosaics</label><input type="text" name="tiles_mosaics" class="fi" placeholder="e.g. R15030" id="f_tiles_mosaics"></div>
          </div>
          <div class="fg fg4">
            <div class="fl"><label>Qty</label><input type="number" name="qty" class="fi" placeholder="0" id="f_qty"></div>
            <div class="fl"><label>Grout</label><input type="text" name="grout" class="fi" placeholder="Type" id="f_grout"></div>
            <div class="fl"><label>Install Crew</label><input type="text" name="installation_crew" class="fi" placeholder="e.g. Udaya" id="f_installation_crew"></div>
            <div class="fl"><label>Salesperson</label><input type="text" name="sales_person" class="fi" placeholder="e.g. Mr. Errol" id="f_sales_person"></div>
          </div>
        </div>
        <div class="fsec">
          <div class="fsec-t">📅 Dates &amp; Status</div>
          <div class="fg fg4">
            <div class="fl"><label>Install Date</label><input type="date" name="installation_date" class="fi" id="f_installation_date"></div>
            <div class="fl"><label>Completion Date</label><input type="date" name="completion_date" class="fi" id="f_completion_date"></div>
            <div class="fl"><label>Payment Status</label>
              <select name="payment_status" class="fs" id="f_payment_status">
                <option value="pending">Pending</option>
                <option value="fullypaid">Fully Paid</option>
                <option value="partialpaid">Partially Paid</option>
                <option value="unpaid">Unpaid</option>
              </select>
            </div>
            <div class="fl"><label>Job Status</label>
              <select name="checkbox_status" class="fs" id="f_checkbox_status">
                <option value="Pending">Pending</option>
                <option value="InProgress">In Progress</option>
                <option value="Done">Done</option>
              </select>
            </div>
          </div>
        </div>
        <div class="fsec">
          <div class="fsec-t">📝 Notes &amp; Receipts</div>
          <div class="fl" style="margin-bottom:11px"><label>Remark</label><textarea name="remark" class="fta" placeholder="Additional notes…" id="f_remark"></textarea></div>
          <div style="display:flex;gap:20px;flex-wrap:wrap">
            <label class="fchk"><input type="checkbox" name="invoice_received" id="f_invoice_received"> Invoice Received</label>
            <label class="fchk"><input type="checkbox" name="payment_receipt_received" id="f_payment_receipt_received"> Payment Receipt Received</label>
          </div>
        </div>
      </div>
      <div class="mf">
        <button type="button" class="btn btn-g" onclick="closeModal('iMod')">Cancel</button>
        <button type="submit" class="btn btn-p">💾 Save Installation</button>
      </div>
    </form>
  </div>
</div>

<script>
const FLD=['invoice_no','customer','description','location','area_sqft','tiles_mosaics','qty','grout','installation_crew','installation_date','completion_date','sales_person','payment_status','checkbox_status','remark'];
function openEdit(r){
  document.getElementById('mTitle').textContent='Edit Installation';
  document.getElementById('eId').value=r.id;
  FLD.forEach(f=>{const e=document.getElementById('f_'+f);if(e)e.value=r[f]??'';});
  document.getElementById('f_invoice_received').checked=r.invoice_received==1;
  document.getElementById('f_payment_receipt_received').checked=r.payment_receipt_received==1;
  openModal('iMod');
}
function resetForm(){
  document.getElementById('mTitle').textContent='New Installation';
  document.getElementById('eId').value='0';
  document.getElementById('iForm').reset();
}
<?php if($action==='new'): ?>resetForm();openModal('iMod');<?php endif; ?>
<?php if($editRec): ?>openEdit(<?=json_encode($editRec)?>);<?php endif; ?>
</script>
<?php include '../includes/footer.php'; ?>