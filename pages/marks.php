<?php
require_once '../includes/config.php';
requireLogin();

// Add marks
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_marks'])) {
    $sid      = (int)$_POST['student_id'];
    $subid    = (int)$_POST['subject_id'];
    $exam     = mysqli_real_escape_string($conn,$_POST['exam_type']);
    $obtained = (float)$_POST['marks_obtained'];
    $max      = (int)$_POST['max_marks'];
    $date     = mysqli_real_escape_string($conn,$_POST['exam_date']);

    mysqli_query($conn,"INSERT INTO marks (student_id,subject_id,exam_type,marks_obtained,max_marks,exam_date)
                        VALUES ($sid,$subid,'$exam',$obtained,$max,'$date')");
    setFlash('success','Marks added successfully!');
    header("Location: marks.php"); exit();
}

// Delete marks
if (isset($_GET['delete'])) {
    mysqli_query($conn,"DELETE FROM marks WHERE id=".(int)$_GET['delete']);
    setFlash('success','Marks entry deleted.');
    header("Location: marks.php"); exit();
}

$students = mysqli_query($conn,"SELECT id,first_name,last_name,roll_no FROM students WHERE status='Active' ORDER BY roll_no");
$subjects = mysqli_query($conn,"SELECT * FROM subjects ORDER BY subject_name");

// All marks with student + subject info
$marks = mysqli_query($conn,"
    SELECT m.*,
           CONCAT(s.first_name,' ',s.last_name) AS student_name, s.roll_no,
           sub.subject_name
    FROM marks m
    JOIN students s ON m.student_id=s.id
    JOIN subjects sub ON m.subject_id=sub.id
    ORDER BY m.created_at DESC");

require_once '../includes/layout_top.php';
?>

<div class="page-header">
  <h2>📝 Marks Management</h2>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;">

  <!-- Add Marks Form -->
  <div class="card">
    <div class="card-title">Add Marks Entry</div>
    <form method="POST">
      <input type="hidden" name="add_marks" value="1">
      <div class="form-group" style="margin-bottom:14px;">
        <label>Student *</label>
        <select name="student_id" required>
          <option value="">Select Student</option>
          <?php
          $s_list = mysqli_query($conn,"SELECT id,first_name,last_name,roll_no FROM students WHERE status='Active' ORDER BY roll_no");
          while($s=mysqli_fetch_assoc($s_list)): ?>
          <option value="<?=$s['id']?>"><?=$s['roll_no']?> - <?=$s['first_name'].' '.$s['last_name']?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group" style="margin-bottom:14px;">
        <label>Subject *</label>
        <select name="subject_id" required>
          <option value="">Select Subject</option>
          <?php
          $sub_list = mysqli_query($conn,"SELECT * FROM subjects");
          while($sub=mysqli_fetch_assoc($sub_list)): ?>
          <option value="<?=$sub['id']?>"><?=$sub['subject_name']?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group" style="margin-bottom:14px;">
        <label>Exam Type *</label>
        <select name="exam_type" required>
          <option>Unit Test</option><option>Mid Term</option><option>Final</option>
        </select>
      </div>
      <div class="form-group" style="margin-bottom:14px;">
        <label>Marks Obtained *</label>
        <input type="number" name="marks_obtained" min="0" max="100" step="0.5" placeholder="e.g. 85" required>
      </div>
      <div class="form-group" style="margin-bottom:14px;">
        <label>Max Marks</label>
        <input type="number" name="max_marks" value="100" min="1">
      </div>
      <div class="form-group" style="margin-bottom:20px;">
        <label>Exam Date</label>
        <input type="date" name="exam_date" value="<?= date('Y-m-d') ?>">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">💾 Save Marks</button>
    </form>
  </div>

  <!-- Marks Table -->
  <div class="card">
    <div class="card-title">All Marks Records</div>
    <div class="table-wrap">
      <table>
        <thead><tr>
          <th>Student</th><th>Subject</th><th>Exam</th>
          <th>Marks</th><th>%</th><th>Date</th><th>Action</th>
        </tr></thead>
        <tbody>
          <?php while($m=mysqli_fetch_assoc($marks)):
            $pct = $m['max_marks']>0 ? round($m['marks_obtained']/$m['max_marks']*100) : 0;
            $grade = $pct>=90?'A+':($pct>=75?'A':($pct>=60?'B':($pct>=40?'C':'F')));
            $gcls  = $pct>=60?'badge-green':($pct>=40?'badge-yellow':'badge-red');
          ?>
          <tr>
            <td>
              <div style="font-weight:600;color:var(--navy);"><?= htmlspecialchars($m['student_name']) ?></div>
              <div style="font-size:12px;color:var(--muted);"><?= $m['roll_no'] ?></div>
            </td>
            <td><?= htmlspecialchars($m['subject_name']) ?></td>
            <td><span class="badge badge-blue"><?= $m['exam_type'] ?></span></td>
            <td><b><?= $m['marks_obtained'] ?></b>/<?= $m['max_marks'] ?></td>
            <td><span class="badge <?= $gcls ?>"><?= $grade ?> (<?= $pct ?>%)</span></td>
            <td style="font-size:12px;"><?= $m['exam_date'] ?></td>
            <td><a href="marks.php?delete=<?= $m['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this entry?')">🗑️</a></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php require_once '../includes/layout_bottom.php'; ?>
