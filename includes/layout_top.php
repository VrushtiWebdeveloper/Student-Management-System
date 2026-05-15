<?php
// This file is included in all pages — provides sidebar + topbar
$current_page = basename($_SERVER['PHP_SELF'], '.php');

$menu = [
    ['icon'=>'🏠','label'=>'Dashboard',   'file'=>'dashboard',   'href'=>'dashboard.php'],
    ['icon'=>'👨‍🎓','label'=>'Students',    'file'=>'students',    'href'=>'students.php'],
    ['icon'=>'➕','label'=>'Add Student',  'file'=>'add_student', 'href'=>'add_student.php'],
    ['icon'=>'📝','label'=>'Marks',        'file'=>'marks',       'href'=>'marks.php'],
    ['icon'=>'📋','label'=>'Attendance',   'file'=>'attendance',  'href'=>'attendance.php'],
    ['icon'=>'📊','label'=>'Reports',      'file'=>'reports',     'href'=>'reports.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduManage – <?= ucfirst(str_replace('_',' ',$current_page)) ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin:0; padding:0; }

  :root {
    --navy:   #1a2e4a;
    --teal:   #0d7377;
    --teal2:  #14a085;
    --light:  #f0f6ff;
    --bg:     #f5f7fb;
    --white:  #ffffff;
    --border: #e2e8f0;
    --text:   #334155;
    --muted:  #94a3b8;
    --danger: #ef4444;
    --success:#22c55e;
    --warn:   #f59e0b;
    --sidebar-w: 240px;
  }

  body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--text); display:flex; min-height:100vh; }

  /* ── Sidebar ── */
  .sidebar {
    width: var(--sidebar-w);
    background: var(--navy);
    min-height: 100vh;
    position: fixed; top:0; left:0;
    display: flex; flex-direction: column;
    z-index: 100;
  }

  .sidebar-brand {
    padding: 24px 20px;
    color: white;
    border-bottom: 1px solid rgba(255,255,255,0.08);
  }

  .sidebar-brand .logo { font-size: 22px; font-weight: 700; display:flex; align-items:center; gap:10px; }
  .sidebar-brand .logo span { font-size:24px; }
  .sidebar-brand .tagline { font-size:11px; opacity:0.5; margin-top:4px; letter-spacing:.5px; }

  .sidebar-menu { flex:1; padding: 16px 0; }

  .menu-item {
    display: flex; align-items: center; gap: 12px;
    padding: 11px 20px;
    color: rgba(255,255,255,0.6);
    text-decoration: none;
    font-size: 14px; font-weight: 500;
    transition: all 0.2s;
    border-left: 3px solid transparent;
  }

  .menu-item:hover { color:white; background:rgba(255,255,255,0.06); }

  .menu-item.active {
    color: white;
    background: rgba(13,115,119,0.35);
    border-left-color: var(--teal2);
  }

  .menu-item .icon { font-size:16px; width:20px; text-align:center; }

  .sidebar-footer {
    padding: 16px 20px;
    border-top: 1px solid rgba(255,255,255,0.08);
  }

  .logout-btn {
    display:flex; align-items:center; gap:10px;
    color:rgba(255,255,255,0.5); font-size:13px;
    text-decoration:none; padding:8px 0;
    transition:color .2s;
  }
  .logout-btn:hover { color:#ef4444; }

  /* ── Main ── */
  .main { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-height:100vh; }

  /* ── Topbar ── */
  .topbar {
    background: white;
    padding: 16px 28px;
    display: flex; align-items:center; justify-content:space-between;
    border-bottom: 1px solid var(--border);
    position: sticky; top:0; z-index:50;
  }

  .topbar-title { font-size:18px; font-weight:700; color:var(--navy); }
  .topbar-right { display:flex; align-items:center; gap:16px; }

  .admin-badge {
    display:flex; align-items:center; gap:8px;
    background:var(--light); padding:6px 14px;
    border-radius:20px; font-size:13px; font-weight:600; color:var(--navy);
  }

  /* ── Content ── */
  .content { padding: 28px; flex:1; }

  /* ── Cards ── */
  .card {
    background: white;
    border-radius: 14px;
    padding: 24px;
    border: 1px solid var(--border);
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  }

  .card-title { font-size:16px; font-weight:700; color:var(--navy); margin-bottom:18px; }

  /* ── Stats Grid ── */
  .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; margin-bottom:24px; }

  .stat-card {
    background: white;
    border-radius: 14px;
    padding: 20px 22px;
    border: 1px solid var(--border);
    display:flex; align-items:center; gap:16px;
  }

  .stat-icon {
    width:50px; height:50px; border-radius:12px;
    display:flex; align-items:center; justify-content:center;
    font-size:22px;
  }

  .stat-info .num { font-size:26px; font-weight:700; color:var(--navy); }
  .stat-info .lbl { font-size:12px; color:var(--muted); margin-top:2px; }

  /* ── Table ── */
  .table-wrap { overflow-x:auto; }

  table { width:100%; border-collapse:collapse; font-size:14px; }
  thead th {
    background: var(--light);
    padding: 11px 14px;
    text-align:left; font-weight:600;
    color:var(--navy); font-size:13px;
    border-bottom: 2px solid var(--border);
  }
  tbody td { padding:12px 14px; border-bottom:1px solid var(--border); color:var(--text); }
  tbody tr:hover { background:#fafbff; }
  tbody tr:last-child td { border-bottom:none; }

  /* ── Badges ── */
  .badge {
    padding:3px 10px; border-radius:20px;
    font-size:12px; font-weight:600; display:inline-block;
  }
  .badge-green  { background:#dcfce7; color:#15803d; }
  .badge-red    { background:#fee2e2; color:#dc2626; }
  .badge-yellow { background:#fef9c3; color:#a16207; }
  .badge-blue   { background:#dbeafe; color:#1d4ed8; }

  /* ── Buttons ── */
  .btn {
    padding:8px 18px; border-radius:8px; border:none;
    font-size:13px; font-weight:600; cursor:pointer;
    font-family:inherit; text-decoration:none; display:inline-flex;
    align-items:center; gap:6px; transition:all .2s;
  }
  .btn-primary { background:var(--teal); color:white; }
  .btn-primary:hover { background:var(--teal2); }
  .btn-danger  { background:#fee2e2; color:var(--danger); }
  .btn-danger:hover  { background:var(--danger); color:white; }
  .btn-edit    { background:#eff6ff; color:#2563eb; }
  .btn-edit:hover    { background:#2563eb; color:white; }
  .btn-sm { padding:5px 12px; font-size:12px; }

  /* ── Forms ── */
  .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
  .form-group { display:flex; flex-direction:column; gap:6px; }
  .form-group.full { grid-column:1/-1; }
  label { font-size:13px; font-weight:600; color:var(--navy); }
  input, select, textarea {
    padding:10px 14px; border:2px solid var(--border);
    border-radius:8px; font-size:14px; font-family:inherit;
    outline:none; transition:border-color .2s; color:var(--text);
    background:white;
  }
  input:focus, select:focus, textarea:focus { border-color:var(--teal); }
  textarea { resize:vertical; min-height:80px; }

  /* ── Search ── */
  .search-bar {
    padding:10px 16px; border:2px solid var(--border);
    border-radius:8px; font-size:14px; font-family:inherit;
    outline:none; width:260px; transition:border-color .2s;
  }
  .search-bar:focus { border-color:var(--teal); }

  /* ── Page Header ── */
  .page-header {
    display:flex; align-items:center; justify-content:space-between;
    margin-bottom:22px;
  }
  .page-header h2 { font-size:20px; font-weight:700; color:var(--navy); }

  @media(max-width:900px) {
    .stats-grid { grid-template-columns:1fr 1fr; }
  }
</style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="logo"><span>🎓</span> EduManage</div>
    <div class="tagline">STUDENT MANAGEMENT SYSTEM</div>
  </div>
  <nav class="sidebar-menu">
    <?php foreach($menu as $m): ?>
    <a href="<?= $m['href'] ?>" class="menu-item <?= $current_page === $m['file'] ? 'active' : '' ?>">
      <span class="icon"><?= $m['icon'] ?></span><?= $m['label'] ?>
    </a>
    <?php endforeach; ?>
  </nav>
  <div class="sidebar-footer">
    <a href="../logout.php" class="logout-btn">🚪 Logout</a>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <div class="topbar-title"><?= ucfirst(str_replace('_',' ',$current_page)) ?></div>
    <div class="topbar-right">
      <div class="admin-badge">👤 <?= htmlspecialchars($_SESSION['admin_name']) ?></div>
    </div>
  </div>
  <div class="content">
    <?= getFlash() ?>
