<?php
// ── Database Configuration ────────────────────────────────────────────────
define('DB_HOST', 'localhost:3307');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_NAME', 'student_management');

// ── Connect ───────────────────────────────────────────────────────────────
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("<div style='font-family:sans-serif;color:red;padding:20px;'>
        <h3>❌ Database Connection Failed</h3>
        <p>" . mysqli_connect_error() . "</p>
        <p>Please check your database credentials in <b>includes/config.php</b></p>
    </div>");
}

mysqli_set_charset($conn, "utf8");

// ── Session ───────────────────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Auth Helper ───────────────────────────────────────────────────────────
function requireLogin() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: ../login.php");
        exit();
    }
}

// ── Flash Messages ────────────────────────────────────────────────────────
function setFlash($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $cls = $f['type'] === 'success' ? '#22c55e' : ($f['type'] === 'error' ? '#ef4444' : '#f59e0b');
        return "<div style='background:{$cls};color:white;padding:12px 18px;border-radius:8px;margin-bottom:16px;font-size:14px;'>{$f['msg']}</div>";
    }
    return '';
}
?>
