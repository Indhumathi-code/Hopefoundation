<?php
// =========================================
// admin_dashboard.php — GiveHope Admin Dashboard
// =========================================
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: Adminlogin.php');
    exit;
}
require_once 'db.php';

// Stats
$total_donations = $conn->query("SELECT COUNT(*) as c FROM donations")->fetch_assoc()['c'];
$total_amount    = $conn->query("SELECT SUM(amount) as s FROM donations")->fetch_assoc()['s'] ?? 0;
$today_count     = $conn->query("SELECT COUNT(*) as c FROM donations WHERE DATE(donated_at)=CURDATE()")->fetch_assoc()['c'];
$today_amount    = $conn->query("SELECT SUM(amount) as s FROM donations WHERE DATE(donated_at)=CURDATE()")->fetch_assoc()['s'] ?? 0;
$pending_joins   = $conn->query("SELECT COUNT(*) as c FROM join_requests WHERE status='pending'")->fetch_assoc()['c'];

// By type breakdown
$type_res = $conn->query("SELECT donation_type, COUNT(*) as cnt, SUM(amount) as total FROM donations GROUP BY donation_type ORDER BY total DESC");
$by_type = [];
while($row = $type_res->fetch_assoc()) $by_type[] = $row;

// Export to CSV
if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=donations_' . date('Y-m-d') . '.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID','Name','Email','Phone','Type','Amount','Date']);
    $res = $conn->query("SELECT id,name,email,phone,donation_type,amount,donated_at FROM donations ORDER BY donated_at DESC");
    while($r = $res->fetch_assoc()) fputcsv($out, $r);
    fclose($out);
    exit;
}

// Delete donation
if (isset($_GET['del_donation'])) {
    $did = intval($_GET['del_donation']);
    $conn->query("DELETE FROM donations WHERE id=$did");
    header('Location: Admindashboard.php?deleted=1');
    exit;
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: Adminlogin.php');
    exit;
}

