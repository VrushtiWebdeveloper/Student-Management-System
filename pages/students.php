<?php
require_once '../includes/config.php';
requireLogin();

// Delete student
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM students WHERE id=$id");
    setFlash('success','Student deleted successfully.');
    header("Location: students.php"); exit();
}

// Search & filter
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn,trim($_GET['q'])) : '';
$filter_class = isset($_GET['class']) ? mysqli_real_escape_string($conn,$_GET['class']) : '';
$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($conn,$_GET['status']) : '';

$where = "WHERE 1=1";
if ($search)       $where .= " AND (first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR roll_no LIKE '%$search%' OR email LIKE '%$search%')";
if ($filter_class) $where .= " AND class='$filter_class'";
if ($filter_status)$where .= " AND status='$filter_status'";

$students = mysqli_query($conn,"SELECT * FROM students $where ORDER BY created_at DESC");
$classes  = mysqli_query($conn,"SELECT DISTINCT class FROM students ORDER BY class");

require_once '../includes/layout_top.php';
?>

<div class="page-header">
  <h2>👨‍🎓 All Students</h2>
  <a href="add_student.php" class="btn btn-primary">➕ Add New Student</a>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px;padding:16px 20px;">
  <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
    <input type="text" name="q" class="search-bar" placeholder="🔍 Search by name, roll no, email..." value="<?= htmlspecialchars($search) ?>">
    <select name="class" style="padding:10px 14px;border:2px solid var(--border);border-radius:8px;font-family:inherit;font-size:14px;outline:none;">
      <option value="">All Classes</option>
      <?php while($c=mysqli_fetch_assoc($classes)): ?>
      <option value="<?= $c['class'] ?>" <?= $filter_class===$c['class']?'selected':'' ?>><?= $c['class'] ?></option>
      <?php endwhile; ?>
    </select>
    <select name="status" style="padding:10px 14px;border:2px solid var(--border);border-radius:8px;font-family:inherit;font-size:14px;outline:none;">
      <option value="">All Status</option>
      <option value="Active"   <?= $filter_status==='Active'  ?'selected':'' ?>>Active</option>
      <option value="Inactive" <?= $filter_status==='Inactive'?'selected':'' ?>>Inactive</option>
    </select>
    <button type="submit" class="btn btn-primary">Filter</button>
    <a href="students.php" class="btn" style="background:#f1f5f9;color:var(--text);">Clear</a>
  </form>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr>
        <th>#</th><th>Roll No</th><th>Name</th><th>Email</th>
        <th>Phone</th><th>Class</th><th>Gender</th><th>Status</th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php $i=1; while($s=mysqli_fetch_assoc($students)): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><b><?= htmlspecialchars($s['roll_no']) ?></b></td>
          <td><?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?></td>
          <td><?= htmlspecialchars($s['email']) ?></td>
          <td><?= htmlspecialchars($s['phone']) ?></td>
          <td><?= htmlspecialchars($s['class'].' '.$s['section']) ?></td>
          <td><?= htmlspecialchars($s['gender']) ?></td>
          <td><span class="badge <?= $s['status']==='Active'?'badge-green':'badge-red' ?>"><?= $s['status'] ?></span></td>
          <td style="display:flex;gap:6px;">
            <a href="edit_student.php?id=<?= $s['id'] ?>" class="btn btn-edit btn-sm">✏️ Edit</a>
            <a href="students.php?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Delete this student?')">🗑️</a>
          </td>
        </tr>
        <?php endwhile; ?>
        <?php if(mysqli_num_rows(mysqli_query($conn,"SELECT id FROM students $where")) == 0): ?>
        <tr><td colspan="9" style="text-align:center;color:#aaa;padding:32px;">No students found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/layout_bottom.php'; ?>
