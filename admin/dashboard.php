<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}
include "../db.php";

// Count some stats for overview
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM users WHERE role='student'"))['count'];
$total_courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM courses"))['count'];
$total_units = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM units"))['count'];
?>
<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <h2>Admin Dashboard</h2>
    <div style="display:flex; gap:20px;">
        <div style="background:#fff;padding:20px;border-radius:6px;box-shadow:0 2px 6px rgba(0,0,0,0.1);">
            <h3>Students</h3>
            <p><?php echo $total_students; ?></p>
        </div>
        <div style="background:#fff;padding:20px;border-radius:6px;box-shadow:0 2px 6px rgba(0,0,0,0.1);">
            <h3>Courses</h3>
            <p><?php echo $total_courses; ?></p>
        </div>
        <div style="background:#fff;padding:20px;border-radius:6px;box-shadow:0 2px 6px rgba(0,0,0,0.1);">
            <h3>Units</h3>
            <p><?php echo $total_units; ?></p>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