// Fetch donations with search/filter
$search = trim($_GET['q'] ?? '');
$filter_type = trim($_GET['type'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

$where = "WHERE 1=1";
if ($search)      $where .= " AND (name LIKE '%" . $conn->real_escape_string($search) . "%' OR email LIKE '%" . $conn->real_escape_string($search) . "%')";
if ($filter_type) $where .= " AND donation_type='" . $conn->real_escape_string($filter_type) . "'";

$total_rows  = $conn->query("SELECT COUNT(*) as c FROM donations $where")->fetch_assoc()['c'];
$total_pages = ceil($total_rows / $per_page);
$donations   = $conn->query("SELECT * FROM donations $where ORDER BY donated_at DESC LIMIT $per_page OFFSET $offset");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Admin Dashboard — GiveHope</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@700;900&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root{--orange:#F97316;--orange-deep:#EA580C;--orange-light:#FFF7ED;--dark:#0F0A06;--mid:#5C4A35;--muted:#A0896E;--cream:#FDFAF6;--white:#fff;--border:rgba(249,115,22,0.12);--green:#10B981;--blue:#3B82F6;--red:#EF4444;--yellow:#F59E0B}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Outfit',sans-serif;background:#F4EFE8;color:var(--dark);min-height:100vh}

/* SIDEBAR */
.layout{display:flex;min-height:100vh}
.sidebar{width:250px;background:var(--dark);position:fixed;top:0;left:0;bottom:0;z-index:100;display:flex;flex-direction:column;padding:24px 20px;transition:transform 0.3s}
.sidebar-logo{font-family:'Fraunces',serif;font-size:20px;font-weight:700;color:#fff;margin-bottom:36px;display:flex;align-items:center;gap:10px}
.sidebar-logo .logo-dot{width:36px;height:36px;background:var(--orange);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px}
.nav-item{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;color:rgba(255,255,255,0.5);font-size:14px;font-weight:500;cursor:pointer;text-decoration:none;transition:all 0.2s;margin-bottom:4px}
.nav-item:hover,.nav-item.active{background:rgba(249,115,22,0.15);color:#fff}
.nav-item.active{border-left:3px solid var(--orange)}
.nav-icon{width:20px;text-align:center;font-size:16px}
.sidebar-bottom{margin-top:auto}
.logout-btn{width:100%;background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.2);color:#EF4444;padding:11px;border-radius:12px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:600;cursor:pointer;transition:all 0.2s}
.logout-btn:hover{background:rgba(239,68,68,0.2)}
.admin-avatar{display:flex;align-items:center;gap:10px;padding:12px 14px;background:rgba(255,255,255,0.05);border-radius:12px;margin-bottom:16px}
.avatar-circle{width:34px;height:34px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:700;color:#fff}
.avatar-info{flex:1}
.avatar-name{font-size:13px;font-weight:600;color:#fff}
.avatar-role{font-size:11px;color:rgba(255,255,255,0.4)}

/* MAIN */
.main{flex:1;margin-left:250px;min-height:100vh;display:flex;flex-direction:column}
.topbar{background:var(--white);padding:20px 36px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
.page-title{font-family:'Fraunces',serif;font-size:24px;font-weight:700;color:var(--dark);letter-spacing:-0.5px}
.topbar-actions{display:flex;gap:10px;align-items:center}
.btn-export{background:var(--green);color:#fff;padding:9px 18px;border-radius:10px;border:none;font-family:'Outfit',sans-serif;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;transition:all 0.2s;display:flex;align-items:center;gap:6px}
.btn-export:hover{background:#059669}
.btn-view-join{background:var(--blue);color:#fff;padding:9px 18px;border-radius:10px;border:none;font-family:'Outfit',sans-serif;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;transition:all 0.2s;display:flex;align-items:center;gap:6px}
.btn-view-join:hover{background:#2563EB}
.pending-badge{background:var(--orange);color:#fff;font-size:11px;font-weight:700;padding:2px 7px;border-radius:20px;margin-left:4px}
.content{padding:32px 36px;flex:1}

/* STAT CARDS */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:32px}
.stat-card{background:var(--white);border-radius:18px;padding:24px 20px;border:1px solid var(--border);transition:all 0.25s;position:relative;overflow:hidden}
.stat-card::before{content:'';position:absolute;top:-30px;right:-30px;width:80px;height:80px;border-radius:50%;opacity:0.08}
.stat-card.blue::before{background:#3B82F6}
.stat-card.green::before{background:#10B981}
.stat-card.orange::before{background:#F97316}
.stat-card.purple::before{background:#8B5CF6}
.stat-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(0,0,0,0.08)}
.stat-icon{font-size:24px;margin-bottom:12px}
.stat-val{font-family:'Fraunces',serif;font-size:34px;font-weight:900;line-height:1;letter-spacing:-1px;margin-bottom:4px}
.stat-card.blue .stat-val{color:#3B82F6}
.stat-card.green .stat-val{color:#10B981}
.stat-card.orange .stat-val{color:#F97316}
.stat-card.purple .stat-val{color:#8B5CF6}
.stat-lbl{font-size:13px;color:var(--muted);font-weight:500}
.stat-sub{font-size:11px;color:var(--muted);margin-top:8px;padding-top:8px;border-top:1px solid rgba(0,0,0,0.05)}

/* BREAKDOWN CARDS */
.breakdown{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px}
.break-card{background:var(--white);border-radius:14px;padding:20px;border:1px solid var(--border);display:flex;align-items:center;gap:14px}
.break-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.break-icon.edu{background:#EFF6FF}
.break-icon.med{background:#F0FDF4}
.break-icon.food{background:#FFF7ED}
.break-txt{}
.break-title{font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--muted);margin-bottom:4px}
.break-amt{font-family:'Fraunces',serif;font-size:22px;font-weight:700;color:var(--dark);letter-spacing:-0.5px}
.break-cnt{font-size:11px;color:var(--muted);margin-top:2px}

/* TABLE */
.table-card{background:var(--white);border-radius:18px;border:1px solid var(--border);overflow:hidden}
.table-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
.table-title{font-size:16px;font-weight:700;color:var(--dark)}
.table-filters{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.search-box{position:relative}
.search-box input{padding:9px 14px 9px 36px;border:1.5px solid var(--border);border-radius:10px;font-family:'Outfit',sans-serif;font-size:13px;outline:none;transition:border-color 0.2s;background:var(--cream);width:200px}
.search-box input:focus{border-color:var(--orange)}
.search-box::before{content:'🔍';position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px}
.filter-select{padding:9px 12px;border:1.5px solid var(--border);border-radius:10px;font-family:'Outfit',sans-serif;font-size:13px;outline:none;background:var(--cream);cursor:pointer}
.filter-select:focus{border-color:var(--orange)}
table{width:100%;border-collapse:collapse}
thead th{background:var(--cream);padding:12px 16px;text-align:left;font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);border-bottom:1px solid var(--border)}
tbody tr{border-bottom:1px solid rgba(0,0,0,0.04);transition:background 0.15s}
tbody tr:hover{background:#FDFAF6}
tbody tr:last-child{border-bottom:none}
td{padding:14px 16px;font-size:14px;color:var(--dark)}
.type-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600}
.type-badge.education{background:#EFF6FF;color:#3B82F6}
.type-badge.medical{background:#F0FDF4;color:#10B981}
.type-badge.food{background:#FFF7ED;color:#F97316}
.type-badge.general{background:#FAF5FF;color:#8B5CF6}
.amount-cell{font-family:'Fraunces',serif;font-size:16px;font-weight:600;color:var(--green)}
.del-btn{background:#FEF2F2;border:1px solid #FECACA;color:var(--red);padding:6px 12px;border-radius:8px;font-family:'Outfit',sans-serif;font-size:12px;font-weight:600;cursor:pointer;transition:all 0.2s;text-decoration:none;display:inline-block}
.del-btn:hover{background:var(--red);color:#fff}

/* PAGINATION */
.pagination{padding:16px 24px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
.page-info{font-size:13px;color:var(--muted)}
.page-links{display:flex;gap:6px}
.page-link{padding:7px 13px;border-radius:8px;border:1.5px solid var(--border);font-size:13px;font-weight:500;text-decoration:none;color:var(--mid);background:var(--white);transition:all 0.2s}
.page-link:hover,.page-link.active{background:var(--orange);border-color:var(--orange);color:#fff}

/* TOAST */
.toast{position:fixed;top:20px;right:24px;background:var(--dark);color:#fff;padding:14px 22px;border-radius:12px;font-size:14px;font-weight:500;box-shadow:0 16px 40px rgba(0,0,0,0.2);z-index:9999;border-left:4px solid var(--green);display:flex;align-items:center;gap:10px}

/* MOBILE */
@media(max-width:1024px){
  .sidebar{transform:translateX(-100%)}
  .main{margin-left:0}
  .stats-grid{grid-template-columns:repeat(2,1fr)}
  .breakdown{grid-template-columns:1fr}
  .content{padding:20px}
  .topbar{padding:16px 20px}
}
</style>
</head>
<body>
<?php if(isset($_GET['deleted'])): ?>
<div class="toast">✅ Donation record deleted successfully.</div>
<script>setTimeout(()=>document.querySelector('.toast').remove(),3000)</script>
<?php endif; ?>

<div class="layout">
<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-dot">💚</div>
    Hope Admin
  </div>
  <a href="Admindashboard.php" class="nav-item active"><span class="nav-icon">📊</span> Dashboard</a>
  <a href="Viewjoin.php" class="nav-item"><span class="nav-icon">🤝</span> Join Requests <?php if($pending_joins>0):?><span class="pending-badge"><?=$pending_joins?></span><?php endif;?></a>
  <a href="index.php" class="nav-item" target="_blank"><span class="nav-icon">🌐</span> View Website</a>
  <div class="sidebar-bottom">
    <div class="admin-avatar">
      <div class="avatar-circle"><?= strtoupper(substr($_SESSION['admin_name'],0,1)) ?></div>
      <div class="avatar-info">
        <div class="avatar-name"><?= htmlspecialchars($_SESSION['admin_name']) ?></div>
        <div class="avatar-role">Administrator</div>
      </div>
    </div>
    <a href="?logout=1"><button class="logout-btn">🚪 Logout</button></a>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <div class="topbar">
    <div class="page-title">GiveHope Admin Dashboard</div>
    <div class="topbar-actions">
      <a href="?export=1" class="btn-export">📥 Export CSV</a>
      <a href="Viewjoin.php" class="btn-view-join">🤝 Join Requests <?php if($pending_joins>0):?><span class="pending-badge"><?=$pending_joins?></span><?php endif;?></a>
    </div>
  </div>

  <div class="content">
    <!-- STATS -->
    <div class="stats-grid">
      <div class="stat-card blue">
        <div class="stat-icon">🧾</div>
        <div class="stat-val"><?= number_format($total_donations) ?></div>
        <div class="stat-lbl">Total Donations</div>
        <div class="stat-sub">All time records</div>
      </div>
      <div class="stat-card green">
        <div class="stat-icon">💰</div>
        <div class="stat-val">₹<?= number_format($total_amount) ?></div>
        <div class="stat-lbl">Total Amount Raised</div>
        <div class="stat-sub">Across all campaigns</div>
      </div>
      <div class="stat-card orange">
        <div class="stat-icon">📅</div>
        <div class="stat-val"><?= $today_count ?></div>
        <div class="stat-lbl">Today's Donations</div>
        <div class="stat-sub">₹<?= number_format($today_amount) ?> today</div>
      </div>
      <div class="stat-card purple">
        <div class="stat-icon">🤝</div>
        <div class="stat-val"><?= $pending_joins ?></div>
        <div class="stat-lbl">Pending Join Requests</div>
        <div class="stat-sub"><a href="Viewjoin.php" style="color:inherit">View all →</a></div>
      </div>
    </div>

    <!-- BREAKDOWN BY TYPE -->
    <?php if(count($by_type)>0): ?>
    <div class="breakdown">
      <?php $icons=['Education'=>'📚','Medical'=>'🏥','Food'=>'🍱','General'=>'🌟'];
            $cls=['Education'=>'edu','Medical'=>'med','Food'=>'food','General'=>'edu'];
      foreach($by_type as $t): ?>
      <div class="break-card">
        <div class="break-icon <?= $cls[$t['donation_type']] ?? 'edu' ?>"><?= $icons[$t['donation_type']] ?? '💚' ?></div>
        <div class="break-txt">
          <div class="break-title"><?= htmlspecialchars($t['donation_type']) ?></div>
          <div class="break-amt">₹<?= number_format($t['total']) ?></div>
          <div class="break-cnt"><?= $t['cnt'] ?> donation<?= $t['cnt']!=1?'s':'' ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- TABLE -->
    <div class="table-card">
      <div class="table-header">
        <div class="table-title">📋 Donation Records <span style="color:var(--muted);font-weight:400;font-size:13px">(<?= $total_rows ?> total)</span></div>
        <form method="GET" class="table-filters">
          <div class="search-box">
            <input type="text" name="q" placeholder="Search name or email..." value="<?= htmlspecialchars($search) ?>"/>
          </div>
          <select name="type" class="filter-select" onchange="this.form.submit()">
            <option value="">All Types</option>
            <option value="Education" <?= $filter_type==='Education'?'selected':'' ?>>Education</option>
            <option value="Medical"   <?= $filter_type==='Medical'  ?'selected':'' ?>>Medical</option>
            <option value="Food"      <?= $filter_type==='Food'     ?'selected':'' ?>>Food</option>
            <option value="General"   <?= $filter_type==='General'  ?'selected':'' ?>>General</option>
          </select>
          <button type="submit" style="padding:9px 16px;background:var(--orange);color:#fff;border:none;border-radius:10px;cursor:pointer;font-family:'Outfit',sans-serif;font-weight:600;font-size:13px">Search</button>
          <?php if($search||$filter_type):?><a href="Admindashboard.php" style="padding:9px 12px;background:#f1e8de;color:var(--mid);border-radius:10px;text-decoration:none;font-size:13px;font-weight:500">Clear</a><?php endif;?>
        </form>
      </div>

      <div style="overflow-x:auto">
        <table>
          <thead>
            <tr>
              <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Type</th><th>Amount</th><th>Date & Time</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php if($donations && $donations->num_rows > 0):
            while($row = $donations->fetch_assoc()): ?>
            <tr>
              <td><strong>#<?= $row['id'] ?></strong></td>
              <td style="font-weight:600"><?= htmlspecialchars($row['name']) ?></td>
              <td style="color:var(--muted)"><?= htmlspecialchars($row['email']) ?></td>
              <td style="color:var(--muted)"><?= htmlspecialchars($row['phone']) ?></td>
              <td>
                <span class="type-badge <?= strtolower($row['donation_type']) ?>">
                  <?= $icons[$row['donation_type']] ?? '💚' ?> <?= htmlspecialchars($row['donation_type']) ?>
                </span>
              </td>
              <td><span class="amount-cell">₹<?= number_format($row['amount']) ?></span></td>
              <td style="color:var(--muted);font-size:13px"><?= date('d M Y, h:i A', strtotime($row['donated_at'])) ?></td>
              <td>
                <a href="?del_donation=<?= $row['id'] ?>&<?= http_build_query(['q'=>$search,'type'=>$filter_type,'page'=>$page]) ?>"
                   class="del-btn"
                   onclick="return confirm('Delete this donation record?')">🗑 Delete</a>
              </td>
            </tr>
            <?php endwhile;
          else: ?>
            <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--muted)">No donation records found.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- PAGINATION -->
      <?php if($total_pages > 1): ?>
      <div class="pagination">
        <div class="page-info">Showing <?= $offset+1 ?>–<?= min($offset+$per_page,$total_rows) ?> of <?= $total_rows ?> records</div>
        <div class="page-links">
          <?php for($p=1;$p<=$total_pages;$p++): ?>
          <a href="?q=<?= urlencode($search) ?>&type=<?= urlencode($filter_type) ?>&page=<?=$p?>"
             class="page-link <?= $p==$page?'active':'' ?>"><?= $p ?></a>
          <?php endfor; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
</div>
</body>
</html>