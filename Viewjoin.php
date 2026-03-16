<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: Adminlogin.php'); exit; }
require_once 'db.php';

// Approve
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $conn->query("UPDATE join_requests SET status='approved' WHERE id=$id");
    header('Location: Viewjoin.php?msg=approved'); exit;
}
// Reject
if (isset($_GET['reject'])) {
    $id = intval($_GET['reject']);
    $conn->query("UPDATE join_requests SET status='rejected' WHERE id=$id");
    header('Location: Viewjoin.php?msg=rejected'); exit;
}
// Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM join_requests WHERE id=$id");
    header('Location: Viewjoin.php?msg=deleted'); exit;
}

$search = trim($_GET['q'] ?? '');
$filter_status = trim($_GET['status'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10; $offset = ($page-1)*$per_page;

$where = "WHERE 1=1";
if ($search)       $where .= " AND (first_name LIKE '%" . $conn->real_escape_string($search) . "%' OR email LIKE '%" . $conn->real_escape_string($search) . "%')";
if ($filter_status) $where .= " AND status='" . $conn->real_escape_string($filter_status) . "'";

$total_rows  = $conn->query("SELECT COUNT(*) as c FROM join_requests $where")->fetch_assoc()['c'];
$total_pages = ceil($total_rows / $per_page);
$requests    = $conn->query("SELECT * FROM join_requests $where ORDER BY submitted_at DESC LIMIT $per_page OFFSET $offset");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Join Requests — Hope Foundation Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@700;900&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root{--orange:#F97316;--orange-deep:#EA580C;--orange-light:#FFF7ED;--dark:#0F0A06;--mid:#5C4A35;--muted:#A0896E;--cream:#FDFAF6;--white:#fff;--border:rgba(249,115,22,0.12);--green:#10B981;--blue:#3B82F6;--red:#EF4444;--yellow:#F59E0B}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Outfit',sans-serif;background:#F4EFE8;color:var(--dark);min-height:100vh}
.layout{display:flex;min-height:100vh}
.sidebar{width:250px;background:var(--dark);position:fixed;top:0;left:0;bottom:0;display:flex;flex-direction:column;padding:24px 20px}
.sidebar-logo{font-family:'Fraunces',serif;font-size:20px;font-weight:700;color:#fff;margin-bottom:36px;display:flex;align-items:center;gap:10px}
.logo-dot{width:36px;height:36px;background:var(--orange);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px}
.nav-item{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;color:rgba(255,255,255,0.5);font-size:14px;font-weight:500;cursor:pointer;text-decoration:none;transition:all 0.2s;margin-bottom:4px}
.nav-item:hover,.nav-item.active{background:rgba(249,115,22,0.15);color:#fff}
.nav-item.active{border-left:3px solid var(--orange)}
.pending-badge{background:var(--orange);color:#fff;font-size:11px;font-weight:700;padding:2px 7px;border-radius:20px;margin-left:4px}
.sidebar-bottom{margin-top:auto}
.admin-avatar{display:flex;align-items:center;gap:10px;padding:12px 14px;background:rgba(255,255,255,0.05);border-radius:12px;margin-bottom:16px}
.avatar-circle{width:34px;height:34px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#fff}
.avatar-name{font-size:13px;font-weight:600;color:#fff}
.avatar-role{font-size:11px;color:rgba(255,255,255,0.4)}
.logout-btn{width:100%;background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.2);color:#EF4444;padding:11px;border-radius:12px;font-family:'Outfit',sans-serif;font-size:14px;font-weight:600;cursor:pointer}
.main{flex:1;margin-left:250px}
.topbar{background:var(--white);padding:20px 36px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
.page-title{font-family:'Fraunces',serif;font-size:24px;font-weight:700;color:var(--dark);letter-spacing:-0.5px}
.content{padding:32px 36px}
.table-card{background:var(--white);border-radius:18px;border:1px solid var(--border);overflow:hidden}
.table-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
.table-title{font-size:16px;font-weight:700}
.table-filters{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.search-box{position:relative}
.search-box input{padding:9px 14px 9px 36px;border:1.5px solid var(--border);border-radius:10px;font-family:'Outfit',sans-serif;font-size:13px;outline:none;background:var(--cream);width:200px;transition:border-color 0.2s}
.search-box input:focus{border-color:var(--orange)}
.search-box::before{content:'🔍';position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:13px}
.filter-select{padding:9px 12px;border:1.5px solid var(--border);border-radius:10px;font-family:'Outfit',sans-serif;font-size:13px;outline:none;background:var(--cream);cursor:pointer}
table{width:100%;border-collapse:collapse}
thead th{background:var(--cream);padding:12px 16px;text-align:left;font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);border-bottom:1px solid var(--border)}
tbody tr{border-bottom:1px solid rgba(0,0,0,0.04);transition:background 0.15s}
tbody tr:hover{background:#FDFAF6}
td{padding:14px 16px;font-size:14px}
.status-badge{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:600}
.status-badge.pending{background:#FEF3C7;color:#D97706}
.status-badge.approved{background:#D1FAE5;color:#059669}
.status-badge.rejected{background:#FEE2E2;color:#DC2626}
.action-btns{display:flex;gap:6px;flex-wrap:wrap}
.btn-approve{background:#D1FAE5;border:1px solid #6EE7B7;color:#059669;padding:6px 12px;border-radius:8px;font-family:'Outfit',sans-serif;font-size:12px;font-weight:600;cursor:pointer;transition:all 0.2s;text-decoration:none;display:inline-block}
.btn-approve:hover{background:var(--green);color:#fff}
.btn-reject{background:#FEF3C7;border:1px solid #FCD34D;color:#D97706;padding:6px 12px;border-radius:8px;font-family:'Outfit',sans-serif;font-size:12px;font-weight:600;cursor:pointer;transition:all 0.2s;text-decoration:none;display:inline-block}
.btn-reject:hover{background:var(--yellow);color:#fff}
.btn-delete{background:#FEE2E2;border:1px solid #FECACA;color:var(--red);padding:6px 12px;border-radius:8px;font-family:'Outfit',sans-serif;font-size:12px;font-weight:600;cursor:pointer;transition:all 0.2s;text-decoration:none;display:inline-block}
.btn-delete:hover{background:var(--red);color:#fff}
.pagination{padding:16px 24px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
.page-info{font-size:13px;color:var(--muted)}
.page-links{display:flex;gap:6px}
.page-link{padding:7px 13px;border-radius:8px;border:1.5px solid var(--border);font-size:13px;font-weight:500;text-decoration:none;color:var(--mid);background:var(--white);transition:all 0.2s}
.page-link:hover,.page-link.active{background:var(--orange);border-color:var(--orange);color:#fff}
.toast{position:fixed;top:20px;right:24px;background:var(--dark);color:#fff;padding:14px 22px;border-radius:12px;font-size:14px;box-shadow:0 16px 40px rgba(0,0,0,0.2);z-index:9999;border-left:4px solid var(--green)}
@media(max-width:1024px){.sidebar{display:none}.main{margin-left:0}.content{padding:20px}.topbar{padding:16px 20px}}
</style>
</head>
<body>
<?php if(isset($_GET['msg'])): $msgs=['approved'=>'✅ Request approved!','rejected'=>'⚠️ Request rejected.','deleted'=>'🗑 Record deleted.']; ?>
<div class="toast"><?= $msgs[$_GET['msg']] ?? '' ?></div>
<script>setTimeout(()=>document.querySelector('.toast')?.remove(),3000)</script>
<?php endif; ?>

<div class="layout">
<aside class="sidebar">
  <div class="sidebar-logo"><div class="logo-dot">💛</div>Hope Admin</div>
  <a href="Admindashboard.php" class="nav-item"><span>📊</span> Dashboard</a>
  <a href="view_join.php" class="nav-item active"><span>🤝</span> Join Requests</a>
  <a href="index.php" class="nav-item" target="_blank"><span>🌐</span> View Website</a>
  <div class="sidebar-bottom">
    <div class="admin-avatar">
      <div class="avatar-circle"><?= strtoupper(substr($_SESSION['admin_name'],0,1)) ?></div>
      <div><div class="avatar-name"><?= htmlspecialchars($_SESSION['admin_name']) ?></div><div class="avatar-role">Administrator</div></div>
    </div>
    <a href="Admindashboard.php?logout=1"><button class="logout-btn">🚪 Logout</button></a>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <div class="page-title">🤝 Join Us Requests</div>
    <a href="Admindashboard.php" style="text-decoration:none;background:var(--cream);border:1.5px solid var(--border);padding:9px 18px;border-radius:10px;font-size:13px;font-weight:600;color:var(--mid)">← Back to Dashboard</a>
  </div>
  <div class="content">
    <div class="table-card">
      <div class="table-header">
        <div class="table-title">📋 All Requests <span style="color:var(--muted);font-weight:400;font-size:13px">(<?= $total_rows ?> total)</span></div>
        <form method="GET" class="table-filters">
          <div class="search-box"><input type="text" name="q" placeholder="Search name or email..." value="<?= htmlspecialchars($search) ?>"/></div>
          <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="pending"  <?= $filter_status==='pending' ?'selected':'' ?>>Pending</option>
            <option value="approved" <?= $filter_status==='approved'?'selected':'' ?>>Approved</option>
            <option value="rejected" <?= $filter_status==='rejected'?'selected':'' ?>>Rejected</option>
          </select>
          <button type="submit" style="padding:9px 16px;background:var(--orange);color:#fff;border:none;border-radius:10px;cursor:pointer;font-family:'Outfit',sans-serif;font-weight:600;font-size:13px">Search</button>
          <?php if($search||$filter_status):?><a href="view_join.php" style="padding:9px 12px;background:#f1e8de;color:var(--mid);border-radius:10px;text-decoration:none;font-size:13px;font-weight:500">Clear</a><?php endif;?>
        </form>
      </div>
      <div style="overflow-x:auto">
        <table>
          <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Interest</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
          <tbody>
          <?php if($requests && $requests->num_rows > 0):
            while($r = $requests->fetch_assoc()): ?>
          <tr>
            <td><strong>#<?= $r['id'] ?></strong></td>
            <td style="font-weight:600"><?= htmlspecialchars($r['first_name'].' '.$r['last_name']) ?></td>
            <td style="color:var(--muted)"><?= htmlspecialchars($r['email']) ?></td>
            <td style="color:var(--muted)"><?= htmlspecialchars($r['phone']) ?></td>
            <td style="font-size:13px;color:var(--mid)"><?= htmlspecialchars($r['interest'] ?: '—') ?></td>
            <td style="color:var(--muted);font-size:13px"><?= date('d M Y', strtotime($r['submitted_at'])) ?></td>
            <td><span class="status-badge <?= $r['status'] ?>"><?= $r['status']==='pending'?'⏳':($r['status']==='approved'?'✅':'❌') ?> <?= ucfirst($r['status']) ?></span></td>
            <td>
              <div class="action-btns">
                <?php if($r['status']==='pending'): ?>
                <a href="?approve=<?=$r['id']?>" class="btn-approve" onclick="return confirm('Approve this request?')">✅ Approve</a>
                <a href="?reject=<?=$r['id']?>"  class="btn-reject"  onclick="return confirm('Reject this request?')">⚠️ Reject</a>
                <?php endif; ?>
                <a href="?delete=<?=$r['id']?>" class="btn-delete" onclick="return confirm('Delete this record?')">🗑</a>
              </div>
            </td>
          </tr>
          <?php endwhile; else: ?>
          <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--muted)">No join requests found.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
      <?php if($total_pages>1): ?>
      <div class="pagination">
        <div class="page-info">Showing <?=$offset+1?>–<?=min($offset+$per_page,$total_rows)?> of <?=$total_rows?></div>
        <div class="page-links">
          <?php for($p=1;$p<=$total_pages;$p++): ?>
          <a href="?q=<?=urlencode($search)?>&status=<?=urlencode($filter_status)?>&page=<?=$p?>" class="page-link <?=$p==$page?'active':'' ?>"><?=$p?></a>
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