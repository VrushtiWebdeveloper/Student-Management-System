<?php
require_once '../includes/config.php';
requireLogin();
require_once '../includes/layout_top.php';

// Stats
$total_students  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM students"))[0];
$active_students = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM students WHERE status='Active'"))[0];
$today = date('Y-m-d');
$present_today   = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM attendance WHERE attendance_date='$today' AND status='Present'"))[0];
$total_marks     = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM marks"))[0];

// Recent students
$recent = mysqli_query($conn,"SELECT * FROM students ORDER BY created_at DESC LIMIT 5");

// Attendance summary (last 7 days)
$att_summary = mysqli_query($conn,"
  SELECT status, COUNT(*) as cnt FROM attendance
  WHERE attendance_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
  GROUP BY status");
$att = ['Present'=>0,'Absent'=>0,'Late'=>0];
while($r = mysqli_fetch_assoc($att_summary)) $att[$r['status']] = $r['cnt'];
?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:#eff6ff;">👨‍🎓</div>
    <div class="stat-info">
      <div class="num"><?= $total_students ?></div>
      <div class="lbl">Total Students</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#dcfce7;">✅</div>
    <div class="stat-info">
      <div class="num"><?= $active_students ?></div>
      <div class="lbl">Active Students</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#fef9c3;">📋</div>
    <div class="stat-info">
      <div class="num"><?= $present_today ?></div>
      <div class="lbl">Present Today</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#fce7f3;">📝</div>
    <div class="stat-info">
      <div class="num"><?= $total_marks ?></div>
      <div class="lbl">Marks Entries</div>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">

  <!-- Recent Students -->
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
      <div class="card-title" style="margin:0;">Recent Students</div>
      <a href="students.php" class="btn btn-primary btn-sm">View All</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr>
          <th>Roll No</th><th>Name</th><th>Class</th><th>Status</th>
        </tr></thead>
        <tbody>
          <?php while($s = mysqli_fetch_assoc($recent)): ?>
          <tr>
            <td><b><?= htmlspecialchars($s['roll_no']) ?></b></td>
            <td><?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?></td>
            <td><?= htmlspecialchars($s['class'].' '.$s['section']) ?></td>
            <td><span class="badge <?= $s['status']==='Active'?'badge-green':'badge-red' ?>"><?= $s['status'] ?></span></td>
          </tr>
          <?php endwhile; ?>
          <?php if($total_students == 0): ?>
          <tr><td colspan="4" style="text-align:center;color:#aaa;padding:24px;">No students yet. <a href="add_student.php">Add one!</a></td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Attendance Summary -->
  <div class="card">
    <div class="card-title">Attendance (Last 7 Days)</div>
    <?php
    $total_att = array_sum($att);
    foreach(['Present'=>'badge-green','Absent'=>'badge-red','Late'=>'badge-yellow'] as $s=>$cls):
      $pct = $total_att > 0 ? round($att[$s]/$total_att*100) : 0;
    ?>
    <div style="margin-bottom:16px;">
      <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
        <span class="badge <?= $cls ?>"><?= $s ?></span>
        <span style="font-weight:700;color:var(--navy);"><?= $att[$s] ?></span>
      </div>
      <div style="background:#f1f5f9;border-radius:6px;height:8px;">
        <div style="height:8px;border-radius:6px;width:<?= $pct ?>%;background:<?= $s==='Present'?'#22c55e':($s==='Absent'?'#ef4444':'#f59e0b') ?>;transition:width .5s;"></div>
      </div>
    </div>
    <?php endforeach; ?>
    <a href="attendance.php" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:8px;">Mark Attendance</a>
  </div>

</div>

<?php require_once '../includes/layout_bottom.php'; ?>
