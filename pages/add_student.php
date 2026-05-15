<?php
require_once '../includes/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll      = mysqli_real_escape_string($conn, trim($_POST['roll_no']));
    $first     = mysqli_real_escape_string($conn, trim($_POST['first_name']));
    $last      = mysqli_real_escape_string($conn, trim($_POST['last_name']));
    $email     = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone     = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $gender    = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob       = mysqli_real_escape_string($conn, $_POST['dob']);
    $address   = mysqli_real_escape_string($conn, trim($_POST['address']));
    $class     = mysqli_real_escape_string($conn, trim($_POST['class']));
    $section   = mysqli_real_escape_string($conn, trim($_POST['section']));
    $status    = mysqli_real_escape_string($conn, $_POST['status']);

    // Check duplicate roll no
    $chk = mysqli_fetch_row(mysqli_query($conn,"SELECT id FROM students WHERE roll_no='$roll'"));
    if ($chk) {
        setFlash('error','Roll number already exists!');
    } else {
        $sql = "INSERT INTO students (roll_no,first_name,last_name,email,phone,gender,dob,address,class,section,status)
                VALUES ('$roll','$first','$last','$email','$phone','$gender','$dob','$address','$class','$section','$status')";
        if (mysqli_query($conn, $sql)) {
            setFlash('success',"Student $first $last added successfully!");
            header("Location: students.php"); exit();
        } else {
            setFlash('error','Error: '.mysqli_error($conn));
        }
    }
}

require_once '../includes/layout_top.php';
?>

<div class="page-header">
  <h2>➕ Add New Student</h2>
  <a href="students.php" class="btn" style="background:#f1f5f9;color:var(--text);">← Back</a>
</div>

<div class="card">
  <form method="POST">
    <div class="form-grid">
      <div class="form-group">
        <label>Roll Number *</label>
        <input type="text" name="roll_no" placeholder="e.g. R005" required>
      </div>
      <div class="form-group">
        <label>Gender *</label>
        <select name="gender" required>
          <option value="">Select Gender</option>
          <option>Male</option><option>Female</option><option>Other</option>
        </select>
      </div>
      <div class="form-group">
        <label>First Name *</label>
        <input type="text" name="first_name" placeholder="First name" required>
      </div>
      <div class="form-group">
        <label>Last Name *</label>
        <input type="text" name="last_name" placeholder="Last name" required>
      </div>
      <div class="form-group">
        <label>Email *</label>
        <input type="email" name="email" placeholder="student@example.com" required>
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" placeholder="Mobile number">
      </div>
      <div class="form-group">
        <label>Date of Birth</label>
        <input type="date" name="dob">
      </div>
      <div class="form-group">
        <label>Class *</label>
        <input type="text" name="class" placeholder="e.g. Class 10" required>
      </div>
      <div class="form-group">
        <label>Section</label>
        <input type="text" name="section" placeholder="e.g. A">
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option value="Active">Active</option>
          <option value="Inactive">Inactive</option>
        </select>
      </div>
      <div class="form-group full">
        <label>Address</label>
        <textarea name="address" placeholder="Full address..."></textarea>
      </div>
    </div>
    <div style="margin-top:24px;display:flex;gap:12px;">
      <button type="submit" class="btn btn-primary">💾 Save Student</button>
      <a href="students.php" class="btn" style="background:#f1f5f9;color:var(--text);">Cancel</a>
    </div>
  </form>
</div>

<?php require_once '../includes/layout_bottom.php'; ?>
