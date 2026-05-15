<?php
require_once '../includes/config.php';
requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$student = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM students WHERE id=$id"));
if (!$student) { header("Location: students.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll    = mysqli_real_escape_string($conn, trim($_POST['roll_no']));
    $first   = mysqli_real_escape_string($conn, trim($_POST['first_name']));
    $last    = mysqli_real_escape_string($conn, trim($_POST['last_name']));
    $email   = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone   = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $gender  = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob     = mysqli_real_escape_string($conn, $_POST['dob']);
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $class   = mysqli_real_escape_string($conn, trim($_POST['class']));
    $section = mysqli_real_escape_string($conn, trim($_POST['section']));
    $status  = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "UPDATE students SET roll_no='$roll',first_name='$first',last_name='$last',
            email='$email',phone='$phone',gender='$gender',dob='$dob',address='$address',
            class='$class',section='$section',status='$status' WHERE id=$id";

    if (mysqli_query($conn,$sql)) {
        setFlash('success','Student updated successfully!');
        header("Location: students.php"); exit();
    } else {
        setFlash('error','Update failed: '.mysqli_error($conn));
    }
}

require_once '../includes/layout_top.php';
?>

<div class="page-header">
  <h2>✏️ Edit Student</h2>
  <a href="students.php" class="btn" style="background:#f1f5f9;color:var(--text);">← Back</a>
</div>

<div class="card">
  <form method="POST">
    <div class="form-grid">
      <div class="form-group">
        <label>Roll Number *</label>
        <input type="text" name="roll_no" value="<?= htmlspecialchars($student['roll_no']) ?>" required>
      </div>
      <div class="form-group">
        <label>Gender *</label>
        <select name="gender" required>
          <?php foreach(['Male','Female','Other'] as $g): ?>
          <option <?= $student['gender']===$g?'selected':'' ?>><?= $g ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>First Name *</label>
        <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" required>
      </div>
      <div class="form-group">
        <label>Last Name *</label>
        <input type="text" name="last_name" value="<?= htmlspecialchars($student['last_name']) ?>" required>
      </div>
      <div class="form-group">
        <label>Email *</label>
        <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>">
      </div>
      <div class="form-group">
        <label>Date of Birth</label>
        <input type="date" name="dob" value="<?= $student['dob'] ?>">
      </div>
      <div class="form-group">
        <label>Class *</label>
        <input type="text" name="class" value="<?= htmlspecialchars($student['class']) ?>" required>
      </div>
      <div class="form-group">
        <label>Section</label>
        <input type="text" name="section" value="<?= htmlspecialchars($student['section']) ?>">
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option <?= $student['status']==='Active'  ?'selected':'' ?>>Active</option>
          <option <?= $student['status']==='Inactive'?'selected':'' ?>>Inactive</option>
        </select>
      </div>
      <div class="form-group full">
        <label>Address</label>
        <textarea name="address"><?= htmlspecialchars($student['address']) ?></textarea>
      </div>
    </div>
    <div style="margin-top:24px;display:flex;gap:12px;">
      <button type="submit" class="btn btn-primary">💾 Update Student</button>
      <a href="students.php" class="btn" style="background:#f1f5f9;color:var(--text);">Cancel</a>
    </div>
  </form>
</div>

<?php require_once '../includes/layout_bottom.php'; ?>
