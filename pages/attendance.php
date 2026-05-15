<?php
require_once '../includes/config.php';
requireLogin();

$date = isset($_POST['att_date']) ? mysqli_real_escape_string($conn,$_POST['att_date']) : date('Y-m-d');

// Save attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_attendance'])) {
    $students_att = $_POST['attendance'] ?? [];
    foreach($students_att as $sid => $status) {
        $sid    = (int)$sid;
        $status = mysqli_real_escape_string($conn,$status);
        $remark = mysqli_real_escape_string($conn,$_POST['remarks'][$sid] ?? '');
        // Insert or update
        mysqli_query($conn,"INSERT INTO attendance (student_id,attendance_date,status,remarks)
                            VALUES ($sid,'$date','$status','$remark')
                            ON DUPLICATE KEY UPDATE status='$status',remarks='$remark'");
    }
    setFlash('success','Attendance saved for '.$date.'!');
    header("Location: attendance.php?date=$date"); exit();
}

// Get existing attendance for selected date
$existing = [];
$ex_res = mysqli_query($conn,"SELECT * FROM attendance WHERE attendance_date='$date'");
while($r=mysqli_fetch_assoc($ex_res)) $existing[$r['student_id']] = $r;

$students = mysqli_query($conn,"SELECT * FROM students WHERE status='Active' ORDER BY roll_no");

require_once '../includes/layout_top.php';
?>

<div class="page-header">
  <h2>📋 Attendance</h2>
</div>

<!-- Date Picker -->
<div class="card" style="margin-bottom:20px;padding:16px 20px;">
  <form method="POST" style="display:flex;gap:12px;align-items:center;">
    <label style="font-weight:600;color:var(--navy);">Select Date:</label>
    <input type="date" name="att_date" value="<?= $date ?>" style="padding:8px 12px;border:2px solid var(--border);border-radius:8px;font-family:inherit;outline:none;">
    <button type="submit" class="btn btn-primary">Load</button>
  </form>
</div>

<!-- Attendance Form -->
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <div class="card-title" style="margin:0;">Attendance for <span style="color:var(--teal);"><?= date('d M Y',strtotime($date)) ?></span></div>
    <div style="display:flex;gap:8px;">
      <button onclick="markAll('Present')" class="btn btn-sm" style="background:#dcfce7;color:#15803d;">✅ All Present</button>
      <button onclick="markAll('Absent')"  class="btn btn-sm" style="background:#fee2e2;color:#dc2626;">❌ All Absent</button>
    </div>
  </div>

  <form method="POST">
    <input type="hidden" name="att_date" value="<?= $date ?>">
    <input type="hidden" name="save_attendance" value="1">
    <div class="table-wrap">
      <table>
        <thead><tr>
          <th>Roll No</th><th>Student Name</th><th>Class</th>
          <th>Status</th><th>Remarks</th>
        </tr></thead>
        <tbody>
          <?php
          $count = 0;
          while($s=mysqli_fetch_assoc($students)):
            $count++;
            $att_status = $existing[$s['id']]['status'] ?? 'Present';
            $att_remark = $existing[$s['id']]['remarks'] ?? '';
          ?>
          <tr>
            <td><b><?= htmlspecialchars($s['roll_no']) ?></b></td>
            <td><?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?></td>
            <td><?= htmlspecialchars($s['class'].' '.$s['section']) ?></td>
            <td>
              <div style="display:flex;gap:6px;" class="att-btns" data-sid="<?= $s['id'] ?>">
                <?php foreach(['Present'=>'#22c55e','Absent'=>'#ef4444','Late'=>'#f59e0b'] as $opt=>$col): ?>
                <label style="cursor:pointer;">
                  <input type="radio" name="attendance[<?= $s['id'] ?>]" value="<?= $opt ?>"
                         <?= $att_status===$opt?'checked':'' ?> style="display:none;" class="att-radio">
                  <span class="att-opt" data-val="<?= $opt ?>" style="
                    padding:5px 12px; border-radius:6px; font-size:12px; font-weight:600;
                    border:2px solid <?= $col ?>; color:<?= $col ?>;
                    background:<?= $att_status===$opt ? $col.'22' : 'transparent' ?>;
                    transition:all .15s; display:inline-block;">
                    <?= $opt ?>
                  </span>
                </label>
                <?php endforeach; ?>
              </div>
            </td>
            <td>
              <input type="text" name="remarks[<?= $s['id'] ?>]"
                     value="<?= htmlspecialchars($att_remark) ?>"
                     placeholder="Optional note..."
                     style="padding:6px 10px;font-size:13px;width:180px;">
            </td>
          </tr>
          <?php endwhile; ?>
          <?php if($count===0): ?>
          <tr><td colspan="5" style="text-align:center;color:#aaa;padding:32px;">No active students found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    <?php if($count > 0): ?>
    <div style="margin-top:20px;">
      <button type="submit" class="btn btn-primary">💾 Save Attendance</button>
    </div>
    <?php endif; ?>
  </form>
</div>

<script>
function markAll(val) {
  document.querySelectorAll('.att-radio').forEach(r => {
    r.checked = r.value === val;
  });
  document.querySelectorAll('.att-opt').forEach(span => {
    const colors = {Present:'#22c55e', Absent:'#ef4444', Late:'#f59e0b'};
    const c = colors[span.dataset.val];
    span.style.background = span.dataset.val === val ? c+'22' : 'transparent';
  });
}

// Visual toggle on click
document.querySelectorAll('.att-btns').forEach(group => {
  group.querySelectorAll('label').forEach(lbl => {
    lbl.addEventListener('click', () => {
      const span = lbl.querySelector('.att-opt');
      const val  = span.dataset.val;
      const colors = {Present:'#22c55e', Absent:'#ef4444', Late:'#f59e0b'};
      group.querySelectorAll('.att-opt').forEach(s => {
        s.style.background = s.dataset.val === val ? colors[s.dataset.val]+'22' : 'transparent';
      });
    });
  });
});
</script>

<?php require_once '../includes/layout_bottom.php'; ?>
