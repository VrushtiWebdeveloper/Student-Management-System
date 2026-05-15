<?php
require_once '../includes/config.php';
requireLogin();

// Export CSV
if (isset($_GET['export'])) {
    $type = $_GET['export'];

    if ($type === 'students') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="students_'.date('Y-m-d').'.csv"');
        $out = fopen('php://output','w');
        fputcsv($out,['Roll No','First Name','Last Name','Email','Phone','Gender','DOB','Class','Section','Status','Admission Date']);
        $res = mysqli_query($conn,"SELECT roll_no,first_name,last_name,email,phone,gender,dob,class,section,status,admission_date FROM students ORDER BY roll_no");
        while($r=mysqli_fetch_assoc($res)) fputcsv($out,$r);
        fclose($out); exit();
    }

    if ($type === 'marks') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="marks_'.date('Y-m-d').'.csv"');
        $out = fopen('php://output','w');
        fputcsv($out,['Roll No','Student Name','Subject','Exam Type','Marks Obtained','Max Marks','Percentage','Grade','Date']);
        $res = mysqli_query($conn,"
            SELECT s.roll_no,CONCAT(s.first_name,' ',s.last_name) AS name,
                   sub.subject_name,m.exam_type,m.marks_obtained,m.max_marks,
                   ROUND(m.marks_obtained/m.max_marks*100,1) AS pct,m.exam_date
            FROM marks m
            JOIN students s ON m.student_id=s.id
            JOIN subjects sub ON m.subject_id=sub.id
            ORDER BY s.roll_no");
        while($r=mysqli_fetch_assoc($res)) {
            $pct=$r['pct'];
            $grade=$pct>=90?'A+':($pct>=75?'A':($pct>=60?'B':($pct>=40?'C':'F')));
            fputcsv($out,[$r['roll_no'],$r['name'],$r['subject_name'],$r['exam_type'],$r['marks_obtained'],$r['max_marks'],$pct.'%',$grade,$r['exam_date']]);
        }
        fclose($out); exit();
    }

    if ($type === 'attendance') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="attendance_'.date('Y-m-d').'.csv"');
        $out = fopen('php://output','w');
        fputcsv($out,['Roll No','Student Name','Date','Status','Remarks']);
        $res = mysqli_query($conn,"
            SELECT s.roll_no,CONCAT(s.first_name,' ',s.last_name) AS name,
                   a.attendance_date,a.status,a.remarks
            FROM attendance a
            JOIN students s ON a.student_id=s.id
            ORDER BY a.attendance_date DESC,s.roll_no");
        while($r=mysqli_fetch_assoc($res)) fputcsv($out,$r);
        fclose($out); exit();
    }
}

// Stats for report
$total_students = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM students"))[0];

// Top performers
$top = mysqli_query($conn,"
    SELECT s.first_name,s.last_name,s.roll_no,s.class,
           ROUND(AVG(m.marks_obtained/m.max_marks*100),1) AS avg_pct
    FROM marks m JOIN students s ON m.student_id=s.id
    GROUP BY s.id ORDER BY avg_pct DESC LIMIT 5");

// Subject averages
$sub_avgs = mysqli_query($conn,"
    SELECT sub.subject_name,
           ROUND(AVG(m.marks_obtained/m.max_marks*100),1) AS avg_pct,
           COUNT(*) AS entries
    FROM marks m JOIN subjects sub ON m.subject_id=sub.id
    GROUP BY sub.id ORDER BY avg_pct DESC");

// Attendance summary
$att_total   = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM attendance"))[0];
$att_present = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM attendance WHERE status='Present'"))[0];
$att_absent  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM attendance WHERE status='Absent'"))[0];
$att_late    = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM attendance WHERE status='Late'"))[0];

require_once '../includes/layout_top.php';
?>

<div class="page-header">
  <h2>📊 Reports & Export</h2>
</div>

<!-- Export Buttons -->
<div class="card" style="margin-bottom:20px;">
  <div class="card-title">📥 Export Data</div>
  <div style="display:flex;gap:12px;flex-wrap:wrap;">
    <a href="reports.php?export=students" class="btn btn-primary">📥 Export Students (CSV)</a>
    <a href="reports.php?export=marks"    class="btn btn-primary">📥 Export Marks (CSV)</a>
    <a href="reports.php?export=attendance" class="btn btn-primary">📥 Export Attendance (CSV)</a>
    <button onclick="window.print()" class="btn" style="background:#f1f5f9;color:var(--text);">🖨️ Print Report</button>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">

  <!-- Top Performers -->
  <div class="card">
    <div class="card-title">🏆 Top Performers</div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Rank</th><th>Student</th><th>Class</th><th>Avg %</th></tr></thead>
        <tbody>
          <?php $rank=1; while($t=mysqli_fetch_assoc($top)): ?>
          <tr>
            <td>
              <?php if($rank==1) echo '🥇'; elseif($rank==2) echo '🥈'; elseif($rank==3) echo '🥉'; else echo "#$rank"; ?>
            </td>
            <td>
              <b><?= htmlspecialchars($t['first_name'].' '.$t['last_name']) ?></b><br>
              <span style="font-size:12px;color:var(--muted);"><?= $t['roll_no'] ?></span>
            </td>
            <td><?= htmlspecialchars($t['class']) ?></td>
            <td>
              <?php
              $pct=$t['avg_pct'];
              $cls=$pct>=75?'badge-green':($pct>=40?'badge-yellow':'badge-red');
              ?>
              <span class="badge <?= $cls ?>"><?= $pct ?>%</span>
            </td>
          </tr>
          <?php $rank++; endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Subject Averages -->
  <div class="card">
    <div class="card-title">📚 Subject-wise Performance</div>
    <?php while($sa=mysqli_fetch_assoc($sub_avgs)):
      $pct = $sa['avg_pct'];
      $bar_color = $pct>=75?'#22c55e':($pct>=40?'#f59e0b':'#ef4444');
    ?>
    <div style="margin-bottom:14px;">
      <div style="display:flex;justify-content:space-between;margin-bottom:5px;">
        <span style="font-size:13px;font-weight:600;color:var(--navy);"><?= htmlspecialchars($sa['subject_name']) ?></span>
        <span style="font-size:13px;color:var(--muted);"><?= $pct ?>% avg</span>
      </div>
      <div style="background:#f1f5f9;border-radius:6px;height:10px;">
        <div style="height:10px;border-radius:6px;width:<?= $pct ?>%;background:<?= $bar_color ?>;transition:width .5s;"></div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>

</div>

<!-- Attendance Summary -->
<div class="card">
  <div class="card-title">📋 Overall Attendance Summary</div>
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;">
    <?php
    $boxes = [
      ['Total Records','📊',$att_total,'#dbeafe','#1d4ed8'],
      ['Present','✅',$att_present,'#dcfce7','#15803d'],
      ['Absent','❌',$att_absent,'#fee2e2','#dc2626'],
      ['Late','⚠️',$att_late,'#fef9c3','#a16207'],
    ];
    foreach($boxes as [$lbl,$ico,$val,$bg,$col]): ?>
    <div style="background:<?= $bg ?>;border-radius:12px;padding:20px;text-align:center;">
      <div style="font-size:28px;"><?= $ico ?></div>
      <div style="font-size:26px;font-weight:700;color:<?= $col ?>;margin:4px 0;"><?= $val ?></div>
      <div style="font-size:12px;color:<?= $col ?>;opacity:.8;"><?= $lbl ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require_once '../includes/layout_bottom.php'; ?>
